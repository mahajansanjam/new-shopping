<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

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

    /**
     * Redirect the user to the Google or Facebook OAuth consent screen.
     */
    public function socialRedirect(Request $request, string $provider)
    {
        $originRoute = $request->query('origin') === 'register' ? 'register' : 'login';
        $meta = $this->oauthProviderConfig($provider);
        [$clientId, $clientSecret] = $this->oauthCredentials($provider);

        if (empty($clientId) || empty($clientSecret)) {
            $envPrefix = strtoupper($provider);
            return redirect()->route($originRoute)->with([
                'error' => "{$meta['label']} OAuth is not configured yet. Please add {$envPrefix}_CLIENT_ID and {$envPrefix}_CLIENT_SECRET in your .env file.",
                'oauth_error' => true,
            ]);
        }

        $state = Str::random(40);
        $request->session()->put([
            'oauth_state' => $state,
            'oauth_provider' => $provider,
            'oauth_origin' => $originRoute,
        ]);

        $params = array_merge([
            'client_id' => $clientId,
            'redirect_uri' => $this->resolveOauthRedirectUri($provider),
            'response_type' => 'code',
            'scope' => $meta['scope'],
            'state' => $state,
        ], $meta['extra_params']);

        return redirect()->away($meta['auth_url'] . '?' . http_build_query($params));
    }

    /**
     * Handle the OAuth callback from Google or Facebook and log the user in.
     */
    public function socialCallback(Request $request, string $provider)
    {
        $originRoute = $request->session()->pull('oauth_origin', 'login');
        $expectedState = (string) $request->session()->pull('oauth_state', '');
        $expectedProvider = (string) $request->session()->pull('oauth_provider', '');
        $meta = $this->oauthProviderConfig($provider);

        if ($request->filled('error')) {
            return redirect()->route($originRoute)->with([
                'error' => "{$meta['label']} sign-in was cancelled or denied.",
                'oauth_error' => true,
            ]);
        }

        $state = (string) $request->query('state', '');
        $code = (string) $request->query('code', '');

        if (
            empty($expectedState)
            || $expectedProvider !== $provider
            || !hash_equals($expectedState, $state)
            || empty($code)
        ) {
            return redirect()->route($originRoute)->with([
                'error' => "Invalid {$meta['label']} authentication session. Please try again.",
                'oauth_error' => true,
            ]);
        }

        [$clientId, $clientSecret] = $this->oauthCredentials($provider);
        if (empty($clientId) || empty($clientSecret)) {
            return redirect()->route($originRoute)->with([
                'error' => "{$meta['label']} OAuth credentials are missing in .env.",
                'oauth_error' => true,
            ]);
        }

        try {
            $tokenResponse = Http::asForm()->timeout(15)->post($meta['token_url'], [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri' => $this->resolveOauthRedirectUri($provider),
                'code' => $code,
                'grant_type' => 'authorization_code',
            ]);

            $accessToken = $tokenResponse->json('access_token');
            if (!$tokenResponse->successful() || empty($accessToken)) {
                return redirect()->route($originRoute)->with([
                    'error' => "Could not complete {$meta['label']} sign-in. Please verify your OAuth redirect URI and credentials.",
                    'oauth_error' => true,
                ]);
            }

            $profileResponse = Http::withToken($accessToken)
                ->timeout(15)
                ->get($meta['user_url'], $meta['user_query'] ?? []);

            $profile = $profileResponse->json();
            if (!$profileResponse->successful() || !is_array($profile)) {
                return redirect()->route($originRoute)->with([
                    'error' => "Failed to fetch your {$meta['label']} account details.",
                    'oauth_error' => true,
                ]);
            }
        } catch (Throwable $e) {
            return redirect()->route($originRoute)->with([
                'error' => "Unable to connect to {$meta['label']} authentication server. Please try again.",
                'oauth_error' => true,
            ]);
        }

        $email = trim((string) ($profile['email'] ?? ''));
        $name = trim((string) ($profile['name'] ?? ''));

        if ($email === '') {
            return redirect()->route($originRoute)->with([
                'error' => "Your {$meta['label']} account did not return an email address. Please allow email access or use Mobile OTP.",
                'oauth_error' => true,
            ]);
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            $user = User::create([
                'name' => Str::limit($name !== '' ? $name : Str::before($email, '@'), 100, ''),
                'email' => Str::limit($email, 100, ''),
                'phone' => null,
                'password' => Hash::make(Str::random(32)),
                'role' => 'staff',
                'provider' => $provider,
            ]);
        }

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard');
    }

    private function oauthProviderConfig(string $provider): array
    {
        return match ($provider) {
            'google' => [
                'label' => 'Google',
                'auth_url' => 'https://accounts.google.com/o/oauth2/v2/auth',
                'token_url' => 'https://oauth2.googleapis.com/token',
                'user_url' => 'https://www.googleapis.com/oauth2/v3/userinfo',
                'user_query' => [],
                'scope' => 'openid email profile',
                'extra_params' => ['prompt' => 'select_account'],
            ],
            'facebook' => [
                'label' => 'Facebook',
                'auth_url' => 'https://www.facebook.com/v19.0/dialog/oauth',
                'token_url' => 'https://graph.facebook.com/v19.0/oauth/access_token',
                'user_url' => 'https://graph.facebook.com/me',
                'user_query' => ['fields' => 'id,name,email'],
                'scope' => 'email,public_profile',
                'extra_params' => [],
            ],
            default => abort(404),
        };
    }

    private function oauthCredentials(string $provider): array
    {
        return [
            trim((string) config("services.{$provider}.client_id", '')),
            trim((string) config("services.{$provider}.client_secret", '')),
        ];
    }

    private function resolveOauthRedirectUri(string $provider): string
    {
        $configured = trim((string) config("services.{$provider}.redirect", ''));
        if ($configured !== '') {
            return Str::startsWith($configured, ['http://', 'https://'])
                ? $configured
                : url($configured);
        }

        return route('oauth.callback', ['provider' => $provider]);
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
