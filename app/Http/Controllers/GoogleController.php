<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;

class GoogleController extends Controller
{
    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        abort_unless($googleUser->email && ($googleUser->user['email_verified'] ?? $googleUser->user['verified_email'] ?? false), 403);
        $user = User::where('email', $googleUser->email)->first();

        if (!$user) {

            $user = User::create([
                'name' => $googleUser->name,
                'email' => $googleUser->email,
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'email_verified_at' => now(),
                'password' => bcrypt(bin2hex(random_bytes(32))),
                'usertybe' => 0,
            ]);

        } else {

            abort_unless((string) $user->google_id === (string) $googleUser->id, 403);
            $user->update([
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
            ]);
        }

        Auth::login($user);

        return redirect('/');
    }
}