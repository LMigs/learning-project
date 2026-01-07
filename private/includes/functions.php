<?php
// private/includes/functions.php
// Contains utility functions for user authentication and redirection

require_once __DIR__ . '/db.php';

// Redirect to a specified url
function redirect_to(string $url): void {
    header('Location: ' . $url);
    exit;
}

// Check if user is signed in
function is_signed_in(): bool {
    return isset($_SESSION['user_id']);
}

// Require user to (not) be signed in, otherwise redirect to sign-in page
function requires_sign_in(bool $require): void {
    if ($require && !is_signed_in()) {
        redirect_to('signin.php');
    } elseif (! $require && is_signed_in()) {
        redirect_to('index.php');
    }
}

// Sign in the user with email and password
// Returns an array: ['success' => bool, ...]
function sign_in(string $email, string $password): array {
    try {
        $pdo  = get_pdo();
        $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = $user['id'];
            $pdo = null;
            return ['success' => true];
        }

        $pdo = null;
        return ['success' => false, 'error' => 'invalid_credentials'];
    } catch (PDOException $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Sign up a new user with email and password
// Returns an array: ['success' => bool, ...]
function sign_up(string $email, string $password): array {
    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    try {
        $pdo  = get_pdo();
        $stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
        $stmt->execute([$email, $passwordHash]);
        $pdo = null;
        return ['success' => true];
    } catch (PDOException $e) {
        $sqlState = $e->getCode();
        if ($sqlState === '23000') {
            return ['success' => false, 'error' => 'Email already in use.'];
        }
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Sign out the user by destroying the session
function sign_out(): void {
    session_unset();
    session_destroy();

    redirect_to('signin.php');
}
?>