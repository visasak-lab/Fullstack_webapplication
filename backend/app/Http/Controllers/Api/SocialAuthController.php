<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\SocialAccount;
use Illuminate\Http\Request;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Str;

class SocialAuthController extends Controller
{
    public function redirect($provider)
    {
        if ($provider !== 'google') {
            return response()->json(['data' => null, 'message' => 'Invalid provider', 'status' => false], 400);
        }

        return Socialite::driver('google')->stateless()->redirect();
    }

    public function callback(Request $request, $provider)
    {
        if ($provider !== 'google') {
            return response()->json(['data' => null, 'message' => 'Invalid provider', 'status' => false], 400);
        }

        $frontendUrl = config('app.frontend_url', 'http://localhost:5173');

        try {
            $socialUser = Socialite::driver('google')->stateless()->user();

            // Find existing social account link
            $socialAccount = SocialAccount::where('provider', 'google')
                ->where('provider_id', $socialUser->getId())
                ->first();

            if ($socialAccount) {
                $user  = $socialAccount->user;
                $token = $user->createToken('api')->plainTextToken;

                return redirect()->away("{$frontendUrl}/auth/callback?token={$token}&user=" . urlencode(json_encode($user)));
            }

            // Find or create the user
            $user = User::where('email', $socialUser->getEmail())->first();

            if (!$user) {
                $user = User::create([
                    'name'     => $socialUser->getName() ?? $socialUser->getNickname() ?? 'User',
                    'email'    => $socialUser->getEmail(),
                    'password' => bcrypt(Str::random(24)),
                    'role'     => 'customer',
                    'avatar'   => $socialUser->getAvatar(),
                ]);
            }

            // Link the Google account
            $user->socialAccounts()->create([
                'provider'               => 'google',
                'provider_id'            => $socialUser->getId(),
                'provider_token'         => $socialUser->token,
                'provider_refresh_token' => $socialUser->refreshToken,
            ]);

            $token = $user->createToken('api')->plainTextToken;

            return redirect()->away("{$frontendUrl}/auth/callback?token={$token}&user=" . urlencode(json_encode($user)));

        } catch (\Exception $e) {
            return redirect()->away("{$frontendUrl}/login?error=" . urlencode($e->getMessage()));
        }
    }
}
