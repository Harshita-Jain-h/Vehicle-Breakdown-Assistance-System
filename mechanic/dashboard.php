<?php
session_start();

require_once "../config.php";

if (!isset($_SESSION["mechanic_id"])) {
    header("Location: login.php");
    exit();
}

$mechanic_id = (int)$_SESSION["mechanic_id"];

$total_requests = 0;
$active_requests = 0;
$completed_requests = 0;
$pending_requests = 0;

/*
 * Count total assigned requests.
 */
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM breakdown_requests
     WHERE mechanic_id = ?"
);

if ($stmt) {
    $stmt->bind_param("i", $mechanic_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $total_requests = (int)($row["total"] ?? 0);

    $stmt->close();
}

/*
 * Count active requests.
 */
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM breakdown_requests
     WHERE mechanic_id = ?
     AND status IN ('Assigned', 'On the Way', 'In Progress')"
);

if ($stmt) {
    $stmt->bind_param("i", $mechanic_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $active_requests = (int)($row["total"] ?? 0);

    $stmt->close();
}

/*
 * Count completed requests.
 */
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM breakdown_requests
     WHERE mechanic_id = ?
     AND status = 'Completed'"
);

if ($stmt) {
    $stmt->bind_param("i", $mechanic_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $completed_requests = (int)($row["total"] ?? 0);

    $stmt->close();
}

/*
 * Count pending/assigned requests.
 */
$stmt = $conn->prepare(
    "SELECT COUNT(*) AS total
     FROM breakdown_requests
     WHERE mechanic_id = ?
     AND status = 'Assigned'"
);

if ($stmt) {
    $stmt->bind_param("i", $mechanic_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $pending_requests = (int)($row["total"] ?? 0);

    $stmt->close();
}

$mechanic_name = $_SESSION["mechanic_name"] ?? "Mechanic";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mechanic Dashboard - VehicleAssist</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            color: #343a40;
        }

        .navbar {
            background: #28a745;
            color: white;
            padding: 15px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
        }

        .navbar h2 {
            margin: 0;
            font-size: 22px;
        }

        .logout-btn {
            color: white;
            background: #dc3545;
            padding: 9px 16px;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .logout-btn:hover {
            background: #c82333;
        }

        .container {
            width: 90%;
            max-width: 1100px;
            margin: 35px auto;
        }

        .welcome {
            margin-bottom: 25px;
        }

        .welcome h2 {
            margin-bottom: 8px;
        }

        .welcome p {
            color: #6c757d;
            margin: 0;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .card {
            background: white;
            padding: 24px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-left: 5px solid #28a745;
        }

        .card h3 {
            margin-top: 0;
            font-size: 16px;
            color: #6c757d;
        }

        .number {
            font-size: 34px;
            font-weight: bold;
            color: #28a745;
        }

        .active-card {
            border-left-color: #ffc107;
        }

        .active-card .number {
            color: #d39e00;
        }

        .completed-card {
            border-left-color: #007bff;
        }

        .completed-card .number {
            color: #007bff;
        }

        .pending-card {
            border-left-color: #6f42c1;
        }

        .pending-card .number {
            color: #6f42c1;
        }

        .menu {
            margin-top: 30px;
            background: white;
            padding: 28px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .menu h3 {
            margin-top: 0;
        }

        .menu p {
            color: #6c757d;
        }

        .menu a {
            display: inline-block;
            background: #007bff;
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            border-radius: 6px;
            font-weight: bold;
            margin-top: 8px;
        }

        .menu a:hover {
            background: #0056b3;
        }

        @media (max-width: 900px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 600px) {
            .navbar {
                padding: 15px;
                flex-direction: column;
                align-items: stretch;
                text-align: center;
            }

            .navbar h2 {
                font-size: 19px;
            }

            .logout-btn {
                display: block;
            }

            .container {
                width: 92%;
                margin: 25px auto;
            }

            .cards {
                grid-template-columns: 1fr;
            }

            .card {
                padding: 20px;
            }
        }
    </style>
</head>

<body>

<div class="navbar">

    <h2>🔧 VehicleAssist Mechanic</h2>

    <a class="logout-btn" href="logout.php">
        Logout
    </a>

</div>

<div class="container">

    <div class="welcome">
        <h2>
            Welcome,
            <?php echo htmlspecialchars(
                $mechanic_name,
                ENT_QUOTES,
                "UTF-8"
            ); ?>
        </h2>

        <p>
            Manage and update your assigned vehicle assistance requests.
        </p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>📋 Total Requests</h3>

            <div class="number">
                <?php echo $total_requests; ?>
            </div>
        </div>

        <div class="card active-card">
            <h3>🚨 Active Requests</h3>

            <div class="number">
                <?php echo $active_requests; ?>
            </div>
        </div>

        <div class="card completed-card">
            <h3>✅ Completed Requests</h3>

            <div class="number">
                <?php echo $completed_requests; ?>
            </div>
        </div>

        <div class="card pending-card">
            <h3>⏳ Assigned Requests</h3>

            <div class="number">
                <?php echo $pending_requests; ?>
            </div>
        </div>

    </div>

    <div class="menu">

        <h3>Mechanic Services</h3>

        <p>
            View customer details, service locations, request status,
            and update service charges.
        </p>

        <a href="requests.php">
            🔧 View Assigned Requests
        </a>

    </div>

</div>

</body>

</html>