<?php
// private/includes/config.php
// Loads configuration settings for the application

$filepath = __DIR__ . '/../.env';

// check if .env exists
if (!file_exists($filepath)) {
    throw new Exception('Environment file not found: ' . $filepath);
}

// check if .env is readable
if (!is_readable($filepath)) {
    throw new Exception('Environment file is not readable: ' . $filepath);
}

// read each line from .env
$lines = file($filepath, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

// parse and set environment variables
foreach ($lines as $line) {
    $line = trim($line);
    // ignore comments
    if ($line === '' || strpos($line, '#') === 0) {
        continue;
    }
    // ignore lines without value assignment
    if (strpos($line, '=') === false) {
        continue;
    }

    // split key=value
    [$key, $value] = explode('=', $line, 2);

    $key   = trim($key);
    $value = trim($value);

    // set environment variable
    $_ENV[$key] = $value;
}
?>