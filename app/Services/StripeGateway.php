<?php

namespace App\Services;

class StripeGateway
{
    private function sessions()
    {
        $key = config('services.stripe.secret');
        abort_unless(str_starts_with((string) $key, 'sk_test_'), 503, 'Stripe test key required.');
        return (new \Stripe\StripeClient($key))->checkout->sessions;
    }

    public function create($amount, $userId)
    {
        return $this->sessions()->create([
            'mode' => 'payment', 'payment_method_types' => ['card'],
            'client_reference_id' => (string) $userId,
            'expires_at' => time() + 2100,
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => 'usd', 'unit_amount' => $amount,
                    'product_data' => ['name' => 'MIROTECH cart'],
                ],
            ]],
            'success_url' => url('/stripe_success').'?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => url('/show_cart'),
        ]);
    }

    public function retrieve($id)
    {
        return $this->sessions()->retrieve($id);
    }

    public function expire($id)
    {
        return $this->sessions()->expire($id);
    }
}
