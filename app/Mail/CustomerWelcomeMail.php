<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class CustomerWelcomeMail extends Mailable
{
    use Queueable, SerializesModels;

    public array $customer;

    public function __construct(array $customer)
    {
        $this->customer = $customer;
    }

    public function build()
    {
        $customerCode = trim($this->customer['customer_code'] ?? 'CUST-0000');

        return $this->subject("Welcome to Mahajan Karyana Store | Your Khata Profile ({$customerCode})")
            ->view('emails.customer-welcome')
            ->text('emails.customer-welcome-plain');
    }
}
