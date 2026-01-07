<?php
// private/includes/db.php
// Creates a connection to the database using MySQLi

require_once __DIR__ . '/config.php';

// Returns a PDO instance connected to the database
function get_pdo(): PDO {
    // Use a static variable to hold the PDO instance
    static $pdo = null;
    if ($pdo instanceof PDO) {
        return $pdo;
    }

    // Retrieve database configuration from environment variables
    $host = $_ENV['DB_HOST'];
    $port = $_ENV['DB_PORT'];
    $dbname = $_ENV['DB_NAME'];
    $charset = $_ENV['DB_CHARSET'];
    $username = $_ENV['DB_USER'];
    $password = $_ENV['DB_PASSWORD'];

    // Validate required configuration
    if ($dbname === '' || $username === '') {
        throw new RuntimeException('Database configuration incomplete.');
    }

    // Create DSN string
    $dsn = 'mysql:host=' . $host . ';port=' . $port . ';dbname=' . $dbname . ';charset=' . $charset;

    // PDO options
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES => false,
    ];

    // Create and return PDO instance
    try {
        $pdo = new PDO($dsn, $username, $password, $options);
        return $pdo;
    } catch (PDOException $e) {
        error_log('DB connect error: ' . $e->getMessage());
        throw new RuntimeException('Database connection failed.');
    }
}
?>