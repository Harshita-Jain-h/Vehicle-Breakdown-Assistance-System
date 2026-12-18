<?php
session_start();

require_once "../config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$result = $conn->query(
    "SELECT id, name, email, phone, address, created_at
     FROM users
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Users - VehicleAssist</title>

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

        .container {
            width: 95%;
            max-width: 1250px;
            margin: 35px auto;
        }

        .table-box {
            overflow-x: auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            min-width: 850px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
            text-align: left;
        }

        th {
            background: #343a40;
            color: white;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .back {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back:hover {
            background: #0056b3;
        }

        .empty {
            padding: 20px;
            background: white;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>👥 Registered Users</h2>

    <?php if ($result && $result->num_rows > 0): ?>

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Address</th>
                        <th>Registered</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($user = $result->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?php echo (int)$user["id"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $user["name"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $user["email"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $user["phone"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $user["address"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $user["created_at"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                    </tr>

                <?php endwhile; ?>

                </tbody>

            </table>

        </div>

    <?php else: ?>

        <div class="empty">
            No registered users found.
        </div>

    <?php endif; ?>

    <a href="dashboard.php" class="back">
        ← Back to Dashboard
    </a>

</div>

</body>

</html>