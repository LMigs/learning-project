<?php
// public/signin.php
// Sign In page for the web application

require_once __DIR__ . '/../private/includes/init.php';

requires_sign_in(false);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $result = sign_in($email, $password);
    if ($result['success']) {
        redirect_to('index.php');
    } else {
        if ($result['error'] === 'invalid_credentials') {
            $error = 'Invalid email or password.';
        } else {
            $error = 'An error occurred: ' . htmlspecialchars($result['error'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <?php include __DIR__ . '/../private/includes/templates/header.php'; ?>

    <main>
        <h2>Sign In</h2>

        <?php if (!empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" required>

            <button type="submit">Sign In</button>
        </form>
    </main>
</body>
</html>