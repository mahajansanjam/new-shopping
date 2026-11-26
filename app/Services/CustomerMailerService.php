<?php

namespace App\Services;

use App\Mail\CustomerWelcomeMail;
use Illuminate\Support\Facades\Mail;
use Throwable;

class CustomerMailerService
{
    public static function sendWelcomeEmail(array $customer): array
    {
        $toEmail = trim($customer['email'] ?? '');

        if (empty($toEmail) || !filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return [
                'success' => false,
                'skipped' => true,
                'message' => 'No valid email address provided. Email dispatch skipped.',
            ];
        }

        $username = (string) config('mail.mailers.smtp.username');
        $password = (string) config('mail.mailers.smtp.password');

        if ($username === 'YOUR_MAILTRAP_USERNAME' || empty($username)) {
            return [
                'success' => false,
                'skipped' => true,
                'needs_config' => true,
                'message' => 'Mailtrap credentials not configured yet. Please add your Mailtrap Username & Password in Mailtrap Settings.',
            ];
        }

        if (str_contains($password, '****') || empty($password)) {
            return [
                'success' => false,
                'skipped' => true,
                'needs_config' => true,
                'message' => 'Mailtrap password is masked (contains ****). Copy the full unmasked password from Mailtrap and save it in Mailtrap Settings.',
            ];
        }

        try {
            Mail::to($toEmail, $customer['name'] ?? 'Valued Customer')
                ->send(new CustomerWelcomeMail($customer));

            return [
                'success' => true,
                'skipped' => false,
                'message' => "Welcome email sent successfully to {$toEmail} via Mailtrap!",
            ];
        } catch (Throwable $e) {
            return [
                'success' => false,
                'skipped' => false,
                'error' => $e->getMessage(),
                'message' => 'Mailtrap send failed: ' . $e->getMessage(),
            ];
        }
    }
}
