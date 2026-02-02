<?php
/**
 * Unified Database Connection File
 * Uses PDO for secure database operations
 * This file replaces connexion.php and include.php
 */

// Database configuration
$host = 'localhost';
$dbname = 'gestion_stagiaire';
$username = 'root';
$password = '';

// Global timezone configuration for entire application
date_default_timezone_set('Africa/Casablanca');

try {
    // Create PDO connection with UTF-8 support
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            // Throw exceptions on errors (easier debugging)
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            
            // Return associative arrays by default
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            
            // Disable emulated prepares for better security
            PDO::ATTR_EMULATE_PREPARES => false
        ]
    );
} catch (PDOException $e) {
    // In production, log this error and show a generic message
    // For development, you can uncomment the line below:
    // die("Database connection failed: " . $e->getMessage());
    
    die("Database connection failed. Please contact the administrator.");
}
?>
