<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetOtp;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;

class ForgotPasswordController extends Controller
{
    // ──────────────────────────────────────────────────────────────
    // STEP 1 — Show "Enter your email" form
    // ──────────────────────────────────────────────────────────────

    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    // ──────────────────────────────────────────────────────────────
    // STEP 2 — Send OTP to the registered email
    // ──────────────────────────────────────────────────────────────

    public function sendOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        // Rate-limit: max 3 OTP requests per email per 5 minutes
        $key = 'otp-send:' . strtolower($request->email);
        if (RateLimiter::tooManyAttempts($key, 3)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'email' => __('messages.otp_too_many_attempts', ['seconds' => $seconds]),
            ]);
        }
        RateLimiter::hit($key, 300); // 5-minute window

        $user = User::where('email', $request->email)->first();

        // Always show the same success message to prevent email enumeration
        if (!$user) {
            return redirect()->route('password.otp.form', ['email' => $request->email])
                ->with('otp_sent', true);
        }

        // Generate a 6-digit OTP
        $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // Store hashed OTP (expires in 10 minutes)
        DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->delete();

        DB::table('password_reset_tokens')->insert([
            'email'      => $request->email,
            'token'      => Hash::make($otp),
            'created_at' => now(),
        ]);

        // Send OTP email
        Mail::to($user->email)->send(new PasswordResetOtp($otp, $user->name));

        return redirect()->route('password.otp.form', ['email' => $request->email])
            ->with('otp_sent', true);
    }

    // ──────────────────────────────────────────────────────────────
    // STEP 3 — Show "Enter OTP" form
    // ──────────────────────────────────────────────────────────────

    public function showOtpForm(Request $request)
    {
        return view('auth.verify-otp', [
            'email' => $request->email,
        ]);
    }

    // ──────────────────────────────────────────────────────────────
    // STEP 4 — Verify OTP, redirect to reset form
    // ──────────────────────────────────────────────────────────────

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp'   => 'required|digits:6',
        ]);

        // Rate-limit: max 5 OTP verify attempts per email per 15 minutes
        $key = 'otp-verify:' . strtolower($request->email);
        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);
            return back()->withErrors([
                'otp' => __('messages.otp_too_many_attempts', ['seconds' => $seconds]),
            ])->withInput();
        }
        RateLimiter::hit($key, 900); // 15-minute window

        $record = DB::table('password_reset_tokens')
            ->where('email', $request->email)
            ->first();

        if (!$record || !Hash::check($request->otp, $record->token)) {
            return back()->withErrors(['otp' => __('messages.otp_invalid')])->withInput();
        }

        // OTP expires after 10 minutes
        if (now()->diffInMinutes($record->created_at) > 10) {
            DB::table('password_reset_tokens')->where('email', $request->email)->delete();
            return back()->withErrors(['otp' => __('messages.otp_expired')])->withInput();
        }

        RateLimiter::clear($key);

        // Mark OTP as verified by storing a signed reset token in session
        $resetToken = hash_hmac('sha256', $request->email . $request->otp, config('app.key'));
        session(['password_reset_verified' => $resetToken, 'password_reset_email' => $request->email]);

        return redirect()->route('password.reset.form');
    }

    // ──────────────────────────────────────────────────────────────
    // STEP 5 — Show "Set new password" form
    // ──────────────────────────────────────────────────────────────

    public function showResetForm(Request $request)
    {
        // Must have a verified OTP session
        if (!session('password_reset_verified') || !session('password_reset_email')) {
            return redirect()->route('password.forgot.form')
                ->withErrors(['email' => __('messages.otp_session_expired')]);
        }

        return view('auth.reset-password', [
            'email' => session('password_reset_email'),
        ]);
    }

    // ──────────────────────────────────────────────────────────────
    // STEP 6 — Save new password
    // ──────────────────────────────────────────────────────────────

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $email = session('password_reset_email');
        $token = session('password_reset_verified');

        if (!$email || !$token) {
            return redirect()->route('password.forgot.form')
                ->withErrors(['email' => __('messages.otp_session_expired')]);
        }

        $user = User::where('email', $email)->first();

        if (!$user) {
            return redirect()->route('password.forgot.form')
                ->withErrors(['email' => __('messages.password_reset_invalid')]);
        }

        $user->update(['password' => Hash::make($request->password)]);

        // Clean up
        DB::table('password_reset_tokens')->where('email', $email)->delete();
        session()->forget(['password_reset_verified', 'password_reset_email']);

        return redirect()->route('login')
            ->with('success', __('messages.password_reset_success'));
    }
}
