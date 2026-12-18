<?php

session_start();
require_once "config.php";

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";

    // Validate required fields
    if (
        empty($name) ||
        empty($email) ||
        empty($phone) ||
        empty($address) ||
        empty($password)
    ) {
        $message = "Please fill in all fields.";
        $message_type = "error";
    }

    // Validate email
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid email address.";
        $message_type = "error";
    }

    // Validate password
    elseif (strlen($password) < 6) {
        $message = "Password must contain at least 6 characters.";
        $message_type = "error";
    }

    else {

        // Check whether email already exists
        $check_sql = "SELECT id FROM users WHERE email = ?";
        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("s", $email);
        $check_stmt->execute();
        $check_stmt->store_result();

        if ($check_stmt->num_rows > 0) {

            $message = "This email is already registered.";
            $message_type = "error";

        } else {

            // Hash password
            $hashed_password = password_hash(
                $password,
                PASSWORD_DEFAULT
            );

            $insert_sql = "
                INSERT INTO users
                (name, email, phone, address, password)
                VALUES (?, ?, ?, ?, ?)
            ";

            $insert_stmt = $conn->prepare($insert_sql);

            if ($insert_stmt) {

                $insert_stmt->bind_param(
                    "sssss",
                    $name,
                    $email,
                    $phone,
                    $address,
                    $hashed_password
                );

                if ($insert_stmt->execute()) {
                    $message = "Registration successful. You can now login.";
                    $message_type = "success";
                } else {
                    $message = "Registration failed. Please try again.";
                    $message_type = "error";
                }

                $insert_stmt->close();

            } else {
                $message = "Database error occurred.";
                $message_type = "error";
            }
        }

        $check_stmt->close();
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register - VehicleAssist</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #eef2ff;
        }

        .form-container {
            width: 420px;
            max-width: 95%;
            margin: 40px auto;
            padding: 30px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #1e3a8a;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-top: 14px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        textarea {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 22px;
            background: #2563eb;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #1d4ed8;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            text-align: center;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .link {
            text-align: center;
            margin-top: 18px;
        }

        a {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="form-container">

    <h2>Create Account</h2>

    <?php if (!empty($message)): ?>
        <div class="message <?= htmlspecialchars($message_type) ?>">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label for="name">Full Name</label>
        <input
            type="text"
            id="name"
            name="name"
            required
            value="<?= htmlspecialchars($_POST["name"] ?? "") ?>"
        >

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            required
            value="<?= htmlspecialchars($_POST["email"] ?? "") ?>"
        >

        <label for="phone">Phone Number</label>
        <input
            type="tel"
            id="phone"
            name="phone"
            required
            value="<?= htmlspecialchars($_POST["phone"] ?? "") ?>"
        >

        <label for="address">Address</label>
        <textarea
            id="address"
            name="address"
            rows="3"
            required
        ><?= htmlspecialchars($_POST["address"] ?? "") ?></textarea>

        <label for="password">Password</label>
        <input
            type="password"
            id="password"
            name="password"
            minlength="6"
            required
        >

        <button type="submit">Register</button>

    </form>

    <div class="link">
        Already have an account?
        <a href="login.php">Login here</a>
    </div>

</div>

</body>
</html>