<?php
// private/includes/templates/header.php
// Header template included on each page

require_once __DIR__ . '/../init.php';
?>
<header>
    <h1><a href="index.php">Home</a></h1>
    <nav>
        <?php if (! is_signed_in()): ?>
            <ul>
                <li><a href="signin.php">Sign In</a></li>
                <li><a href="signup.php">Sign Up</a></li>
            </ul>
        <?php else: ?>
            <ul>
                <li><a href="signout.php">Sign Out</a></li>
            </ul>
        <?php endif; ?>
    </nav>
</header>