<?php
// private/includes/init.php
// Initializes each request (session, helpers, etc)

require_once __DIR__ . '/functions.php';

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