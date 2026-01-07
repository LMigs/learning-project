<?php
// public/signup.php
// Sign Up page for the web application

require_once __DIR__ . '/../private/includes/init.php';

requires_sign_in(false);

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $c_password = $_POST['c_password'] ?? '';

    if ($password !== $c_password) {
        $error = 'Passwords do not match.';
    } else {
        $result = sign_up($email, $password);
        if ($result['success']) {
            redirect_to('signin.php');
        } else {
            if ($result['error'] === 'Email already in use.') {
                $error = $result['error'];
            } else {
                $error = 'An error occurred: ' . htmlspecialchars($result['error'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="/css/styles.css">
</head>
<body>
    <?php include __DIR__ . '/../private/includes/templates/header.php'; ?>

    <main>
        <h2>Sign Up</h2>

        <?php if (! empty($error)): ?>
            <div class="error"><?= htmlspecialchars($error, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></div>
        <?php endif; ?>

        <form action="" method="POST">
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>

            <label for="password">Password:</label>
            <input type="password" id="password" name="password" minlength="7" maxlength="15" required>

            <label for="c_password">Confirm Password:</label>
            <input type="password" id="c_password" name="c_password" minlength="7" maxlength="15" required>

            <button type="submit">Sign Up</button>
        </form>
    </main>
</body>
</html>
<script>
    // Client-side validation for password confirmation
    const form = document.querySelector('form');
    form.addEventListener('submit', function (event) {
        const password = document.getElementById('password').value;
        const c_password = document.getElementById('c_password').value;
        if (password !== c_password) {
            event.preventDefault();
            alert('Passwords do not match!');
        }
    });
</script>