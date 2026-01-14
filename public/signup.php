<?php
// public/signup.php
// Sign Up page for the web application

require_once __DIR__ . '/../private/includes/init.php';

requires_sign_in();

$class = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';
    $c_password = $_POST['c_password'] ?? '';

    if ($password !== $c_password) {
        $class = 'error';
        $message = 'Passwords do not match.';
    } else {
        $result = (sign_up($email, $password));
        if ($result['success']) {
            $class = 'success';
            if (empty($result['verification_sent'])) {
                redirect_to('signin.php');
            }
        } else {
            $class = 'error';
        }
        $message = $result['message'] ?? 'An error occurred.';
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/../private/templates/header.php'; ?>

    <main>
        <section>
            <div class="card">
                <h1>Sign Up</h1>
                <p class="muted">Please enter your details to create an account.</p>

                <?php if (!empty($message)): ?>
                    <div class="<?= htmlspecialchars($class, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form action="" method="POST">
                    <div class="form-group">
                        <label for="email">Email:</label>
                        <input type="email" id="email" name="email"
                            value="<?= isset($email) ? htmlspecialchars($email, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') : '' ?>"
                            required>

                    </div>

                    <div class="form-group">
                        <label for="password">Password:</label>
                        <input type="password" id="password" name="password" minlength="6" maxlength="12" required>
                    </div>

                    <div class="form-group">
                        <label for="c_password">Confirm Password:</label>
                        <input type="password" id="c_password" name="c_password" minlength="6" maxlength="12" required>
                    </div>

                    <div class="form-group">
                        <input type="submit" value="Sign Up" class="primary">
                    </div>
                </form>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../private/templates/footer.php'; ?>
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