<?php
// private/includes/auth.php
// User registration, verification and authentication

if (!defined('APP_BOOTSTRAPPED')) {
    http_response_code(403);
    exit('Forbidden');
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/utils.php';
require_once __DIR__ . '/email.php';

function sign_up(string $email, string $password): array {
    $email = strtolower(trim($email));
    // validate email format and domain
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) return returnSuccess(false, ['message' => 'Invalid email format.']);
    // check if domain has MX records
    if (!domain_has_mx($email)) return returnSuccess(false, ['message' => 'Invalid email domain.']);

    try {
        $password_hash = password_hash($password, PASSWORD_DEFAULT);
        $verification_token = generate_token();

        $pdo = get_pdo();
        $stmt = $pdo->prepare('SELECT verified FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($user) {
            if ($user['verified']) return returnSuccess(false, ['message' => 'Email already exists and is verified.']);
            $update = $pdo->prepare('UPDATE users SET verification_token = ?, verification_token_expires_at = DATE_ADD(NOW(), INTERVAL 15 MINUTE), password_hash = ?, created_at = NOW() WHERE id = ?');
            $update->execute([$verification_token, $password_hash, $email]);
            send_verification_email($email, $verification_token);
            return returnSuccess(true, ['message' => 'Verification email sent.', 'verification_sent' => true]);
        }
        $insert_stmt = $pdo->prepare('INSERT INTO users (email, password_hash, verification_token, verification_token_expires_at) VALUES (?, ?, ?, DATE_ADD(NOW(), INTERVAL 15 MINUTE))');
        $insert_stmt->execute([$email, $password_hash, $verification_token]);
        send_verification_email($email, $verification_token);
        return returnSuccess(true, ['message' => 'Verification email sent.', 'verification_sent' => true]);
    } catch (PDOException $e) {
        return returnSuccess(false, ['message' => 'An error occurred.']);
    }
}

function verify_email(string $email, string $token): array {
    try {
        $pdo  = get_pdo();
        $stmt = $pdo->prepare('SELECT verification_token, verification_token_expires_at, verified FROM users WHERE email = ? LIMIT 1');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) return returnSuccess(false, ['message' => 'No account found for that email.']);
        if ($user['verified']) return returnSuccess(true, ['message' => 'Email already verified.']);
        if ($user['verification_token_expires_at']) {
            $expires = DateTime::createFromFormat('Y-m-d H:i:s', $user['verification_token_expires_at']);
            if ($expires && $expires < new DateTime()) return returnSuccess(false, ['message' => 'Verification token has expired.']);
        }
        if (!hash_equals($user['verification_token'] ?? '', $token)) return returnSuccess(false, ['message' => 'Invalid verification token.']);
        $update_stmt = $pdo->prepare('UPDATE users SET verified = 1, verification_token = NULL, verification_token_expires_at = NULL WHERE email = ?');
        $update_stmt->execute([$email]);
        return returnSuccess(true, ['message' => 'Verified successfully. You may now sign in.']);
    } catch (PDOException $e) {
        return returnSuccess(false, ['message' => 'An error occurred.']);
    }
}

function sign_in(string $email, string $password): array {
    try {
        $pdo  = get_pdo();
        $stmt = $pdo->prepare('SELECT id, password_hash, verified FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($user) {
            if (empty($user['verified'])) return returnSuccess(false, ['message' => 'Email not verified.']);
            if (password_verify($password, $user['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = $user['id'];
                return returnSuccess(true, ['message' => 'Signed in successfully.']);
            }
        }
        return returnSuccess(false, ['message' => 'Invalid email or password.']);
    } catch (PDOException $e) {
        return returnSuccess(false, ['message' => $e->getMessage()]);
    }
}