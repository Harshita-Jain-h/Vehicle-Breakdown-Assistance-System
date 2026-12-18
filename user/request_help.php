<?php

session_start();
require_once "../config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$message = "";

// Fetch user's vehicles
$vehicle_sql = "
    SELECT id, vehicle_number, brand, model
    FROM vehicles
    WHERE user_id = ?
    ORDER BY vehicle_number
";

$vehicle_stmt = $conn->prepare($vehicle_sql);
$vehicle_stmt->bind_param("i", $user_id);
$vehicle_stmt->execute();
$vehicles = $vehicle_stmt->get_result();

// Handle request
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $vehicle_id = filter_input(
        INPUT_POST,
        "vehicle_id",
        FILTER_VALIDATE_INT
    );

    $problem_type = trim($_POST["problem_type"] ?? "");
    $description = trim($_POST["description"] ?? "");
    $location = trim($_POST["location"] ?? "");

    if (
        !$vehicle_id ||
        empty($problem_type) ||
        empty($description) ||
        empty($location)
    ) {
        $message = "Please fill in all fields.";
    } else {

        // Confirm vehicle belongs to current user
        $check_sql = "
            SELECT id
            FROM vehicles
            WHERE id = ? AND user_id = ?
        ";

        $check_stmt = $conn->prepare($check_sql);
        $check_stmt->bind_param("ii", $vehicle_id, $user_id);
        $check_stmt->execute();

        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows !== 1) {

            $message = "Invalid vehicle selected.";

        } else {

            $insert_sql = "
                INSERT INTO breakdown_requests
                (
                    user_id,
                    vehicle_id,
                    problem_type,
                    description,
                    location,
                    status
                )
                VALUES (?, ?, ?, ?, ?, 'Pending')
            ";

            $insert_stmt = $conn->prepare($insert_sql);

            $insert_stmt->bind_param(
                "iisss",
                $user_id,
                $vehicle_id,
                $problem_type,
                $description,
                $location
            );

            if ($insert_stmt->execute()) {
                header("Location: my_requests.php");
                exit;
            } else {
                $message = "Unable to submit request.";
            }

            $insert_stmt->close();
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
    <title>Request Help - VehicleAssist</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        .container {
            width: 600px;
            max-width: 95%;
            margin: 40px auto;
            padding: 30px;
            background: white;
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

        select,
        textarea,
        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        textarea {
            resize: vertical;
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

        .no-vehicle {
            background: #fef3c7;
            color: #92400e;
            padding: 15px;
            border-radius: 6px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Request Roadside Assistance</h2>

    <?php if (!empty($message)): ?>
        <div class="message">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <?php if ($vehicles->num_rows === 0): ?>

        <div class="no-vehicle">
            You must add a vehicle before requesting assistance.
        </div>

        <a href="add_vehicle.php" class="back">
            Add Vehicle
        </a>

    <?php else: ?>

        <form method="POST">

            <label for="vehicle_id">Select Vehicle</label>
            <select id="vehicle_id" name="vehicle_id" required>
                <option value="">Select Vehicle</option>

                <?php while ($vehicle = $vehicles->fetch_assoc()): ?>

                    <option value="<?= $vehicle["id"] ?>">
                        <?= htmlspecialchars(
                            $vehicle["vehicle_number"] .
                            " - " .
                            $vehicle["brand"] .
                            " " .
                            $vehicle["model"]
                        ) ?>
                    </option>

                <?php endwhile; ?>

            </select>

            <label for="problem_type">Problem Type</label>
            <select id="problem_type" name="problem_type" required>
                <option value="">Select Problem</option>
                <option value="Flat Tyre">Flat Tyre</option>
                <option value="Battery Problem">Battery Problem</option>
                <option value="Engine Problem">Engine Problem</option>
                <option value="Fuel Problem">Fuel Problem</option>
                <option value="Accident">Accident</option>
                <option value="Towing">Towing</option>
                <option value="Other">Other</option>
            </select>

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                rows="4"
                required
                placeholder="Explain your vehicle problem"
            ></textarea>

            <label for="location">Current Location</label>
            <textarea
                id="location"
                name="location"
                rows="3"
                required
                placeholder="Enter your current location"
            ></textarea>

            <button type="submit">
                Submit Request
            </button>

            <a href="dashboard.php" class="back">
                Cancel
            </a>

        </form>

    <?php endif; ?>

</div>

</body>
</html>

<?php
$vehicle_stmt->close();
?>