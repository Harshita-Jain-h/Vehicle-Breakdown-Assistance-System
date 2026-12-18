<?php
session_start();

require_once "../config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$user_count = 0;
$mechanic_count = 0;
$request_count = 0;
$pending_count = 0;
$completed_count = 0;

/*
 * Count users.
 */
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM users"
);

if ($result) {
    $user_count = (int)$result->fetch_assoc()["total"];
}

/*
 * Count mechanics.
 */
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM mechanics"
);

if ($result) {
    $mechanic_count = (int)$result->fetch_assoc()["total"];
}

/*
 * Count all requests.
 */
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM breakdown_requests"
);

if ($result) {
    $request_count = (int)$result->fetch_assoc()["total"];
}

/*
 * Count pending requests.
 */
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM breakdown_requests
     WHERE status = 'Pending'"
);

if ($result) {
    $pending_count = (int)$result->fetch_assoc()["total"];
}

/*
 * Count completed requests.
 */
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM breakdown_requests
     WHERE status = 'Completed'"
);

if ($result) {
    $completed_count = (int)$result->fetch_assoc()["total"];
}

$admin_name = $_SESSION["admin_name"] ?? "Admin";
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Admin Dashboard - VehicleAssist</title>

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
            background: #343a40;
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
            text-decoration: none;
            background: #dc3545;
            padding: 9px 16px;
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
            margin: 0;
            color: #6c757d;
        }

        .cards {
            display: grid;
            grid-template-columns: repeat(5, 1fr);
            gap: 18px;
        }

        .card {
            background: white;
            padding: 22px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-left: 5px solid #007bff;
        }

        .card h3 {
            margin-top: 0;
            font-size: 15px;
            color: #6c757d;
        }

        .number {
            font-size: 32px;
            font-weight: bold;
            color: #007bff;
        }

        .mechanic-card {
            border-left-color: #28a745;
        }

        .mechanic-card .number {
            color: #28a745;
        }

        .request-card {
            border-left-color: #17a2b8;
        }

        .request-card .number {
            color: #17a2b8;
        }

        .pending-card {
            border-left-color: #ffc107;
        }

        .pending-card .number {
            color: #d39e00;
        }

        .completed-card {
            border-left-color: #6f42c1;
        }

        .completed-card .number {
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
            margin: 8px 8px 0 0;
            padding: 12px 20px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .menu a:hover {
            background: #0056b3;
        }

        @media (max-width: 1000px) {
            .cards {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        @media (max-width: 700px) {
            .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 500px) {
            .navbar {
                flex-direction: column;
                text-align: center;
                padding: 15px;
            }

            .navbar h2 {
                font-size: 19px;
            }

            .container {
                width: 92%;
                margin: 25px auto;
            }

            .cards {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>

<div class="navbar">

    <h2>VehicleAssist Admin</h2>

    <a class="logout-btn" href="logout.php">
        Logout
    </a>

</div>

<div class="container">

    <div class="welcome">
        <h2>
            Welcome,
            <?php echo htmlspecialchars(
                $admin_name,
                ENT_QUOTES,
                "UTF-8"
            ); ?>
        </h2>

        <p>
            Monitor users, mechanics, and roadside assistance requests.
        </p>
    </div>

    <div class="cards">

        <div class="card">
            <h3>👥 Total Users</h3>

            <div class="number">
                <?php echo $user_count; ?>
            </div>
        </div>

        <div class="card mechanic-card">
            <h3>🔧 Mechanics</h3>

            <div class="number">
                <?php echo $mechanic_count; ?>
            </div>
        </div>

        <div class="card request-card">
            <h3>🚨 Requests</h3>

            <div class="number">
                <?php echo $request_count; ?>
            </div>
        </div>

        <div class="card pending-card">
            <h3>⏳ Pending</h3>

            <div class="number">
                <?php echo $pending_count; ?>
            </div>
        </div>

        <div class="card completed-card">
            <h3>✅ Completed</h3>

            <div class="number">
                <?php echo $completed_count; ?>
            </div>
        </div>

    </div>

    <div class="menu">

        <h3>Admin Management</h3>

        <p>
            Use the options below to manage the VehicleAssist system.
        </p>

        <a href="users.php">
            👥 Manage Users
        </a>

        <a href="mechanics.php">
            🔧 Manage Mechanics
        </a>

        <a href="requests.php">
            🚨 View Requests
        </a>

    </div>

</div>

</body>

</html>