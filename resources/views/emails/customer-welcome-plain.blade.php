Welcome to Mahajan Karyana Store, {{ $customer['name'] ?? 'Valued Customer' }}!

Your Khata Profile has been opened successfully.
Customer Code: {{ $customer['customer_code'] ?? 'CUST-0000' }}
Phone: +91 {{ $customer['phone'] ?? '' }}
Khata Type: {{ $customer['khata_type'] ?? 'Regular Monthly Khata' }}
Credit Limit: Rs. {{ $customer['credit_limit'] ?? 5000.00 }}
Opening Balance: Rs. {{ $customer['opening_balance'] ?? 0.00 }}
Delivery Address: {{ $customer['address'] ?? 'Local Area' }}, {{ $customer['city'] ?? 'Local' }}

Thank you for choosing Mahajan Karyana Store!
