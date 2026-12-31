<?php
$host = getenv("DB_HOST") ?: "mysql-service";
$dbname = getenv("DB_NAME") ?: "appdb";
$username = getenv("DB_USER");
$password = getenv("DB_PASSWORD");

$message = "";
$users = [];

try {
    $conn = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_TIMEOUT => 5
        ]
    );

    $conn->exec("CREATE TABLE IF NOT EXISTS users (
        id INT AUTO_INCREMENT PRIMARY KEY,
        email VARCHAR(255) NOT NULL,
        phone VARCHAR(20) NOT NULL
    )");

    if ($_SERVER["REQUEST_METHOD"] === "POST") {
        $email = trim($_POST["email"] ?? "");
        $phone = trim($_POST["phone"] ?? "");

        if (filter_var($email, FILTER_VALIDATE_EMAIL) && preg_match('/^[0-9+() -]{7,20}$/', $phone)) {
            $stmt = $conn->prepare(
                "INSERT INTO users (email, phone) VALUES (?, ?)"
            );
            $stmt->execute([$email, $phone]);
            header("Location: /?saved=1");
            exit;
        } else {
            $message = "Please enter a valid email and phone number.";
        }
    }

    if (isset($_GET["saved"])) {
        $message = "Data saved successfully!";
    }

    $users = $conn->query(
        "SELECT id, email, phone FROM users ORDER BY id DESC"
    )->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    error_log($e->getMessage());
    $message = "Database connection or query failed. Check PHP logs.";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Project 17 - Persistent Storage</title>
</head>
<body>
    <h2>Project 17 - PHP MySQL Application</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">
        <label>Email:</label>
        <input type="email" name="email" required>

        <br><br>

        <label>Phone Number:</label>
        <input type="tel" name="phone" required>

        <br><br>

        <button type="submit">Save Data</button>
    </form>

    <h3>Saved Records</h3>

    <table border="1" cellpadding="10">
        <tr>
            <th>ID</th>
            <th>Email</th>
            <th>Phone</th>
        </tr>

        <?php foreach ($users as $user): ?>
        <tr>
            <td><?php echo (int)$user["id"]; ?></td>
            <td><?php echo htmlspecialchars($user["email"]); ?></td>
            <td><?php echo htmlspecialchars($user["phone"]); ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>
