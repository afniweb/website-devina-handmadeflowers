<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\PasswordResetCodeMail;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password');
    }

    public function sendVerificationEmail(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
        ]);

        $email = strtolower(trim($data['email']));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()
                ->withErrors(['email' => 'Email tersebut belum terdaftar di sistem kami.'])
                ->withInput();
        }

        if (!$user->is_active) {
            return back()
                ->withErrors(['email' => 'Akun ini sedang dinonaktifkan. Hubungi Pengelola toko.'])
                ->withInput();
        }

        // Generate 6-digit OTP verification code & store hashed in password_resets table
        $otpCode = (string) random_int(100000, 999999);

        DB::table('password_resets')->where('email', $email)->delete();
        DB::table('password_resets')->insert([
            'email' => $email,
            'token' => Hash::make($otpCode),
            'created_at' => now(),
        ]);

        $resetUrl = route('password.reset', ['email' => $email, 'code' => $otpCode]);
        $sentViaSmtp = false;

        try {
            Mail::to($user->email)->send(new PasswordResetCodeMail($user->name, $user->email, $otpCode, $resetUrl));
            $sentViaSmtp = config('mail.default') === 'smtp';
        } catch (\Throwable $e) {
            Log::warning('SMTP gagal, fallback ke log lokal untuk reset password: ' . $e->getMessage());
            Log::info("[RESET PASSWORD EMAIL] To: {$user->email} | Kode Verifikasi: {$otpCode} | Link: {$resetUrl}");
            $sentViaSmtp = false;
        }

        $redirect = redirect()->route('password.reset', ['email' => $email])
            ->with('success', 'Kode verifikasi 6 digit telah dikirim ke email terdaftar ' . $email . '. Silakan cek kotak masuk email Anda (berlaku 15 menit).');

        // In local development (MAIL_MAILER=log or SMTP unavailable), show local dev preview notice so testing works seamlessly
        if (!$sentViaSmtp && config('app.debug')) {
            $redirect->with('local_mail_preview', [
                'email' => $user->email,
                'code' => $otpCode,
                'url' => $resetUrl,
            ]);
        }

        return $redirect;
    }

    public function showResetForm(Request $request)
    {
        $email = (string) $request->query('email', old('email', ''));
        $code = (string) $request->query('code', old('code', ''));

        return view('auth.reset-password', compact('email', 'code'));
    }

    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'email.exists' => 'Email tersebut tidak terdaftar.',
            'code.required' => 'Kode verifikasi 6 digit wajib diisi.',
            'code.digits' => 'Kode verifikasi harus terdiri dari 6 angka.',
            'password.min' => 'Kata sandi baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $email = strtolower(trim($data['email']));
        $record = DB::table('password_resets')->where('email', $email)->first();

        if (!$record) {
            return back()->withErrors([
                'code' => 'Permintaan reset tidak ditemukan atau sudah digunakan. Silakan minta kode baru.',
            ])->withInput();
        }

        // Check 15-minute expiry
        if (Carbon::parse($record->created_at)->addMinutes(15)->isPast()) {
            DB::table('password_resets')->where('email', $email)->delete();
            return back()->withErrors([
                'code' => 'Kode verifikasi sudah kedaluwarsa (lebih dari 15 menit). Silakan minta kode verifikasi baru.',
            ])->withInput();
        }

        // Verify hashed 6-digit OTP
        if (!Hash::check($data['code'], $record->token)) {
            return back()->withErrors([
                'code' => 'Kode verifikasi email tidak sesuai. Periksa kembali kode 6 digit di email Anda.',
            ])->withInput();
        }

        // Update user's password in database & remove used token
        $user = User::where('email', $email)->firstOrFail();
        $user->update([
            'password' => Hash::make($data['password']),
        ]);

        DB::table('password_resets')->where('email', $email)->delete();

        $loginRoute = $user->isStaff() ? 'staff.login' : 'login';

        return redirect()->route($loginRoute)
            ->with('success', 'Kata sandi untuk ' . $email . ' berhasil diperbarui! Silakan masuk menggunakan kata sandi baru Anda.');
    }
}
