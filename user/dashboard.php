<?php

session_start();
require_once "../config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION["user_id"];

// Total requests
$total_sql = "
    SELECT COUNT(*) AS total
    FROM breakdown_requests
    WHERE user_id = ?
";

$total_stmt = $conn->prepare($total_sql);
$total_stmt->bind_param("i", $user_id);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_requests = $total_result->fetch_assoc()["total"];
$total_stmt->close();

// Pending requests
$pending_sql = "
    SELECT COUNT(*) AS total
    FROM breakdown_requests
    WHERE user_id = ? AND status = 'Pending'
";

$pending_stmt = $conn->prepare($pending_sql);
$pending_stmt->bind_param("i", $user_id);
$pending_stmt->execute();
$pending_result = $pending_stmt->get_result();
$pending_requests = $pending_result->fetch_assoc()["total"];
$pending_stmt->close();

// Active requests
$active_sql = "
    SELECT COUNT(*) AS total
    FROM breakdown_requests
    WHERE user_id = ?
    AND status IN ('Assigned', 'On the Way', 'In Progress')
";

$active_stmt = $conn->prepare($active_sql);
$active_stmt->bind_param("i", $user_id);
$active_stmt->execute();
$active_result = $active_stmt->get_result();
$active_requests = $active_result->fetch_assoc()["total"];
$active_stmt->close();

// Completed requests
$completed_sql = "
    SELECT COUNT(*) AS total
    FROM breakdown_requests
    WHERE user_id = ? AND status = 'Completed'
";

$completed_stmt = $conn->prepare($completed_sql);
$completed_stmt->bind_param("i", $user_id);
$completed_stmt->execute();
$completed_result = $completed_stmt->get_result();
$completed_requests = $completed_result->fetch_assoc()["total"];
$completed_stmt->close();

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Dashboard - VehicleAssist</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        .navbar {
            background: #1e3a8a;
            color: white;
            padding: 18px 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 15px;
            flex-wrap: wrap;
        }

        .navbar h2 {
            margin: 0;
        }

        .navbar a {
            color: white;
            text-decoration: none;
            margin-left: 15px;
        }

        .navbar a:hover {
            text-decoration: underline;
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        .welcome {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 25px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .welcome h2 {
            margin-top: 0;
            color: #1e3a8a;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(190px, 1fr));
            gap: 20px;
        }

        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.06);
        }

        .stat-card h3 {
            margin: 0;
            color: #64748b;
        }

        .stat-card p {
            font-size: 32px;
            font-weight: bold;
            margin: 15px 0 0;
            color: #2563eb;
        }

        .actions {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-top: 30px;
        }

        .btn {
            display: inline-block;
            padding: 13px 20px;
            background: #2563eb;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .green {
            background: #16a34a;
        }

        .green:hover {
            background: #15803d;
        }

        .orange {
            background: #ea580c;
        }

        .orange:hover {
            background: #c2410c;
        }
    </style>
</head>
<body>

<div class="navbar">

    <h2>VehicleAssist</h2>

    <div>
        <a href="dashboard.php">Dashboard</a>
        <a href="vehicles.php">My Vehicles</a>
        <a href="my_requests.php">My Requests</a>
        <a href="../logout.php">Logout</a>
    </div>

</div>

<div class="container">

    <div class="welcome">
        <h2>
            Welcome, <?= htmlspecialchars($_SESSION["user_name"]) ?>
        </h2>

        <p>
            Email:
            <?= htmlspecialchars($_SESSION["user_email"]) ?>
        </p>

        <p>
            Manage your vehicles and request roadside assistance from this dashboard.
        </p>
    </div>

    <div class="stats">

        <div class="stat-card">
            <h3>Total Requests</h3>
            <p><?= $total_requests ?></p>
        </div>

        <div class="stat-card">
            <h3>Pending Requests</h3>
            <p><?= $pending_requests ?></p>
        </div>

        <div class="stat-card">
            <h3>Active Requests</h3>
            <p><?= $active_requests ?></p>
        </div>

        <div class="stat-card">
            <h3>Completed Requests</h3>
            <p><?= $completed_requests ?></p>
        </div>

    </div>

    <div class="actions">
        <a href="vehicles.php" class="btn">
            Manage Vehicles
        </a>

        <a href="request_help.php" class="btn green">
            Request Help
        </a>

        <a href="my_requests.php" class="btn orange">
            View My Requests
        </a>
    </div>

</div>

</body>
</html>