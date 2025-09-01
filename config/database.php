<?php

// Database configuration
define('DB_HOST', 'localhost');
define('DB_PORT', '5433'); // Default port for PostgreSQL
define('DB_NAME', 'tasks'); // Choose a name for your database
define('DB_USER', 'postgres');      // Replace with your PostgreSQL username
define('DB_PASSWORD', 'root'); // Replace with your PostgreSQL password

/**
 * Establishes a database connection using PDO.
 *
 * @return PDO The PDO database connection object.
 */
function getDBConnection(): PDO
{
    // Data Source Name (DSN)
    $dsn = sprintf('pgsql:host=%s;port=%s;dbname=%s', DB_HOST, DB_PORT, DB_NAME);

    try {
        $pdo = new PDO($dsn, DB_USER, DB_PASSWORD, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, // Throw exceptions on error
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, // Fetch results as associative arrays
            PDO::ATTR_EMULATE_PREPARES => false, // Use real prepared statements
        ]);
    } catch (PDOException $e) {
        // For a real application, you would log this error and show a generic message
        die('Database connection failed: ' . $e->getMessage());
    }

    return $pdo;
}
