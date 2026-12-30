<?php
$host = getenv("DB_HOST");
$dbname = getenv("DB_NAME");
$username = getenv("DB_USER");
$password = getenv("DB_PASSWORD");

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname",
        $username,
        $password
    );

    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    echo "<h2>PHP Application Connected to MySQL Successfully!</h2>";
    echo "<p>Database: " . htmlspecialchars($dbname) . "</p>";

} catch (PDOException $e) {
    http_response_code(500);
    echo "Database connection failed. Check application logs.";
    error_log($e->getMessage());
}
?>

