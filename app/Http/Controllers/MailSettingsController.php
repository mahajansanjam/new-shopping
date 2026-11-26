<?php

namespace App\Http\Controllers;

use App\Services\CustomerMailerService;
use Illuminate\Http\Request;

class MailSettingsController extends Controller
{
    public function index()
    {
        return view('mail.test-mail', [
            'mailHost' => config('mail.mailers.smtp.host'),
            'mailPort' => config('mail.mailers.smtp.port'),
            'mailUsername' => config('mail.mailers.smtp.username'),
            'mailPassword' => config('mail.mailers.smtp.password'),
            'mailFromEmail' => config('mail.from.address'),
            'mailFromName' => config('mail.from.name'),
            'testResult' => session('testResult'),
        ]);
    }

    public function saveConfig(Request $request)
    {
        $validated = $request->validate([
            'mail_host' => 'required|string',
            'mail_port' => 'required|integer',
            'mail_username' => 'required|string',
            'mail_password' => 'required|string',
            'mail_from_email' => 'required|email',
            'mail_from_name' => 'required|string',
        ]);

        $envPath = base_path('.env');
        if (!is_writable($envPath)) {
            return back()->with('saveError', 'Could not save to .env file. Please check file permissions.');
        }

        $updates = [
            'MAIL_HOST' => $validated['mail_host'],
            'MAIL_PORT' => (string) $validated['mail_port'],
            'MAIL_USERNAME' => $validated['mail_username'],
            'MAIL_PASSWORD' => $validated['mail_password'],
            'MAIL_ENCRYPTION' => 'tls',
            'MAIL_FROM_ADDRESS' => $validated['mail_from_email'],
            'MAIL_FROM_NAME' => '"' . str_replace('"', '\"', $validated['mail_from_name']) . '"',
        ];

        $content = file_get_contents($envPath);
        foreach ($updates as $key => $val) {
            if (preg_match("/^{$key}=.*/m", $content)) {
                $content = preg_replace("/^{$key}=.*/m", "{$key}={$val}", $content);
            } else {
                $content .= PHP_EOL . "{$key}={$val}";
            }
        }

        file_put_contents($envPath, $content);

        return redirect()->route('mail.test', ['saved' => 1]);
    }

    public function sendTest(Request $request)
    {
        $testTo = trim((string) $request->input('test_to', 'customer@example.com'));

        $testResult = CustomerMailerService::sendWelcomeEmail([
            'customer_code' => 'CUST-DEMO',
            'name' => 'Ramesh Kumar (Sample Customer)',
            'email' => $testTo,
            'phone' => '9876543210',
            'alternate_phone' => '9876543211',
            'address' => 'Shop No. 5, Main Bazar',
            'landmark' => 'Near Shiv Mandir',
            'city' => 'Local City',
            'khata_type' => 'Regular Monthly Khata',
            'credit_limit' => 5000.00,
            'opening_balance' => 0.00,
            'ration_preferences' => 'Aashirvaad Atta 10kg, Fortune Mustard Oil 5L, Basmati Rice 5kg',
            'delivery_day' => 'Every Sunday Morning',
        ]);

        return redirect()->route('mail.test')->with('testResult', $testResult);
    }
}
