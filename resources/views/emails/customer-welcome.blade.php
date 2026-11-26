@php
    $customerName = trim($customer['name'] ?? 'Valued Customer');
    $customerCode = trim($customer['customer_code'] ?? 'CUST-0000');
    $phone = trim($customer['phone'] ?? '');
    $alternatePhone = trim($customer['alternate_phone'] ?? '');
    $address = trim($customer['address'] ?? 'Local Area');
    $landmark = trim($customer['landmark'] ?? '');
    $city = trim($customer['city'] ?? 'Local');
    $khataType = trim($customer['khata_type'] ?? 'Regular Monthly Khata');
    $creditLimit = floatval($customer['credit_limit'] ?? 5000.00);
    $openingBalance = floatval($customer['opening_balance'] ?? 0.00);
    $rationPreferences = trim($customer['ration_preferences'] ?? 'General Grocery & Monthly Ration');
    $deliveryDay = trim($customer['delivery_day'] ?? 'Anytime on Order');

    $fullAddress = $address;
    if (!empty($landmark)) {
        $fullAddress .= ', Near ' . $landmark;
    }
    $fullAddress .= ', ' . $city;
    $whatsappContact = preg_replace('/[^0-9]/', '', $alternatePhone ?: $phone);
@endphp
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to Mahajan Karyana Store</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f1f5f9; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #1e293b; line-height: 1.6;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f1f5f9; padding: 30px 10px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" style="max-width: 600px; background-color: #ffffff; border-radius: 16px; overflow: hidden; box-shadow: 0 10px 30px rgba(0,0,0,0.06); border: 1px solid #e2e8f0;">
                    <tr>
                        <td style="background: linear-gradient(135deg, #16a34a 0%, #15803d 100%); padding: 35px 30px; text-align: center; color: #ffffff;">
                            <div style="display: inline-block; width: 50px; height: 50px; line-height: 50px; background: rgba(255,255,255,0.2); border-radius: 14px; margin-bottom: 12px; font-size: 26px;">
                                🌾
                            </div>
                            <h1 style="margin: 0 0 6px; font-size: 24px; font-weight: 800; letter-spacing: -0.02em;">Mahajan Karyana Store</h1>
                            <p style="margin: 0; font-size: 13px; opacity: 0.9; letter-spacing: 0.08em; text-transform: uppercase; font-weight: 600;">Grocery, Daily Essentials &amp; Retail Khata CRM</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 35px 30px;">
                            <h2 style="margin: 0 0 12px; font-size: 20px; color: #0f172a; font-weight: 800;">
                                Welcome, {{ $customerName }}! 👋
                            </h2>
                            <p style="margin: 0 0 20px; font-size: 15px; color: #475569;">
                                We are delighted to welcome you to <strong>Mahajan Karyana Store</strong>. Your customer account and digital Khata profile have been successfully set up.
                            </p>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" style="background-color: #f8fafc; border: 1px solid #e2e8f0; border-radius: 12px; margin-bottom: 25px;">
                                <tr>
                                    <td style="padding: 18px 20px; border-bottom: 1px solid #e2e8f0;">
                                        <table width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="font-size: 13px; color: #64748b; font-weight: 600; text-transform: uppercase;">Customer Code</td>
                                                <td align="right" style="font-size: 15px; font-weight: 800; color: #16a34a;">{{ $customerCode }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 20px; border-bottom: 1px solid #e2e8f0;">
                                        <table width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="font-size: 13px; color: #64748b;">Registered Mobile</td>
                                                <td align="right" style="font-size: 14px; font-weight: 700; color: #0f172a;">+91 {{ $phone }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 20px; border-bottom: 1px solid #e2e8f0;">
                                        <table width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="font-size: 13px; color: #64748b;">Khata Account Type</td>
                                                <td align="right" style="font-size: 14px; font-weight: 700; color: #0f172a;">{{ $khataType }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 20px; border-bottom: 1px solid #e2e8f0;">
                                        <table width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="font-size: 13px; color: #64748b;">Approved Credit Limit</td>
                                                <td align="right" style="font-size: 14px; font-weight: 800; color: #0f172a;">₹{{ number_format($creditLimit, 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 20px; border-bottom: 1px solid #e2e8f0;">
                                        <table width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="font-size: 13px; color: #64748b;">Opening / Udhar Balance</td>
                                                <td align="right" style="font-size: 14px; font-weight: 800; color: {{ $openingBalance > 0 ? '#dc2626' : '#16a34a' }};">₹{{ number_format($openingBalance, 2) }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 20px; border-bottom: 1px solid #e2e8f0;">
                                        <table width="100%" cellspacing="0" cellpadding="0">
                                            <tr>
                                                <td style="font-size: 13px; color: #64748b;">Preferred Delivery Schedule</td>
                                                <td align="right" style="font-size: 14px; font-weight: 600; color: #0f172a;">{{ $deliveryDay }}</td>
                                            </tr>
                                        </table>
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 14px 20px;">
                                        <div style="font-size: 13px; color: #64748b; margin-bottom: 4px;">Delivery Address:</div>
                                        <div style="font-size: 14px; color: #0f172a; font-weight: 600;">{{ $fullAddress }}</div>
                                    </td>
                                </tr>
                            </table>

                            @if(!empty($rationPreferences))
                            <div style="background-color: #ecfdf5; border: 1px solid #a7f3d0; border-radius: 12px; padding: 18px 20px; margin-bottom: 25px;">
                                <div style="font-size: 14px; font-weight: 800; color: #065f46; margin-bottom: 6px;">
                                    🛒 Preferred Monthly Ration &amp; Grocery Items:
                                </div>
                                <div style="font-size: 14px; color: #047857;">
                                    {!! nl2br(e($rationPreferences)) !!}
                                </div>
                            </div>
                            @endif

                            <h3 style="font-size: 15px; font-weight: 800; color: #0f172a; margin: 0 0 12px;">Why shop with Mahajan Karyana?</h3>
                            <table width="100%" cellspacing="0" cellpadding="0" style="margin-bottom: 25px;">
                                <tr>
                                    <td style="padding: 6px 0; font-size: 14px; color: #475569;">
                                        🌾 <strong>100% Pure &amp; Fresh:</strong> Chakki Atta, Pure Mustard Oils, Desi Ghee, Basmati Rice &amp; Quality Dals.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; font-size: 14px; color: #475569;">
                                        🚚 <strong>Free Doorstep Delivery:</strong> Easy home delivery in your neighborhood on your preferred schedule.
                                    </td>
                                </tr>
                                <tr>
                                    <td style="padding: 6px 0; font-size: 14px; color: #475569;">
                                        📒 <strong>Transparent Digital Khata:</strong> Instant bills and accurate credit tracking with zero confusion.
                                    </td>
                                </tr>
                            </table>

                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0">
                                <tr>
                                    <td align="center">
                                        <a href="https://wa.me/91{{ $whatsappContact }}?text={{ urlencode('Hello Mahajan Karyana Store, my Customer Code is ' . $customerCode . '. I would like to order groceries.') }}"
                                           style="display: inline-block; background: #16a34a; color: #ffffff; text-decoration: none; padding: 14px 28px; border-radius: 30px; font-weight: 700; font-size: 15px; box-shadow: 0 4px 15px rgba(22, 163, 74, 0.35);">
                                            💬 Order on WhatsApp
                                        </a>
                                    </td>
                                </tr>
                            </table>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; padding: 25px 30px; text-align: center; color: #64748b; font-size: 12px;">
                            <p style="margin: 0 0 6px; font-weight: 700; color: #0f172a;">Mahajan Karyana Store</p>
                            <p style="margin: 0 0 6px;">Your Trusted Neighborhood Grocery Store</p>
                            <p style="margin: 0; opacity: 0.8;">Delivered securely via Mailtrap &bull; {{ date('Y') }} All rights reserved.</p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
