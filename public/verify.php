<?php
// public/verify.php
// Email Verification page for the web application

require_once __DIR__ . '/../private/includes/init.php';

requires_sign_in();

$token = $_GET['token'] ?? '';
$email = $_GET['email'] ?? '';
$class = '';
$message = '';

if ($token && $email) {
    $result = (verify_email($email, $token));
    if ($result['success']) $class = 'success';
    else $class = 'error';
    $message = $result['message'] ?? 'An error occurred.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/../private/templates/header.php'; ?>

    <main>
        <section>
            <div class="card">

                <h1>Email Verification</h1>

                <?php if (!empty($message)): ?>
                    <div class="<?= htmlspecialchars($class, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
                        <?= htmlspecialchars($message, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../private/templates/footer.php'; ?>
</body>

</html>