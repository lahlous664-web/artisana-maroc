<?php

namespace App\Http\Controllers;

use App\Models\OtpAttempt;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;

class ForgotPasswordController extends Controller
{
    private const MAX_ATTEMPTS = 5;
    private const WINDOW_HOURS = 24;
    private const OTP_EXPIRY_MINUTES = 10;

    public function showForm(): View
    {
        return view("auth.forgot-password");
    }

    public function sendResetOtp(Request $request)
    {
        $request->validate(["email" => ["required", "email"]]);
        $email = strtolower(trim($request->input("email")));

        if (!User::where("email", $email)->exists()) {
            return back()->withErrors(["email" => "Aucun compte associe a cet e-mail."])->withInput();
        }

        $record = OtpAttempt::firstOrNew(["email" => $email, "purpose" => "reset"]);

        if ($record->banned_until && $record->banned_until->isFuture()) {
            return back()->withErrors(["email" => "Compte bloque. Reessayez plus tard."])->withInput();
        }

        if (!$record->window_start || $record->window_start->lt(now()->subHours(self::WINDOW_HOURS))) {
            $record->attempts = 0;
            $record->window_start = now();
            $record->banned_until = null;
        }

        if ($record->attempts >= self::MAX_ATTEMPTS) {
            $record->banned_until = now()->addHours(self::WINDOW_HOURS);
            $record->save();
            return back()->withErrors(["email" => "Limite atteinte. Bloque 24h."])->withInput();
        }

        $otp = str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);
        $record->email = $email;
        $record->purpose = "reset";
        $record->attempts = $record->attempts + 1;
        $record->window_start = $record->window_start ?? now();
        $record->otp_code = $otp;
        $record->otp_expires_at = now()->addMinutes(self::OTP_EXPIRY_MINUTES);
        $record->verified = false;
        $record->pending_data = null;
        $record->save();

        try {
            Mail::raw("Votre code de reinitialisation Artisana Maroc est : {$otp}\n\nExpire dans 10 minutes.", function ($m) use ($email) {
                $m->to($email)->subject("Reinitialisation de mot de passe - Artisana Maroc");
            });
        } catch (\Throwable $e) {
        }

        session(["reset_email" => $email]);
        return redirect()->route("password.verify.form")->with("success", "Code envoye a votre e-mail.");
    }

    public function showVerify(): View
    {
        return view("auth.verify-reset-otp", ["email" => session("reset_email")]);
    }

    public function verifyResetOtp(Request $request)
    {
        $request->validate(["email" => ["required", "email"], "otp" => ["required", "string", "size:6"]]);
        $email = strtolower(trim($request->input("email")));
        $record = OtpAttempt::where("email", $email)->where("purpose", "reset")->first();

        if (!$record || !$record->otp_code) {
            return back()->withErrors(["otp" => "Aucune demande en cours."]);
        }
        if ($record->otp_expires_at && $record->otp_expires_at->isPast()) {
            return back()->withErrors(["otp" => "Code expire."]);
        }
        if (!hash_equals($record->otp_code, $request->input("otp"))) {
            return back()->withErrors(["otp" => "Code incorrect."]);
        }

        $record->verified = true;
        $record->otp_code = null;
        $record->save();

        session(["reset_verified_email" => $email]);
        return redirect()->route("password.reset.form")->with("success", "Code verifie. Definissez un nouveau mot de passe.");
    }

    public function showReset(): View
    {
        return view("auth.reset-password", ["email" => session("reset_verified_email")]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            "email" => ["required", "email"],
            "password" => ["required", "string", "min:8", "confirmed"],
        ]);
        $email = strtolower(trim($request->input("email")));

        if (session("reset_verified_email") !== $email) {
            return back()->withErrors(["email" => "Verification requise."]);
        }

        $user = User::where("email", $email)->first();
        if (!$user) {
            return back()->withErrors(["email" => "Utilisateur introuvable."]);
        }

        $user->password = $request->input("password");
        $user->save();

        session()->forget(["reset_email", "reset_verified_email"]);
        return redirect()->route("login")->with("success", "Mot de passe reinitialise. Connectez-vous.");
    }
}