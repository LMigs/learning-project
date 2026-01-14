<?php
// private/includes/utils.php
// Utilities: redirect, token generation, DNS checks

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

function redirect_to(string $url): void {
    header('Location: ' . $url);
    exit;
}

function generate_token(int $bytes = 16): string {
    return bin2hex(random_bytes($bytes));
}

function domain_has_mx(string $email): bool {
    // extract domain from email
    $domain = substr(strrchr($email, "@"), 1);
    // if no domain found
    if (!$domain) {
        return false;
    }
    // check for MX records
    $mxhosts = [];
    if (function_exists('getmxrr')) {
        @getmxrr($domain, $mxhosts);
        return !empty($mxhosts);
    }
    // fallback to checkdnsrr
    return checkdnsrr($domain, 'MX');
}

function returnSuccess(bool $success = false, array $data = []): array {
    $response = array_merge(['success' => $success], $data);
    return $response;
}