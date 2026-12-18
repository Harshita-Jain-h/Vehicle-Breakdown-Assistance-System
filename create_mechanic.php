<?php

require_once "config.php";

$name = "Test Mechanic";
$email = "mechanic@gmail.com";
$phone = "9876543210";
$password = "Mechanic@123";

$hashed_password = password_hash($password, PASSWORD_DEFAULT);

$sql = "INSERT INTO mechanics (name, email, phone, password)
        VALUES (?, ?, ?, ?)";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $name, $email, $phone, $hashed_password);

if ($stmt->execute()) {
    echo "Mechanic account created successfully.<br>";
    echo "Name: " . htmlspecialchars($name) . "<br>";
    echo "Email: " . htmlspecialchars($email) . "<br>";
    echo "Phone: " . htmlspecialchars($phone) . "<br>";
    echo "Password: " . htmlspecialchars($password);
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();

?>