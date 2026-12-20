<?php

namespace App\Services;

use App\Models\{cart, order, products, pro_details, User};
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class Checkout
{
    public function __construct(private StripeGateway $gateway) {}

    private function check($condition, $message)
    {
        if (!$condition) throw ValidationException::withMessages(['cart' => $message]);
    }

    // Serialise cart changes and checkout attempts for the same customer.
    private function lockCart($user)
    {
        User::lockForUpdate()->findOrFail($user->id);
        $this->check(!DB::table('checkouts')->where('user_id', $user->id)->where('status', 'pending')->exists(),
            'Finish or cancel the pending card payment first.');
    }

    private function quote($id, $variantId, $quantity)
    {
        $product = products::lockForUpdate()->findOrFail($id);
        $variants = pro_details::where('pro_id', $id);
        $variant = $variantId ? $variants->lockForUpdate()->findOrFail($variantId) : null;
        $this->check($variant || !$variants->exists(), 'Please choose a size and colour.');
        $price = $variant->price ?? $product->price;
        $discount = $variant->discount ?? $product->discount ?? 0;
        $this->check(is_numeric($price) && $price >= 0 && is_numeric($discount) && $discount >= 0 && $discount <= 100,
            'Invalid product price.');
        $this->check($quantity > 0 && $quantity <= $product->quan && (!$variant || $quantity <= $variant->quantity),
            'Insufficient stock.');
        return [$product, $variant, (int) round($price * (100 - $discount))];
    }

    public function change($user, $id, $variantId, $quantity, $action)
    {
        DB::transaction(function () use ($user, $id, $variantId, $quantity, $action) {
            $this->lockCart($user);
            $query = cart::where('user_id', $user->id);
            if ($action === 'add') {
                $row = $query->where('p_id', $id)->where('variant_id', $variantId)->first() ?? new cart;
                $quantity += (int) $row->p_quan;
            } else {
                $row = $query->findOrFail($id);
                if ($action === 'remove') return $row->delete();
                $id = $row->p_id;
                $variantId = $row->variant_id;
            }
            [$product, $variant, $cents] = $this->quote($id, $variantId, $quantity);
            $other = cart::where('user_id', $user->id)->where('p_id', $id)
                ->where('id', '!=', $row->id ?? 0)->sum('p_quan');
            $this->check($quantity + $other <= $product->quan, 'Insufficient stock.');
            // Keep the selected options visible on receipts even after catalog edits.
            $title = $product->title;
            if ($variant) {
                $size = DB::table('sizes')->where('id', $variant->size)->value('type');
                $color = DB::table('colors')->where('id', $variant->color)->value('color_name');
                $title = mb_substr($title." ($size / $color)", 0, 255);
            }
            $row->forceFill($user->only(['name','email','address','phone']) + [
                'user_id' => $user->id, 'p_id' => $product->id, 'p_title' => $title,
                'p_image' => $product->image, 'variant_id' => $variantId,
                'size' => $variant?->size, 'color' => $variant?->color,
                'p_price' => $cents / 100, 'p_quan' => $quantity, 'p_total' => $quantity * $cents / 100,
            ])->save();
        });
    }

    public function start($user, $card)
    {
        return DB::transaction(function () use ($user, $card) {
            $this->lockCart($user);
            $rows = cart::where('user_id', $user->id)->orderBy('p_id')->lockForUpdate()->get();
            $this->check($rows->isNotEmpty(), 'Your cart is empty.');
            $items = [];
            $amount = 0;
            foreach ($rows as $row) {
                $qty = (int) $row->p_quan;
                [$product, $variant, $cents] = $this->quote($row->p_id, $row->variant_id, $qty);
                $this->check(round($row->p_price * 100) == $cents, 'Price changed. Update your cart first.');
                $product->decrement('quan', $qty);
                $variant?->decrement('quantity', $qty);
                $amount += $cents * $qty;
                $items[$row->id] = $user->only(['name','email','address','phone']) + [
                    'user_id' => $user->id, 'product_id' => $product->id, 'variant_id' => $variant?->id,
                    'product_title' => $row->p_title, 'image' => $product->image,
                    'quantity' => $qty, 'price' => $cents / 100, 'stock_counted' => true,
                    'payment_status' => $card ? 'Paid' : 'Cash On Delivery', 'delivery_status' => 'Processing',
                ];
            }
            if (!$card) {
                $this->finish($items);
                return;
            }
            $this->check($amount >= 50, 'Minimum card payment is $0.50.');
            $session = $this->gateway->create($amount, $user->id);
            DB::table('checkouts')->insert([
                'user_id' => $user->id, 'items' => json_encode($items, JSON_THROW_ON_ERROR),
                'session_id' => $session->id, 'amount' => $amount, 'created_at' => now(),
            ]);
            return $session->url;
        });
    }

    private function finish($items)
    {
        foreach ($items as $cartId => $item) {
            (new order)->forceFill($item)->save();
            cart::where('user_id', $item['user_id'])->whereKey($cartId)->delete();
        }
    }

    private function release($item)
    {
        products::whereKey($item['product_id'])->increment('quan', $item['quantity']);
        if ($item['variant_id']) {
            pro_details::whereKey($item['variant_id'])->increment('quantity', $item['quantity']);
        }
    }

    // The browser supplies only a lookup key. Verify the frozen order with Stripe.
    public function reconcile($userId, $id, $cancel = false)
    {
        return DB::transaction(function () use ($userId, $id, $cancel) {
            User::lockForUpdate()->findOrFail($userId);
            $payment = DB::table('checkouts')->where('user_id', $userId)
                ->where('session_id', $id)->lockForUpdate()->first();
            abort_unless($payment, 404);
            if ($payment->status !== 'pending') return $payment->status;
            $session = $this->gateway->retrieve($id);
            if ($cancel && $session->status === 'open') $session = $this->gateway->expire($id);
            abort_unless($session->id === $id && (string) $session->client_reference_id === (string) $userId, 403);
            $items = json_decode($payment->items, true, 512, JSON_THROW_ON_ERROR);
            if ($session->status === 'expired' && $session->payment_status === 'unpaid') {
                foreach ($items as $item) $this->release($item);
                $status = 'expired';
            } elseif ($session->status === 'open') {
                return 'pending';
            } else {
                abort_unless($session->status === 'complete' && $session->payment_status === 'paid'
                    && $session->currency === 'usd' && $session->amount_total === (int) $payment->amount, 403);
                $this->finish($items);
                $status = 'paid';
            }
            DB::table('checkouts')->where('id', $payment->id)->update(['status' => $status, 'updated_at' => now()]);
            return $status;
        });
    }

    public function transition($id, $deliver, $owner = null)
    {
        DB::transaction(function () use ($id, $deliver, $owner) {
            $row = order::when($owner, fn ($q) => $q->where('user_id', $owner))->lockForUpdate()->findOrFail($id);
            if (strtolower($row->delivery_status) !== 'processing') return;
            if ($deliver) {
                $row->payment_status = 'Paid';
                $row->delivery_status = 'Delivered';
            } else {
                $this->check(strtolower($row->payment_status) !== 'paid', 'Paid orders require a refund first.');
                if ($row->stock_counted) $this->release($row->toArray());
                $row->delivery_status = 'Canceled';
            }
            $row->save();
        });
    }
}
