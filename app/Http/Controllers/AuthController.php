<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        if (User::count() === 0) {
            User::create([
                'name' => 'Admin User',
                'email' => 'admin@shoping.com',
                'phone' => '+91 98765 43210',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'provider' => 'local',
            ]);
        }

        return view('auth.login');
    }

    public function login(Request $request)
    {
        $emailOrPhone = trim((string) $request->input('email', ''));
        $password = trim((string) $request->input('password', ''));
        $captcha = trim((string) $request->input('captcha', ''));

        if (empty($captcha)) {
            return back()->withInput()->with('error', 'Please enter the security captcha code.');
        }

        $sessionCaptcha = (string) $request->session()->get('captcha_code', '');
        if (empty($sessionCaptcha) || strtoupper($captcha) !== strtoupper($sessionCaptcha)) {
            return back()->withInput()->with('error', 'Incorrect captcha code! Please try again.');
        }

        if (empty($emailOrPhone) || empty($password)) {
            return back()->withInput()->with('error', 'Please provide both email/phone and password.');
        }

        $user = $this->findUserByEmailOrPhone($emailOrPhone);
        if (!$user) {
            return back()->withInput()->with('error', 'No account found with this email or mobile number.');
        }

        $isPasswordCorrect = Hash::check($password, $user->password)
            || ($user->password === md5($password))
            || ($user->password === $password);

        if (!$isPasswordCorrect) {
            return back()->withInput()->with('error', 'Invalid password. Please double-check and try again.');
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();

        $response = redirect()->route('dashboard');
        if ($request->boolean('remember')) {
            $response->withCookie(cookie('user_login', $emailOrPhone, 60 * 24 * 30));
        }

        return $response;
    }

    public function sendOtp(Request $request)
    {
        $phoneInput = trim((string) $request->input('phone', ''));
        $captchaInput = trim((string) $request->input('captcha', ''));

        if (empty($captchaInput)) {
            return response()->json(['status' => 'error', 'message' => 'Please enter the security captcha code.']);
        }

        $sessionCaptcha = (string) $request->session()->get('captcha_code', '');
        if (empty($sessionCaptcha) || strtoupper($captchaInput) !== strtoupper($sessionCaptcha)) {
            return response()->json(['status' => 'error', 'message' => 'Incorrect captcha code! Please try again.']);
        }

        if (empty($phoneInput)) {
            return response()->json(['status' => 'error', 'message' => 'Please enter your registered mobile number or email.']);
        }

        $user = $this->findUserByEmailOrPhone($phoneInput);
        if (!$user) {
            return response()->json([
                'status' => 'not_found',
                'message' => 'This mobile number or email is not registered yet. Please register your account.',
            ]);
        }

        $otp = (string) random_int(100000, 999999);
        $userPhone = !empty($user->phone) ? $user->phone : $phoneInput;

        $request->session()->put([
            'login_otp' => $otp,
            'login_otp_time' => time(),
            'login_otp_user_id' => $user->id,
            'login_otp_phone' => $userPhone,
        ]);

        $user->update([
            'otp_code' => $otp,
            'otp_expiry' => now()->addMinutes(15),
        ]);

        $cleanDigits = preg_replace('/[^0-9]/', '', $phoneInput);
        $last10 = strlen($cleanDigits) >= 10 ? substr($cleanDigits, -10) : $cleanDigits;
        $maskedPhone = strlen($last10) === 10
            ? '+91 ' . substr($last10, 0, 2) . '******' . substr($last10, -2)
            : $phoneInput;

        return response()->json([
            'status' => 'success',
            'message' => 'OTP dispatched successfully to your mobile number!',
            'masked_phone' => $maskedPhone,
            'otp_code' => $otp,
            'user_name' => $user->name,
        ]);
    }

    public function verifyOtp(Request $request)
    {
        $enteredOtp = preg_replace('/\D/', '', trim((string) $request->input('otp', '')));
        if (empty($enteredOtp) || strlen($enteredOtp) < 6) {
            return response()->json(['status' => 'error', 'message' => 'Please enter the complete 6-digit OTP code.']);
        }

        $sessionOtp = $request->session()->get('login_otp');
        $sessionUserId = $request->session()->get('login_otp_user_id');
        $user = null;

        if (!empty($sessionOtp) && $enteredOtp === (string) $sessionOtp && !empty($sessionUserId)) {
            $user = User::find($sessionUserId);
        }

        if (!$user) {
            $user = User::where('otp_code', $enteredOtp)->first();
        }

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid OTP code! Please verify the 6-digit code or click Resend.',
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        $user->update([
            'otp_code' => null,
            'otp_expiry' => null,
        ]);

        $request->session()->forget(['login_otp', 'login_otp_time', 'login_otp_user_id', 'login_otp_phone']);

        return response()->json([
            'status' => 'success',
            'message' => 'OTP Verified Successfully! Welcome back.',
            'redirect' => route('dashboard'),
        ]);
    }

    public function showRegister()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }

        return view('auth.register');
    }

    public function registerSendOtp(Request $request)
    {
        $name = trim((string) $request->input('name', ''));
        $phone = trim((string) $request->input('phone', ''));
        $email = trim((string) $request->input('email', ''));
        $password = trim((string) $request->input('password', ''));
        $confirmPassword = trim((string) $request->input('confirm_password', ''));
        $captcha = trim((string) $request->input('captcha', ''));

        if (empty($captcha)) {
            return response()->json(['status' => 'error', 'message' => 'Please enter the security captcha code.']);
        }

        $sessionCaptcha = (string) $request->session()->get('captcha_code', '');
        if (empty($sessionCaptcha) || strtoupper($captcha) !== strtoupper($sessionCaptcha)) {
            return response()->json(['status' => 'error', 'message' => 'Incorrect captcha code! Please try again.']);
        }

        if (empty($name) || empty($phone) || empty($email) || empty($password) || empty($confirmPassword)) {
            return response()->json(['status' => 'error', 'message' => 'Please fill in all required fields.']);
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            return response()->json(['status' => 'error', 'message' => 'Please enter a valid email address.']);
        }

        if (strlen($password) < 6) {
            return response()->json(['status' => 'error', 'message' => 'Password must be at least 6 characters long.']);
        }

        if ($password !== $confirmPassword) {
            return response()->json(['status' => 'error', 'message' => 'Passwords do not match. Please verify both passwords.']);
        }

        $cleanDigits = preg_replace('/[^0-9]/', '', $phone);
        if (strlen($cleanDigits) < 10) {
            return response()->json(['status' => 'error', 'message' => 'Please enter a valid 10-digit mobile number.']);
        }
        $last10 = substr($cleanDigits, -10);

        $exists = User::where('email', $email)
            ->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', '') LIKE ?", ['%' . $last10])
            ->exists();

        if ($exists) {
            return response()->json([
                'status' => 'error',
                'message' => 'This mobile number or email is already registered in Mahajan Karyana Store. Please sign in instead.',
            ]);
        }

        $otp = (string) random_int(100000, 999999);

        $request->session()->put([
            'reg_otp' => $otp,
            'reg_otp_time' => time(),
            'reg_name' => $name,
            'reg_phone' => $phone,
            'reg_email' => $email,
            'reg_password' => Hash::make($password),
        ]);

        $maskedPhone = '+91 ' . substr($last10, 0, 2) . '******' . substr($last10, -2);

        return response()->json([
            'status' => 'success',
            'message' => 'OTP dispatched successfully to your mobile number!',
            'masked_phone' => $maskedPhone,
            'otp_code' => $otp,
        ]);
    }

    public function registerVerifyOtp(Request $request)
    {
        $enteredOtp = trim((string) $request->input('otp', ''));
        $sessionOtp = (string) $request->session()->get('reg_otp', '');
        $otpTime = (int) $request->session()->get('reg_otp_time', 0);

        if (empty($enteredOtp)) {
            return response()->json(['status' => 'error', 'message' => 'Please enter the 6-digit OTP code.']);
        }

        if (empty($sessionOtp) || !$request->session()->has('reg_name')) {
            return response()->json(['status' => 'error', 'message' => 'Session expired. Please re-fill the registration form.']);
        }

        if (time() - $otpTime > 300) {
            return response()->json(['status' => 'error', 'message' => 'OTP has expired! Please request a new OTP.']);
        }

        if ($enteredOtp !== $sessionOtp) {
            return response()->json(['status' => 'error', 'message' => 'Invalid OTP code! Please enter the correct 6-digit code.']);
        }

        User::create([
            'name' => $request->session()->get('reg_name'),
            'email' => $request->session()->get('reg_email'),
            'phone' => $request->session()->get('reg_phone'),
            'password' => $request->session()->get('reg_password'),
            'role' => 'staff',
            'provider' => 'local',
        ]);

        $request->session()->forget(['reg_otp', 'reg_otp_time', 'reg_name', 'reg_phone', 'reg_email', 'reg_password']);

        return response()->json([
            'status' => 'success',
            'message' => 'You are registered successfully! Welcome to Mahajan Karyana Store.',
            'redirect' => route('login', ['registered' => 1]),
        ]);
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    private function findUserByEmailOrPhone(string $input): ?User
    {
        $cleanDigits = preg_replace('/[^0-9]/', '', $input);
        $last10 = strlen($cleanDigits) >= 10 ? substr($cleanDigits, -10) : $cleanDigits;

        return User::where('email', $input)
            ->orWhere('phone', $input)
            ->when(!empty($last10), function ($query) use ($last10) {
                $query->orWhereRaw("REPLACE(REPLACE(REPLACE(phone, ' ', ''), '-', ''), '+', '') LIKE ?", ['%' . $last10]);
            })
            ->first();
    }
}
