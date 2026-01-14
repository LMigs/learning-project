<?php
// private/includes/email.php
// Email helpers (sending verification emails)

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

function send_verification_email(string $email, string $token): bool {
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? 'https' : 'http';
    $base_url = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/\\');
    $verification_link = $scheme . '://' . $_SERVER['HTTP_HOST'] . $base_url . '/verify.php?email=' . urlencode($email) . 
                         '&token=' . urlencode($token);
    $subject = 'Verify your email address';
    $message = "Please click the following link to verify your email address:\n\n" .
               $verification_link . "\n\n" .
               "If you did not sign up for this account, please ignore this email.";
    $message = wordwrap($message, 70);
    $from = 'no-reply@' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
    $headers = "From: $from\r\n" .
               "Reply-To: $from\r\n" .
               "MIME-Version: 1.0\r\n" .
               "Content-type: text/plain; charset=utf-8\r\n";
    return (bool) @mail($email, $subject, $message, $headers);
}
