<?php

session_start();
require_once "../config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $user_id = $_SESSION["user_id"];

    $vehicle_number = strtoupper(trim($_POST["vehicle_number"] ?? ""));
    $vehicle_type = trim($_POST["vehicle_type"] ?? "");
    $brand = trim($_POST["brand"] ?? "");
    $model = trim($_POST["model"] ?? "");

    if (
        empty($vehicle_number) ||
        empty($vehicle_type) ||
        empty($brand) ||
        empty($model)
    ) {
        $message = "Please fill in all fields.";
    } else {

        $sql = "
            INSERT INTO vehicles
            (user_id, vehicle_number, vehicle_type, brand, model)
            VALUES (?, ?, ?, ?, ?)
        ";

        $stmt = $conn->prepare($sql);

        if ($stmt) {

            $stmt->bind_param(
                "issss",
                $user_id,
                $vehicle_number,
                $vehicle_type,
                $brand,
                $model
            );

            if ($stmt->execute()) {
                header("Location: vehicles.php");
                exit;
            } else {
                $message = "Unable to add vehicle. Vehicle number may already exist.";
            }

            $stmt->close();

        } else {
            $message = "Database error occurred.";
        }
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Vehicle - VehicleAssist</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        .container {
            width: 450px;
            max-width: 95%;
            margin: 50px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #1e3a8a;
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            font-weight: bold;
        }

        input,
        select {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button,
        .back {
            display: inline-block;
            padding: 12px 18px;
            margin-top: 20px;
            border: none;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #2563eb;
        }

        .back {
            background: #64748b;
            margin-left: 8px;
        }

        .message {
            background: #fee2e2;
            color: #991b1b;
            padding: 10px;
            border-radius: 6px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Add Vehicle</h2>

    <?php if (!empty($message)): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="POST">

        <label for="vehicle_number">Vehicle Number</label>
        <input
            type="text"
            id="vehicle_number"
            name="vehicle_number"
            required
            value="<?= htmlspecialchars($_POST["vehicle_number"] ?? "") ?>"
        >

        <label for="vehicle_type">Vehicle Type</label>
        <select id="vehicle_type" name="vehicle_type" required>
            <option value="">Select Vehicle Type</option>
            <option value="Car">Car</option>
            <option value="Bike">Bike</option>
            <option value="Scooter">Scooter</option>
            <option value="Truck">Truck</option>
            <option value="Bus">Bus</option>
            <option value="Other">Other</option>
        </select>

        <label for="brand">Brand</label>
        <input
            type="text"
            id="brand"
            name="brand"
            required
            value="<?= htmlspecialchars($_POST["brand"] ?? "") ?>"
        >

        <label for="model">Model</label>
        <input
            type="text"
            id="model"
            name="model"
            required
            value="<?= htmlspecialchars($_POST["model"] ?? "") ?>"
        >

        <button type="submit">Add Vehicle</button>
        <a href="vehicles.php" class="back">Back</a>

    </form>

</div>

</body>
</html>