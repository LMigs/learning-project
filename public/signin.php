<?php
// public/signin.php
// Sign In page for the web application

require_once __DIR__ . '/../private/includes/init.php';

requires_sign_in();

$class = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';

    $result = sign_in($email, $password);
    if ($result['success']) redirect_to('index.php'); 
    else $class = 'error';

    $message = $result['message'] ?? 'An error has ocurred.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign In</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/../private/templates/header.php'; ?>

    <main>
        <section>
            <div class="card">
                <h1>Sign In</h1>
                <p class="muted">Please enter your credentials to sign in.</p>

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
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <input type="submit" value="Sign In" class="primary">
                    </div>
                </form>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../private/templates/footer.php'; ?>
</body>

</html>