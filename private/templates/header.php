<?php
// private/includes/templates/header.php
// Header template included on each page

require_once __DIR__ . '/../includes/init.php';
?>
<header>
    <div class="logo">
        <a href="index.php">User Authentication Project</a>
    </div>
    <nav>
        <?php if (!is_signed_in()): ?>
            <ul>
                <li><a href="signin.php">Sign In</a></li>
                <li><a href="signup.php">Sign Up</a></li>
        <?php else: ?>
                <li><a href="signout.php">Sign Out</a></li>
            </ul>
        <?php endif; ?>
        <ul>
            <li><button id="theme-toggle" class="primary" aria-pressed="false" title="Toggle theme">Toggle theme</button></li>
        </ul>
    </nav>
</header>