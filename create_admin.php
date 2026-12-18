<?php

require_once "config.php";

$name = "Administrator";
$email = "admin@gmail.com";
$password = "Admin@123";

// Create secure password hash
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Insert admin into the admin table
$sql = "INSERT INTO admin (name, email, password)
        VALUES (?, ?, ?)";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("Prepare failed: " . $conn->error);
}

$stmt->bind_param("sss", $name, $email, $hashed_password);

if ($stmt->execute()) {
    echo "Admin account created successfully.<br><br>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Password: " . htmlspecialchars($password);
} else {
    echo "Error creating admin: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>