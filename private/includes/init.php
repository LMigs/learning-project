<?php
// private/includes/init.php
// Initializes each request (session, helpers, etc)

// Define a bootstrap constant used by include-only files as a guard.
// This prevents those files from being executed directly by HTTP requests.
define('APP_BOOTSTRAPPED', true);

require_once __DIR__ . '/utils.php';
require_once __DIR__ . '/email.php';
require_once __DIR__ . '/auth.php';
require_once __DIR__ . '/session.php';

session_set_cookie_params([
    'lifetime' => 0,
    'path'     => '/',
    'domain'   => $_SERVER['HTTP_HOST'],
    'secure'   => isset($_SERVER['HTTPS']),
    'httponly' => true,
    'samesite' => 'Lax',
]);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['__initiated'])) {
    session_regenerate_id(true);
    $_SESSION['__initiated'] = true;
}
?>