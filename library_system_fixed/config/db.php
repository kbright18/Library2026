<?php
// Database configuration
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "new_library_management";

// Create connection
$conn = mysqli_connect($host, $user, $pass, $dbname);

// Check connection
if (!$conn) {
    die("
    <!DOCTYPE html>
    <html>
    <head>
        <title>Database Error</title>
        <style>
            body { font-family: Arial, sans-serif; background: #f5f5f5; padding: 50px; }
            .error-box { background: white; padding: 30px; border-radius: 8px; max-width: 600px; margin: 0 auto; border-left: 4px solid #dc3545; }
            h2 { color: #dc3545; margin-top: 0; }
            code { background: #f8f9fa; padding: 2px 6px; border-radius: 3px; }
        </style>
    </head>
    <body>
        <div class='error-box'>
            <h2>❌ Database Connection Failed</h2>
            <p><strong>Error:</strong> " . mysqli_connect_error() . "</p>
            <p>Please check:</p>
            <ul>
                <li>XAMPP/MySQL is running</li>
                <li>Database <code>new_library_management</code> exists</li>
                <li>Database credentials are correct in <code>config/db.php</code></li>
            </ul>
            <p><strong>To create the database:</strong></p>
            <ol>
                <li>Open phpMyAdmin (http://localhost/phpmyadmin)</li>
                <li>Click 'Import' tab</li>
                <li>Choose <code>library.sql</code> file</li>
                <li>Click 'Go'</li>
            </ol>
        </div>
    </body>
    </html>
    ");
}

// Set charset to UTF-8
mysqli_set_charset($conn, "utf8mb4");
?>
