<?php

use App\Http\Controllers\AadhaarController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CaptchaController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DirectChatController;
use App\Http\Controllers\HelpChatController;
use App\Http\Controllers\MailSettingsController;
use App\Http\Controllers\StaffController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::get('/captcha', [CaptchaController::class, 'generate'])->name('captcha');

// Authentication & Registration Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/send-otp', [AuthController::class, 'sendOtp'])->name('otp.send');
Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register/send-otp', [AuthController::class, 'registerSendOtp'])->name('register.send-otp');
Route::post('/register/verify-otp', [AuthController::class, 'registerVerifyOtp'])->name('register.verify-otp');

Route::get('/auth/{provider}/redirect', [AuthController::class, 'socialRedirect'])
    ->whereIn('provider', ['google', 'facebook'])
    ->name('oauth.redirect');
Route::get('/auth/{provider}/callback', [AuthController::class, 'socialCallback'])
    ->whereIn('provider', ['google', 'facebook'])
    ->name('oauth.callback');

Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

// Authenticated CRM Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Customers & Khata
    Route::get('/customers', [CustomerController::class, 'index'])->name('customers.index');
    Route::get('/customers/create', [CustomerController::class, 'create'])->name('customers.create');
    Route::post('/customers', [CustomerController::class, 'store'])->name('customers.store');
    Route::get('/customers/{customer}/edit', [CustomerController::class, 'edit'])->name('customers.edit');
    Route::match(['put', 'post'], '/customers/{customer}', [CustomerController::class, 'update'])->name('customers.update');
    Route::delete('/customers/{customer}', [CustomerController::class, 'destroy'])->name('customers.destroy');

    // Legacy lead redirects
    Route::redirect('/leads', '/customers');
    Route::redirect('/leads/create', '/customers/create');

    // Staff & Delivery Boys
    Route::get('/staff', [StaffController::class, 'index'])->name('staff.index');
    Route::get('/staff/create', [StaffController::class, 'create'])->name('staff.create');
    Route::post('/staff', [StaffController::class, 'store'])->name('staff.store');
    Route::get('/staff/{staff}/edit', [StaffController::class, 'edit'])->name('staff.edit');
    Route::match(['put', 'post'], '/staff/{staff}', [StaffController::class, 'update'])->name('staff.update');
    Route::delete('/staff/{staff}', [StaffController::class, 'destroy'])->name('staff.destroy');

    // Aadhaar Live KYC Verification
    Route::get('/verify-aadhaar', [AadhaarController::class, 'index'])->name('aadhaar.index');
    Route::post('/aadhaar/save', [AadhaarController::class, 'saveVerification'])->name('aadhaar.save');
    Route::match(['get', 'post'], '/aadhaar/validate', [AadhaarController::class, 'validateNumber'])->name('aadhaar.validate');
    Route::get('/aadhaar/list', [AadhaarController::class, 'listVerifications'])->name('aadhaar.list');
    Route::get('/print-kyc', [AadhaarController::class, 'printCertificate'])->name('aadhaar.print');

    // Mailtrap SMTP Setup & Tester
    Route::get('/test-mail', [MailSettingsController::class, 'index'])->name('mail.test');
    Route::post('/test-mail/save', [MailSettingsController::class, 'saveConfig'])->name('mail.save');
    Route::post('/test-mail/send', [MailSettingsController::class, 'sendTest'])->name('mail.send');

    // Help Chat AI Assistant API
    Route::get('/chat/history', [HelpChatController::class, 'history'])->name('chat.history');
    Route::match(['get', 'post'], '/chat/clear', [HelpChatController::class, 'clear'])->name('chat.clear');
    Route::post('/chat/send', [HelpChatController::class, 'send'])->name('chat.send');

    // WhatsApp-style 1-to-1 Direct Chat
    Route::get('/messages', [DirectChatController::class, 'index'])->name('messages.index');
    Route::get('/messages/contacts', [DirectChatController::class, 'contacts'])->name('messages.contacts');
    Route::get('/messages/thread/{user}', [DirectChatController::class, 'thread'])->name('messages.thread');
    Route::post('/messages/send/{user}', [DirectChatController::class, 'send'])->name('messages.send');
    Route::post('/messages/typing/{user}', [DirectChatController::class, 'typing'])->name('messages.typing');
    Route::delete('/messages/item/{message}', [DirectChatController::class, 'deleteMessage'])->name('messages.delete');
    Route::post('/messages/clear/{user}', [DirectChatController::class, 'clearConversation'])->name('messages.clear');
    Route::get('/messages/attachment/{message}', [DirectChatController::class, 'attachment'])->name('messages.attachment');
    Route::post('/messages/create-user', [DirectChatController::class, 'createUser'])->name('messages.create-user');
});
