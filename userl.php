<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>VehicleAssist - Home</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            color: #222;
        }

        .container {
            max-width: 900px;
            margin: 80px auto;
            padding: 30px;
            text-align: center;
        }

        h1 {
            color: #1e3a8a;
            font-size: 42px;
            margin-bottom: 15px;
        }

        p {
            color: #555;
            font-size: 18px;
            margin-bottom: 30px;
        }

        .btn {
            display: inline-block;
            padding: 13px 25px;
            margin: 8px;
            text-decoration: none;
            border-radius: 6px;
            color: white;
            background: #2563eb;
            transition: 0.3s;
        }

        .btn:hover {
            background: #1d4ed8;
        }

        .register {
            background: #16a34a;
        }

        .register:hover {
            background: #15803d;
        }

        .dashboard {
            background: #7c3aed;
        }

        .dashboard:hover {
            background: #6d28d9;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>VehicleAssist</h1>

    <p>
        Your reliable vehicle breakdown assistance system
    </p>

    <?php if (isset($_SESSION["user_id"])): ?>

        <a href="user/dashboard.php" class="btn dashboard">
            Go to Dashboard
        </a>

        <a href="logout.php" class="btn">
            Logout
        </a>

    <?php else: ?>

        <a href="login.php" class="btn">
            Login
        </a>

        <a href="register.php" class="btn register">
            Register
        </a>

    <?php endif; ?>

</div>

</body>
</html>