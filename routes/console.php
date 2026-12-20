<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;

/*
|--------------------------------------------------------------------------
| Console Routes
|--------------------------------------------------------------------------
|
| This file is where you may define all of your Closure based console
| commands. Each Closure is bound to a command instance allowing a
| simple approach to interacting with each command's IO methods.
|
*/

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Generate local demo credentials on demand. Never change an existing user.
Artisan::command('demo:users', function () {
    if (!app()->environment('local') || config('database.default') !== 'sqlite') {
        $this->error('Only available for local SQLite previews.');
        return 1;
    }
    foreach (['customer' => 0, 'admin' => 1] as $name => $role) {
        $email = $name.'@example.test';
        if (\App\Models\User::where('email', $email)->exists()) {
            $this->info("$email already exists.");
            continue;
        }
        $password = bin2hex(random_bytes(10));
        \App\Models\User::create([
            'name' => ucfirst($name), 'email' => $email, 'email_verified_at' => now(),
            'password' => bcrypt($password), 'usertybe' => $role,
            'phone' => '00000000', 'address' => 'Demo address',
        ]);
        $this->info("$email $password");
    }
})->purpose('Create local demonstration accounts');

// Recover paid or expired sessions even when the buyer closes the browser.
Artisan::command('payments:sync', function () {
    $pending = \Illuminate\Support\Facades\DB::table('checkouts')->where('status','pending')->get();
    foreach ($pending as $payment) {
        try {
            app(\App\Services\Checkout::class)->reconcile($payment->user_id, $payment->session_id);
        } catch (\Throwable $error) {
            report($error);
            $this->error('Unable to verify checkout '.$payment->id);
        }
    }
})->purpose('Reconcile pending Stripe test sessions');
