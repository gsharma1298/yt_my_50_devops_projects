<?php
$message = "";
$success = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
    } elseif (!preg_match('/^[0-9]{10,15}$/', $phone)) {
        $message = "Please enter a valid phone number (10-15 digits).";
    } else {
        try {
            $conn = new PDO(
                "mysql:host=" . getenv("DB_HOST") .
                ";dbname=" . getenv("DB_NAME") . ";charset=utf8mb4",
                getenv("DB_USER"),
                getenv("DB_PASSWORD"),
                [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]
            );

            $stmt = $conn->prepare(
                "INSERT INTO users (email, phone) VALUES (:email, :phone)"
            );

            $stmt->execute([
                ":email" => $email,
                ":phone" => $phone
            ]);

            $message = "Details saved successfully!";
            $success = true;

        } catch (PDOException $e) {
            error_log($e->getMessage());
            $message = "Unable to save details. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>User Registration</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 350px;
            max-width: 85%;
        }
        h2 { text-align: center; }
        label { display: block; margin-top: 15px; }
        input {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .success { color: green; }
        .error { color: red; }
    </style>
</head>
<body>
    <div class="container">
        <h2>User Registration</h2>

        <?php if ($message): ?>
            <p class="<?= $success ? 'success' : 'error' ?>">
                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
            </p>
        <?php endif; ?>

        <form method="POST">
            <label for="email">Email Address</label>
            <input type="email" id="email" name="email"
                   placeholder="Enter your email" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone"
                   placeholder="Enter your phone number"
                   pattern="[0-9]{10,15}" required>

            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>
