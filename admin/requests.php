<?php
session_start();

require_once "../config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

/*
 * Get all breakdown requests.
 */
$sql = "
    SELECT
        br.id,
        br.problem_type,
        br.description,
        br.location,
        br.status,
        br.request_date,
        br.service_charge,
        br.payment_status,

        u.name AS user_name,
        u.phone AS user_phone,

        v.vehicle_number,
        v.brand,
        v.model,

        m.name AS mechanic_name,
        m.phone AS mechanic_phone

    FROM breakdown_requests br

    INNER JOIN users u
        ON br.user_id = u.id

    INNER JOIN vehicles v
        ON br.vehicle_id = v.id

    LEFT JOIN mechanics m
        ON br.mechanic_id = m.id

    ORDER BY br.id DESC
";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Breakdown Requests - VehicleAssist</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            color: #343a40;
        }

        .navbar {
            background-color: #343a40;
            color: white;
            padding: 15px 30px;
        }

        .navbar h2 {
            margin: 0;
        }

        .container {
            width: 95%;
            max-width: 1200px;
            margin: 30px auto;
        }

        .request {
            background: white;
            padding: 25px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .request h3 {
            margin-top: 0;
            color: #007bff;
        }

        .request p {
            line-height: 1.5;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            background-color: #ffc107;
            font-weight: bold;
        }

        .assign {
            display: inline-block;
            margin-top: 10px;
            padding: 10px 15px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 6px;
            font-weight: bold;
        }

        .assign:hover {
            background-color: #218838;
        }

        .back {
            display: inline-block;
            padding: 10px 15px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .back:hover {
            background-color: #0056b3;
        }

        .assigned {
            padding: 12px;
            background: #e8f5e9;
            border-left: 4px solid #28a745;
            border-radius: 5px;
        }

        .not-assigned {
            padding: 12px;
            background: #fff3cd;
            border-left: 4px solid #ffc107;
            border-radius: 5px;
        }

        .charge {
            color: #155724;
            font-weight: bold;
        }

        .payment {
            color: #6f42c1;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>🚨 Breakdown Requests</h2>
</div>

<div class="container">

    <?php if ($result && $result->num_rows > 0): ?>

        <?php while ($request = $result->fetch_assoc()): ?>

            <div class="request">

                <h3>
                    Request #<?php echo (int)$request["id"]; ?>
                </h3>

                <p>
                    <strong>Customer:</strong>
                    <?php echo htmlspecialchars(
                        $request["user_name"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

                <p>
                    <strong>Phone:</strong>
                    <?php echo htmlspecialchars(
                        $request["user_phone"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

                <p>
                    <strong>Vehicle:</strong>
                    <?php echo htmlspecialchars(
                        $request["vehicle_number"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>

                    -

                    <?php echo htmlspecialchars(
                        $request["brand"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>

                    <?php echo htmlspecialchars(
                        $request["model"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

                <p>
                    <strong>Problem:</strong>
                    <?php echo htmlspecialchars(
                        $request["problem_type"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

                <p>
                    <strong>Description:</strong>
                    <?php echo htmlspecialchars(
                        $request["description"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

                <p>
                    <strong>Location:</strong>
                    <?php echo htmlspecialchars(
                        $request["location"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

                <p>
                    <strong>Date:</strong>
                    <?php echo htmlspecialchars(
                        $request["request_date"] ?? "",
                        ENT_QUOTES,
                        "UTF-8"
                    ); ?>
                </p>

                <p>
                    <strong>Status:</strong>

                    <span class="status">
                        <?php echo htmlspecialchars(
                            $request["status"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </span>
                </p>

                <?php if (!empty($request["mechanic_name"])): ?>

                    <div class="assigned">

                        <strong>Assigned Mechanic:</strong>
                        <?php echo htmlspecialchars(
                            $request["mechanic_name"],
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>

                        <br>

                        <strong>Mechanic Phone:</strong>
                        <?php echo htmlspecialchars(
                            $request["mechanic_phone"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>

                    </div>

                <?php else: ?>

                    <div class="not-assigned">
                        No mechanic has been assigned yet.
                    </div>

                <?php endif; ?>

                <?php if (
                    isset($request["service_charge"]) &&
                    $request["service_charge"] !== null
                ): ?>

                    <p class="charge">
                        Service Charge:
                        ₹<?php echo number_format(
                            (float)$request["service_charge"],
                            2
                        ); ?>
                    </p>

                <?php endif; ?>

                <?php if (
                    isset($request["payment_status"]) &&
                    $request["payment_status"] !== null
                ): ?>

                    <p class="payment">
                        Payment Status:
                        <?php echo htmlspecialchars(
                            $request["payment_status"],
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>
                    </p>

                <?php endif; ?>

                <?php if ($request["status"] === "Pending"): ?>

                    <a
                        href="assign_mechanic.php?id=<?php echo (int)$request["id"]; ?>"
                        class="assign"
                    >
                        🔧 Assign Mechanic
                    </a>

                <?php endif; ?>

            </div>

        <?php endwhile; ?>

    <?php else: ?>

        <div class="empty">
            No breakdown requests found.
        </div>

    <?php endif; ?>

    <br>

    <a href="dashboard.php" class="back">
        ← Back to Admin Dashboard
    </a>

</div>

</body>

</html>