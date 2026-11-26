<?php

namespace Tests\Feature;

use App\Mail\CustomerWelcomeMail;
use App\Models\AadhaarVerification;
use App\Models\Customer;
use App\Models\Staff;
use App\Models\User;
use App\Services\VerhoeffService;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CrmConversionTest extends TestCase
{
    use DatabaseTransactions;

    public function test_guest_pages_and_auth_redirect()
    {
        $this->get('/login')->assertStatus(200)->assertSee('Mahajan Karyana Store');
        $this->get('/register')->assertStatus(200)->assertSee('Create Account');
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/captcha')->assertStatus(200);
    }

    public function test_password_and_otp_login_and_registration_flows()
    {
        $user = User::create([
            'name' => 'Test Owner',
            'email' => 'owner_test_' . uniqid() . '@example.com',
            'phone' => '9988776655',
            'password' => Hash::make('secret123'),
            'role' => 'admin',
            'provider' => 'local',
        ]);

        // Password login
        $this->withSession(['captcha_code' => 'AB12C'])
            ->post('/login', [
                'email' => $user->email,
                'password' => 'secret123',
                'captcha' => 'AB12C',
            ])
            ->assertRedirect(route('dashboard'));

        $this->post('/logout')->assertRedirect(route('login'));

        // OTP login
        $otpResponse = $this->withSession(['captcha_code' => 'XYZ12'])
            ->postJson('/send-otp', [
                'phone' => '9988776655',
                'captcha' => 'XYZ12',
            ]);

        $otpResponse->assertStatus(200)->assertJsonPath('status', 'success');
        $otp = $otpResponse->json('otp_code');

        $this->postJson('/verify-otp', ['otp' => $otp])
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->post('/logout');

        // Registration OTP flow
        $regEmail = 'new_staff_' . uniqid() . '@example.com';
        $regSend = $this->withSession(['captcha_code' => 'REG99'])
            ->postJson('/register/send-otp', [
                'name' => 'New Staff Test',
                'phone' => '9123456789',
                'email' => $regEmail,
                'password' => 'pass1234',
                'confirm_password' => 'pass1234',
                'captcha' => 'REG99',
            ]);

        $regSend->assertStatus(200)->assertJsonPath('status', 'success');
        $regOtp = $regSend->json('otp_code');

        $this->postJson('/register/verify-otp', ['otp' => $regOtp])
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('users', ['email' => $regEmail, 'role' => 'staff']);
    }

    public function test_dashboard_and_customer_crud_with_welcome_email()
    {
        Mail::fake();
        $user = User::first() ?? User::create([
            'name' => 'Admin User',
            'email' => 'admin_dash_' . uniqid() . '@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $this->actingAs($user);

        $this->get('/dashboard')->assertStatus(200)->assertSee('Mahajan Karyana Store');
        $this->get('/customers')->assertStatus(200)->assertSee('Customer Directory');
        $this->get('/customers/create')->assertStatus(200)->assertSee('Open Khata');

        $uniquePhone = '98111' . random_int(10000, 99999);
        $createRes = $this->postJson('/customers', [
            'name' => 'Ramesh Test Customer',
            'phone' => $uniquePhone,
            'email' => 'ramesh_test@example.com',
            'address' => 'Main Bazar',
            'city' => 'Jalandhar',
            'credit_limit' => 5000,
            'opening_balance' => 250,
            'ration_preferences' => 'Atta 10kg',
        ]);

        $createRes->assertStatus(200)
            ->assertJsonPath('status', 'success')
            ->assertJsonPath('customer_name', 'Ramesh Test Customer');

        Mail::assertSent(CustomerWelcomeMail::class);

        $customerId = $createRes->json('customer_id');
        $this->get("/customers/{$customerId}/edit")->assertStatus(200)->assertSee('Ramesh Test Customer');

        $this->postJson("/customers/{$customerId}", [
            'name' => 'Ramesh Updated',
            'phone' => $uniquePhone,
            'current_balance' => 100,
        ])->assertStatus(200)->assertJsonPath('status', 'success');

        $this->assertDatabaseHas('customers', ['id' => $customerId, 'name' => 'Ramesh Updated']);

        $this->deleteJson("/customers/{$customerId}")
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');

        $this->assertDatabaseMissing('customers', ['id' => $customerId]);
    }

    public function test_staff_crud_aadhaar_kyc_chat_and_mail_pages()
    {
        $user = User::first() ?? User::create([
            'name' => 'Admin User',
            'email' => 'admin_staff_' . uniqid() . '@example.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        $this->actingAs($user);

        // Staff pages & CRUD
        $this->get('/staff')->assertStatus(200)->assertSee('Staff & Delivery Boys Directory');
        $this->get('/staff/create')->assertStatus(200)->assertSee('Add New Staff Member');

        $staffPhone = '98222' . random_int(10000, 99999);
        $staffCreate = $this->postJson('/staff', [
            'name' => 'Vikas Delivery Test',
            'phone' => $staffPhone,
            'role' => 'Delivery Boy',
            'salary' => 12000,
        ]);

        $staffCreate->assertStatus(200)->assertJsonPath('status', 'success');
        $staffId = $staffCreate->json('staff_id');

        $this->get("/staff/{$staffId}/edit")->assertStatus(200)->assertSee('Vikas Delivery Test');

        $this->postJson("/staff/{$staffId}", [
            'name' => 'Vikas Updated',
            'phone' => $staffPhone,
            'role' => 'Counter Cashier',
            'salary' => 14000,
        ])->assertStatus(200)->assertJsonPath('status', 'success');

        $this->deleteJson("/staff/{$staffId}")->assertStatus(200)->assertJsonPath('status', 'success');

        // Verhoeff + Aadhaar KYC
        $this->assertFalse(VerhoeffService::validate('123456789012'));
        $this->assertTrue(VerhoeffService::validate('999999990019'));

        $this->get('/verify-aadhaar')->assertStatus(200)->assertSee('Aadhaar Card Live Camera Verification');
        $this->getJson('/aadhaar/validate?number=999999990019')
            ->assertStatus(200)
            ->assertJsonPath('valid', true);

        $saveAadhaar = $this->postJson('/aadhaar/save', [
            'aadhaar_number' => '999999990019',
            'person_name' => 'Test Citizen',
            'dob' => '01/01/1990',
            'gender' => 'Male',
        ]);
        $saveAadhaar->assertStatus(200)->assertJsonPath('status', 'success');
        $kycCode = $saveAadhaar->json('data.verification_code');

        $this->getJson('/aadhaar/list')->assertStatus(200)->assertJsonPath('status', 'success');
        $this->get('/print-kyc?code=' . urlencode($kycCode))->assertStatus(200)->assertSee($kycCode);

        // Help Chat API
        $this->postJson('/chat/send', ['message' => "What are today's sales?"])
            ->assertStatus(200)
            ->assertJsonPath('status', 'success');
        $this->getJson('/chat/history')->assertStatus(200)->assertJsonPath('status', 'success');
        $this->postJson('/chat/clear')->assertStatus(200)->assertJsonPath('status', 'success');

        // Mailtrap page
        $this->get('/test-mail')->assertStatus(200)->assertSee('Mailtrap SMTP Setup');
    }
}
