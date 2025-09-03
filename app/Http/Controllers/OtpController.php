<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Otp;
use App\Mail\OtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use App\Models\User;

class OtpController extends Controller
{
    // show send OTP page
    public function index()
    {
        return view('send_otp');
    }

    // send OTP to email
    public function send(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $email = $request->email;

        // simple rate limit: 3 sends per minute
        $key = 'send-otp:' . $email;
        if (RateLimiter::tooManyAttempts($key, 3)) {
            return back()->with('error', 'Too many requests. Try again later.');
        }
        RateLimiter::hit($key, 60);

        // invalidate previous unused OTPs for this email
        Otp::where('email', $email)->where('used', false)->update(['used' => true]);

        // generate OTP and store its hash
        $code = random_int(100000, 999999);
        $codeHash = hash('sha256', $code);

        // Log before creating OTP
        Log::info("Creating OTP for email: $email with code hash: $codeHash");

        $otp = Otp::create([
            'email' => $email,
            'code_hash' => $codeHash,
            'expires_at' => Carbon::now()->addMinutes(5),
            'ip' => $request->ip(),
            'user_agent' => substr($request->userAgent() ?? '', 0, 255),
        ]);

        // Log after creating OTP
        Log::info("Created OTP with ID: {$otp->id} and used status: {$otp->used}");

        // send email
        Mail::to($email)->send(new OtpMail($code));
        // For production consider ->queue(new OtpMail($code));

        // Store email in session and redirect to verify page
        session(['otp_email' => $email]);
        return redirect('/otp/verify')->with('message', 'OTP sent to your email. Check inbox/spam.');
    }

    // show verify OTP page
    public function verifyForm()
    {
        if (!session('otp_email')) {
            return redirect('/otp')->with('error', 'Please send OTP first.');
        }
        return view('verify_otp');
    }

   // Verify OTP (simplified)
    public function verify(Request $request)
{
    // Check OTP is given
    $request->validate([
        'code' => 'required|digits:6'
    ]);

    // Get email from session
    $email = session('otp_email');
    if (!$email) {
        return back()->with('error', 'Session expired. Try again.');
    }

    // Find latest valid OTP
    $otp = Otp::where('email', $email)
              ->where('used', false)
              ->where('expires_at', '>', now())
              ->latest()
              ->first();

    if (!$otp) {
        return back()->with('error', 'OTP not found or expired.');
    }

    // Check OTP match
    if ($otp->code !== $request->code) {
        return back()->with('error', 'Invalid OTP.');
    }

    // Mark OTP as used
    $otp->update(['used' => true]);

    // Mark user as verified
    $user = User::where('email', $email)->first();
    if ($user && !$user->email_verified_at) {
        $user->email_verified_at = now();
        $user->save();
    }

    return back()->with('success', 'Email verified!');
}

}