<?php
/**
 * db_config.php
 * ---------------------------------------------------------
 * This file handles the central database connection using mysqli.
 * Include this file in any script that requires database access.
 */

define('DB_HOST', 'localhost');
define('DB_USER', 'root'); // Your MySQL username (default is root in XAMPP)
define('DB_PASS', '');     // Your MySQL password (default is empty in XAMPP)
define('DB_NAME', 'isdn_system');

/**
 * Returns a singleton database connection object.
 */
function get_db_connection() {
    static $conn = null;
    
    if ($conn === null) {
        // Create connection
        $conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

        // Check connection
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        // Set charset to ensure emojis/special characters work
        $conn->set_charset("utf8mb4");
    }
    
    return $conn;
}
?>
