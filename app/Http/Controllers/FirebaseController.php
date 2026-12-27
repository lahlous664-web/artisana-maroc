<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;

class FirebaseController extends Controller
{
    public function verify(Request $request): JsonResponse
    {
        $idToken = $request->input('id_token');
        if (!$idToken) {
            return response()->json(['error' => 'Missing token'], 422);
        }

        $apiKey = 'AIzaSyCL9lnE6ECXDiqcI0Fy2EKM1_lpqozv3hs';
        $res = Http::post("https://identitytoolkit.googleapis.com/v1/accounts:lookup?key={$apiKey}", [
            'idToken' => $idToken,
        ]);

        if (!$res->successful()) {
            return response()->json(['error' => 'Invalid token'], 401);
        }

        $users = $res->json('users', []);
        if (empty($users)) {
            return response()->json(['error' => 'User not found'], 401);
        }

        $fbUser = $users[0];
        $email = $fbUser['email'] ?? null;
        $emailVerified = $fbUser['emailVerified'] ?? false;

        if (!$email) {
            return response()->json(['error' => 'No email'], 422);
        }

        if (!$emailVerified) {
            return response()->json(['error' => 'Email not verified'], 403);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            $user = User::create([
                'role' => $request->input('role', 'client'),
                'full_name' => $request->input('full_name', $fbUser['displayName'] ?? $email),
                'email' => $email,
                'password' => bcrypt(str()->random(32)),
                'city' => $request->input('city'),
                'workshop_name' => $request->input('role') === 'vendeur' ? __('Mon Atelier') : null,
                'specialty' => $request->input('role') === 'vendeur' ? __('Artisanat marocain') : null,
                'email_verified_at' => now(),
            ]);
        } else {
            if (!$user->email_verified_at) {
                $user->email_verified_at = now();
                $user->save();
            }
        }

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = $user->isVendeur() ? route('seller.dashboard') : route('client.account');
        return response()->json(['redirect' => $redirect]);
    }
}
