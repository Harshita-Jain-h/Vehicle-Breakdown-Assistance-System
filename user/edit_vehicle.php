<?php

session_start();

include "../config.php";

// Check whether user is logged in
if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Check vehicle ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: vehicles.php");
    exit();
}

$vehicle_id = $_GET["id"];

$message = "";

// Get vehicle belonging to the logged-in user
$stmt = $conn->prepare(
    "SELECT * FROM vehicles WHERE id = ? AND user_id = ?"
);

$stmt->bind_param("ii", $vehicle_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows != 1) {
    header("Location: vehicles.php");
    exit();
}

$vehicle = $result->fetch_assoc();

$stmt->close();


// Update vehicle
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $vehicle_number = trim($_POST["vehicle_number"]);
    $vehicle_type = trim($_POST["vehicle_type"]);
    $brand = trim($_POST["brand"]);
    $model = trim($_POST["model"]);

    $stmt = $conn->prepare(
        "UPDATE vehicles
         SET vehicle_number = ?,
             vehicle_type = ?,
             brand = ?,
             model = ?
         WHERE id = ? AND user_id = ?"
    );

    $stmt->bind_param(
        "ssssii",
        $vehicle_number,
        $vehicle_type,
        $brand,
        $model,
        $vehicle_id,
        $user_id
    );

    if ($stmt->execute()) {

        header("Location: vehicles.php");
        exit();

    } else {

        $message = "Failed to update vehicle.";

    }

    $stmt->close();
}

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Edit Vehicle - VehicleAssist</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }

        .container {
            width: 400px;
            margin: 50px auto;
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 0 10px #ccc;
        }

        h2 {
            text-align: center;
        }

        label {
            display: block;
            margin-top: 15px;
        }

        input,
        select {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        button:hover {
            background-color: #0056b3;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 15px;
        }

        .error {
            color: red;
            text-align: center;
        }

    </style>

</head>

<body>

<div class="container">

    <h2>✏️ Edit Vehicle</h2>

    <?php if ($message != "") { ?>

        <p class="error">
            <?php echo htmlspecialchars($message); ?>
        </p>

    <?php } ?>

    <form method="POST">

        <label>Vehicle Number</label>

        <input
            type="text"
            name="vehicle_number"
            value="<?php echo htmlspecialchars($vehicle["vehicle_number"]); ?>"
            required
        >

        <label>Vehicle Type</label>

        <select name="vehicle_type" required>

            <option value="Car"
                <?php if ($vehicle["vehicle_type"] == "Car") echo "selected"; ?>>
                Car
            </option>

            <option value="Bike"
                <?php if ($vehicle["vehicle_type"] == "Bike") echo "selected"; ?>>
                Bike
            </option>

            <option value="Scooter"
                <?php if ($vehicle["vehicle_type"] == "Scooter") echo "selected"; ?>>
                Scooter
            </option>

            <option value="Truck"
                <?php if ($vehicle["vehicle_type"] == "Truck") echo "selected"; ?>>
                Truck
            </option>

            <option value="Bus"
                <?php if ($vehicle["vehicle_type"] == "Bus") echo "selected"; ?>>
                Bus
            </option>

            <option value="Other"
                <?php if ($vehicle["vehicle_type"] == "Other") echo "selected"; ?>>
                Other
            </option>

        </select>

        <label>Brand</label>

        <input
            type="text"
            name="brand"
            value="<?php echo htmlspecialchars($vehicle["brand"]); ?>"
            required
        >

        <label>Model</label>

        <input
            type="text"
            name="model"
            value="<?php echo htmlspecialchars($vehicle["model"]); ?>"
            required
        >

        <button type="submit">
            Update Vehicle
        </button>

    </form>

    <div class="back">

        <a href="vehicles.php">
            ← Back to My Vehicles
        </a>

    </div>

</div>

</body>

</html>
