<?php
// private/includes/session.php
// Session helpers and page guards

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/utils.php';

function is_signed_in(): bool {
    return isset($_SESSION['user_id']);
}

function requires_sign_in(bool $require = false): void {
    if ($require && !is_signed_in()) redirect_to('signin.php');
    elseif (!$require && is_signed_in()) redirect_to('index.php');
}

function sign_out(): void {
    session_unset();
    session_destroy();
    redirect_to('signin.php');
}