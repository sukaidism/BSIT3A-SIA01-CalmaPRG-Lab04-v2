<?php
// Mailtrap email service configuration and functions

// SMTP credentials - TODO: Update with your Mailtrap credentials
define('SMTP_USER', '62693c26137256'); // Add your Mailtrap SMTP username
define('SMTP_PASS', '42c039fa75306e'); // Add your Mailtrap SMTP password
define('SMTP_HOST', 'sandbox.smtp.mailtrap.io:2525');
define('MAIL_FROM', 'store@example.com');
define('MAIL_FROM_NAME', 'CMS Store');

/**
 * Send order confirmation email
 * 
 * @param int $order_id Order ID
 * @param string $customer_name Customer full name
 * @param string $customer_email Customer email address
 * @param array $cart_items Array of cart items with product details
 * @param float $total Order total amount
 * @return bool True if email sent successfully, false otherwise
 */
function sendOrderConfirmationEmail($order_id, $customer_name, $customer_email, $cart_items, $total) {
    // Skip if credentials not configured
    if (empty(SMTP_USER) || empty(SMTP_PASS)) {
        error_log('Mailtrap credentials not configured');
        return false;
    }

    // Build order items list for email
    $items_list = "";
    foreach ($cart_items as $item) {
        $items_list .= "<tr>";
        $items_list .= "<td style='border: 1px solid #ddd; padding: 8px;'>" . htmlspecialchars($item['name']) . "</td>";
        $items_list .= "<td style='border: 1px solid #ddd; padding: 8px;'>" . intval($item['quantity']) . "</td>";
        $items_list .= "<td style='border: 1px solid #ddd; padding: 8px;'>" . number_format($item['price'], 2) . "</td>";
        $items_list .= "<td style='border: 1px solid #ddd; padding: 8px;'>" . number_format($item['subtotal'], 2) . "</td>";
        $items_list .= "</tr>";
    }

    // Build email body
    $emailBody = <<<EOD
From: Legacy CMS <legacycms@example.com>
To: {$customer_name} <{$customer_email}>
Subject: Order Confirmation #{$order_id}
Content-Type: text/html; charset="utf-8"

<!doctype html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
</head>
<body style="font-family: sans-serif;">
    <div style="display: block; margin: auto; max-width: 600px;" class="main">
        <h1 style="font-size: 24px; font-weight: bold; margin-top: 20px">Order Confirmation</h1>
        <p>Dear {$customer_name},</p>
        <p>Thank you for your order! Your order #{$order_id} has been confirmed.</p>
        <h3>Order Details:</h3>
        <table style="width: 100%; border-collapse: collapse;">
        <thead>
        <tr style="background-color: #f2f2f2;">
        <th style="border: 1px solid #ddd; padding: 8px;">Product</th>
        <th style="border: 1px solid #ddd; padding: 8px;">Quantity</th>
        <th style="border: 1px solid #ddd; padding: 8px;">Price</th>
        <th style="border: 1px solid #ddd; padding: 8px;">Subtotal</th>
        </tr>
        </thead>
        <tbody>
        {$items_list}
        </tbody>
        <tfoot>
        <tr style="font-weight: bold;">
        <td colspan="3" style="border: 1px solid #ddd; padding: 8px; text-align: right;">Total:</td>
        <td style="border: 1px solid #ddd; padding: 8px;">{$total}</td>
        </tr>
        </tfoot>
        </table>
        <p style="margin-top: 20px;">We will process your order shortly.</p>
        <p>Best regards,<br>CMS Store Team</p>
    </div>
</body>
</html>
EOD;

    // Initialize cURL
    $ch = curl_init();
    curl_setopt_array($ch, [
        CURLOPT_URL => "smtp://" . SMTP_HOST,
        CURLOPT_USERNAME => SMTP_USER,
        CURLOPT_PASSWORD => SMTP_PASS,
        CURLOPT_MAIL_FROM => MAIL_FROM,
        CURLOPT_MAIL_RCPT => [$customer_email],
        CURLOPT_UPLOAD => true,
        CURLOPT_INFILESIZE => strlen($emailBody),
        CURLOPT_READDATA => fopen('data://text/plain,' . $emailBody, 'r'),
        CURLOPT_VERBOSE => false,
    ]);

    // Execute
    $result = curl_exec($ch);
    
    if ($result === false) {
        error_log('Mail failed: ' . curl_error($ch));
        curl_close($ch);
        return false;
    }
    
    curl_close($ch);
    return true;
}
