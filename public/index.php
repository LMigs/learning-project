<?php
// public/index.php
// Entry point for the web application

require_once __DIR__ . '/../private/includes/init.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    <link rel="stylesheet" href="css/style.css">
</head>

<body>
    <?php include __DIR__ . '/../private/templates/header.php'; ?>

    <main>
        <section>
            <div class="card">
                <h1>Home Page</h1>
                <p class="muted">This is the main landing page of the web application.</p>
            </div>
        </section>
    </main>

    <?php include __DIR__ . '/../private/templates/footer.php'; ?>
</body>

</html>