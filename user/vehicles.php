<?php

session_start();
require_once "../config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

$sql = "
    SELECT id, vehicle_number, vehicle_type, brand, model
    FROM vehicles
    WHERE user_id = ?
    ORDER BY id DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Vehicles - VehicleAssist</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        .container {
            max-width: 1000px;
            margin: 35px auto;
            padding: 0 20px;
        }

        .top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 25px;
        }

        h2 {
            color: #1e3a8a;
        }

        .btn {
            display: inline-block;
            padding: 11px 16px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back {
            background: #64748b;
        }

        .vehicle-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .vehicle-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.07);
        }

        .vehicle-card h3 {
            color: #1e3a8a;
            margin-top: 0;
        }

        .vehicle-card p {
            color: #475569;
            line-height: 1.6;
        }

        .actions a {
            display: inline-block;
            padding: 8px 12px;
            margin-right: 7px;
            border-radius: 5px;
            text-decoration: none;
            color: white;
            font-size: 14px;
        }

        .edit {
            background: #2563eb;
        }

        .delete {
            background: #dc2626;
        }

        .empty {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="top">
        <h2>My Vehicles</h2>

        <div>
            <a href="add_vehicle.php" class="btn">
                Add Vehicle
            </a>

            <a href="dashboard.php" class="btn back">
                Dashboard
            </a>
        </div>
    </div>

    <?php if ($result->num_rows > 0): ?>

        <div class="vehicle-grid">

            <?php while ($vehicle = $result->fetch_assoc()): ?>

                <div class="vehicle-card">

                    <h3>
                        <?= htmlspecialchars($vehicle["vehicle_number"]) ?>
                    </h3>

                    <p>
                        <strong>Type:</strong>
                        <?= htmlspecialchars($vehicle["vehicle_type"]) ?>
                    </p>

                    <p>
                        <strong>Brand:</strong>
                        <?= htmlspecialchars($vehicle["brand"]) ?>
                    </p>

                    <p>
                        <strong>Model:</strong>
                        <?= htmlspecialchars($vehicle["model"]) ?>
                    </p>

                    <div class="actions">

                        <a
                            href="edit_vehicle.php?id=<?= $vehicle["id"] ?>"
                            class="edit"
                        >
                            Edit
                        </a>

                        <a
                            href="delete_vehicle.php?id=<?= $vehicle["id"] ?>"
                            class="delete"
                            onclick="return confirm('Are you sure you want to delete this vehicle?');"
                        >
                            Delete
                        </a>

                    </div>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <div class="empty">
            <p>You have not added any vehicles yet.</p>

            <a href="add_vehicle.php" class="btn">
                Add Your First Vehicle
            </a>
        </div>

    <?php endif; ?>

</div>

</body>
</html>

<?php
$stmt->close();
?>