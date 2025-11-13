<?php
/**
 * School Management System - Installation Script
 *
 * This script helps set up the database and initial configuration
 */

echo "<h1>School Management System - Installation</h1>";

// Check PHP version
if (version_compare(PHP_VERSION, '8.1.0', '<')) {
    die('<p style="color: red;">Error: PHP 8.1 or higher is required. Current version: ' . PHP_VERSION . '</p>');
}

// Check required extensions
$required_extensions = ['pdo', 'pdo_mysql', 'mbstring', 'json', 'session'];
$missing_extensions = [];

foreach ($required_extensions as $ext) {
    if (!extension_loaded($ext)) {
        $missing_extensions[] = $ext;
    }
}

if (!empty($missing_extensions)) {
    echo '<p style="color: red;">Missing required PHP extensions: ' . implode(', ', $missing_extensions) . '</p>';
    die('<p>Please install the missing extensions and try again.</p>');
}

echo '<p style="color: green;">✓ PHP requirements met</p>';

// Database setup
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $db_host = $_POST['db_host'] ?? 'localhost';
    $db_name = $_POST['db_name'] ?? 'school_management';
    $db_user = $_POST['db_user'] ?? 'root';
    $db_pass = $_POST['db_pass'] ?? '';

    try {
        // Connect to MySQL (without database)
        $pdo = new PDO("mysql:host=$db_host", $db_user, $db_pass);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Create database if it doesn't exist
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$db_name` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");

        // Select the database
        $pdo->exec("USE `$db_name`");

        // Read and execute schema
        $schema = file_get_contents(__DIR__ . '/database/schema.sql');
        $pdo->exec($schema);

        echo '<p style="color: green;">✓ Database setup completed successfully!</p>';
        echo '<p><a href="/">Go to Homepage</a> | <a href="/login">Go to Login</a></p>';

    } catch (Exception $e) {
        echo '<p style="color: red;">Database setup failed: ' . htmlspecialchars($e->getMessage()) . '</p>';
    }
} else {
    // Show setup form
    ?>
    <form method="POST">
        <h2>Database Configuration</h2>

        <div style="margin-bottom: 15px;">
            <label for="db_host">Database Host:</label><br>
            <input type="text" id="db_host" name="db_host" value="localhost" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="db_name">Database Name:</label><br>
            <input type="text" id="db_name" name="db_name" value="school_management" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="db_user">Database Username:</label><br>
            <input type="text" id="db_user" name="db_user" value="root" required>
        </div>

        <div style="margin-bottom: 15px;">
            <label for="db_pass">Database Password:</label><br>
            <input type="password" id="db_pass" name="db_pass" value="">
        </div>

        <button type="submit" style="background: #007bff; color: white; padding: 10px 20px; border: none; border-radius: 5px; cursor: pointer;">
            Install Database
        </button>
    </form>

    <h3>Default Login Credentials</h3>
    <ul>
        <li><strong>Admin:</strong> admin / admin123</li>
        <li><strong>Teacher:</strong> teacher1 / teacher123</li>
        <li><strong>Student:</strong> student1 / student123</li>
        <li><strong>Cashier:</strong> cashier1 / cashier123</li>
    </ul>
    <?php
}
?>