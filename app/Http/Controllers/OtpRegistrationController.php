<?php

namespace App\Http\Controllers;

use App\Models\OtpAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class OtpRegistrationController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_HOURS = 24;
    private const OTP_EXPIRY_MINUTES = 10;
    private const FIREBASE_API_KEY = "AIzaSyCL9lnE6ECXDiqcI0Fy2EKM1_lpqozv3hs";

    public function showRegister(): View
    {
        return view("auth.register");
    }

    public function sendOtp(Request $request)
    {
        $data = $request->validate([
            "full_name" => ["required", "string", "max:150"],
            "email" => ["required", "email", "max:150"],
            "password" => ["required", "string", "min:8", "confirmed"],
            "city" => ["nullable", "string", "max:100"],
            "role" => ["required", "in:client,vendeur"],
        ]);

        $email = strtolower(trim($data["email"]));

        if (User::where("email", $email)->exists()) {
            return back()->withErrors(["email" => "Cet e-mail est deja utilise."])->withInput();
        }

        $record = OtpAttempt::firstOrNew(["email" => $email, "purpose" => "register"]);

        if ($record->banned_until && $record->banned_until->isFuture()) {
            $remaining = $record->banned_until->diffForHumans();
            return back()->withErrors(["email" => "Trop de tentatives. Reessayez dans {$remaining}."])->withInput();
        }

        if (!$record->window_start || $record->window_start->lt(now()->subHours(self::WINDOW_HOURS))) {
            $record->attempts = 0;
            $record->window_start = now();
            $record->banned_until = null;
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            $record->banned_until = now()->addHours(self::WINDOW_HOURS);
            $record->save();
            return back()->withErrors(["email" => "Limite atteinte. Compte bloque pendant 24h."])->withInput();
        }

        $otp = str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);

        $record->purpose = "register";
        $record->attempts = $record->attempts + 1;
        $record->window_start = $record->window_start ?? now();
        $record->otp_code = $otp;
        $record->otp_expires_at = now()->addMinutes(self::OTP_EXPIRY_MINUTES);
        $record->verified = false;
        $record->pending_data = [
            "full_name" => $data["full_name"],
            "password" => $data["password"],
            "city" => $data["city"] ?? null,
            "role" => $data["role"],
        ];
        $record->save();

        try {
            Http::post("https://identitytoolkit.googleapis.com/v1/accounts:signUp?key=" . self::FIREBASE_API_KEY, [
                "email" => $email,
                "password" => $data["password"],
                "returnSecureToken" => true,
            ]);
        } catch (\Throwable $e) {
        }

        try {
            Mail::raw("Votre code de verification Artisana Maroc est : {$otp}\n\nCe code expire dans 10 minutes.", function ($m) use ($email) {
                $m->to($email)->subject("Code de verification - Artisana Maroc");
            });
        } catch (\Throwable $e) {
        }

        session(["otp_email" => $email]);
        return redirect()->route("otp.verify.form")->with("success", "Un code OTP a ete envoye a votre e-mail.");
    }

    public function showVerify(): View
    {
        return view("auth.verify-otp", ["email" => session("otp_email")]);
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            "email" => ["required", "email"],
            "otp" => ["required", "string", "size:6"],
        ]);

        $email = strtolower(trim($request->input("email")));
        $record = OtpAttempt::where("email", $email)->where("purpose", "register")->first();

        if (!$record || !$record->otp_code) {
            return back()->withErrors(["otp" => "Aucune demande en cours."]);
        }

        if ($record->otp_expires_at && $record->otp_expires_at->isPast()) {
            return back()->withErrors(["otp" => "Code expire. Demandez un nouveau code."]);
        }

        if (!hash_equals($record->otp_code, $request->input("otp"))) {
            return back()->withErrors(["otp" => "Code incorrect."]);
        }

        $pending = $record->pending_data;
        if (!$pending) {
            return back()->withErrors(["otp" => "Donnees manquantes."]);
        }

        $user = User::create([
            "role" => $pending["role"],
            "full_name" => $pending["full_name"],
            "email" => $email,
            "password" => $pending["password"],
            "city" => $pending["city"] ?? null,
            "workshop_name" => $pending["role"] === "vendeur" ? __("Mon Atelier") : null,
            "specialty" => $pending["role"] === "vendeur" ? __("Artisanat marocain") : null,
            "email_verified_at" => now(),
        ]);

        $record->verified = true;
        $record->otp_code = null;
        $record->save();

        Auth::login($user);
        $request->session()->regenerate();

        $redirect = $user->isVendeur() ? route("seller.dashboard") : route("client.account");
        return redirect()->to($redirect)->with("success", "Compte verifie et cree avec succes.");
    }

    public function resendOtp(Request $request)
    {
        $email = strtolower(trim($request->input("email", session("otp_email"))));
        if (!$email) {
            return back()->withErrors(["email" => "E-mail requis."]);
        }

        $record = OtpAttempt::where("email", $email)->where("purpose", "register")->first();
        if (!$record || !$record->pending_data) {
            return back()->withErrors(["email" => "Aucune demande en cours."]);
        }

        if ($record->banned_until && $record->banned_until->isFuture()) {
            return back()->withErrors(["email" => "Compte bloque."]);
        }

        if (!$record->window_start || $record->window_start->lt(now()->subHours(self::WINDOW_HOURS))) {
            $record->attempts = 0;
            $record->window_start = now();
            $record->banned_until = null;
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            $record->banned_until = now()->addHours(self::WINDOW_HOURS);
            $record->save();
            return back()->withErrors(["email" => "Limite atteinte. Bloque 24h."]);
        }

        $otp = str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);
        $record->attempts = $record->attempts + 1;
        $record->otp_code = $otp;
        $record->otp_expires_at = now()->addMinutes(self::OTP_EXPIRY_MINUTES);
        $record->save();

        try {
            Mail::raw("Votre code de verification Artisana Maroc est : {$otp}\n\nCe code expire dans 10 minutes.", function ($m) use ($email) {
                $m->to($email)->subject("Code de verification - Artisana Maroc");
            });
        } catch (\Throwable $e) {
        }

        return back()->with("success", "Nouveau code envoye.");
    }
}