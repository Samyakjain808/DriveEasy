<?php
require_once __DIR__ . '/config.php';

/**
 * Returns a singleton PDO connection.
 * Throws PDOException on failure (set to silent for production).
 */
function getDB(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $dbFile = __DIR__ . '/../database/car_rental.sqlite';
        $dsn = 'sqlite:' . $dbFile;
        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ];
        try {
            $pdo = new PDO($dsn, null, null, $options);
            // Enable foreign keys for SQLite
            $pdo->exec('PRAGMA foreign_keys = ON;');
        } catch (PDOException $e) {
            // In production: log error, show generic message
            die('<div style="font-family:sans-serif;color:red;padding:20px;">
                  <strong>Database connection failed.</strong><br>
                  <small>' . htmlspecialchars($e->getMessage()) . '</small>
                 </div>');
        }
    }

    return $pdo;
}
