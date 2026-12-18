<?php
session_start();

require_once "../config.php";

// Check mechanic login
if (!isset($_SESSION['mechanic_id'])) {
    header("Location: login.php");
    exit();
}

$mechanic_id = $_SESSION['mechanic_id'];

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

        u.name AS customer_name,
        u.phone AS customer_phone,
        u.email AS customer_email,

        v.vehicle_number,
        v.brand,
        v.model

    FROM breakdown_requests br

    INNER JOIN users u
        ON br.user_id = u.id

    INNER JOIN vehicles v
        ON br.vehicle_id = v.id

    WHERE br.mechanic_id = ?

    ORDER BY br.id DESC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}

$stmt->bind_param("i", $mechanic_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assigned Requests - VehicleAssist</title>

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

        .header {
            background: #1d3557;
            color: white;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 10px;
        }

        .header h2 {
            margin: 0;
        }

        .header a {
            color: white;
            text-decoration: none;
            background: #457b9d;
            padding: 10px 15px;
            border-radius: 6px;
        }

        .header a:hover {
            background: #2a9d8f;
        }

        .container {
            width: 95%;
            max-width: 1100px;
            margin: 30px auto;
        }

        .container h2 {
            color: #1d3557;
        }

        .request-card {
            background: white;
            padding: 22px;
            margin-bottom: 20px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        .request-card h3 {
            color: #1d3557;
            margin-top: 0;
        }

        .request-card p {
            line-height: 1.6;
            margin: 8px 0;
        }

        .label {
            font-weight: bold;
            color: #333;
        }

        .status {
            display: inline-block;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            font-weight: bold;
        }

        .pending {
            background: #fff3cd;
            color: #856404;
        }

        .assigned {
            background: #cfe2ff;
            color: #084298;
        }

        .in-progress {
            background: #d1ecf1;
            color: #0c5460;
        }

        .completed {
            background: #d4edda;
            color: #155724;
        }

        .cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        .button {
            display: inline-block;
            text-decoration: none;
            color: white;
            padding: 9px 13px;
            border-radius: 5px;
            margin: 8px 5px 0 0;
            font-size: 14px;
        }

        .status-btn {
            background: #457b9d;
        }

        .charge-btn {
            background: #6a994e;
        }

        .map-btn {
            background: #e76f51;
        }

        .button:hover {
            opacity: 0.85;
        }

        .charge-box {
            background: #f1f8e9;
            border-left: 5px solid #6a994e;
            padding: 12px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .empty {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
            color: #666;
        }
    </style>
</head>

<body>

    <div class="header">
        <h2>Assigned Breakdown Requests</h2>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>

    <div class="container">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($request = $result->fetch_assoc()): ?>

                <?php
                    $status_class = strtolower(
                        str_replace(" ", "-", $request['status'])
                    );
                ?>

                <div class="request-card">

                    <h3>
                        Request #<?php echo htmlspecialchars($request['id']); ?>
                    </h3>

                    <p>
                        <span class="label">Customer Name:</span>
                        <?php echo htmlspecialchars($request['customer_name']); ?>
                    </p>

                    <p>
                        <span class="label">Customer Phone:</span>
                        <?php echo htmlspecialchars($request['customer_phone']); ?>
                    </p>

                    <p>
                        <span class="label">Customer Email:</span>
                        <?php echo htmlspecialchars($request['customer_email']); ?>
                    </p>

                    <p>
                        <span class="label">Vehicle:</span>
                        <?php echo htmlspecialchars($request['vehicle_number']); ?>
                        -
                        <?php echo htmlspecialchars($request['brand']); ?>
                        <?php echo htmlspecialchars($request['model']); ?>
                    </p>

                    <p>
                        <span class="label">Problem Type:</span>
                        <?php echo htmlspecialchars($request['problem_type']); ?>
                    </p>

                    <p>
                        <span class="label">Description:</span>
                        <?php echo htmlspecialchars($request['description']); ?>
                    </p>

                    <p>
                        <span class="label">Location:</span>
                        <?php echo htmlspecialchars($request['location']); ?>
                    </p>

                    <p>
                        <span class="label">Request Date:</span>
                        <?php echo htmlspecialchars($request['request_date']); ?>
                    </p>

                    <p>
                        <span class="label">Status:</span>

                        <span class="status <?php echo htmlspecialchars($status_class); ?>">
                            <?php echo htmlspecialchars($request['status']); ?>
                        </span>
                    </p>

                    <div class="charge-box">
                        <p>
                            <span class="label">Service Charge:</span>
                            ₹<?php echo htmlspecialchars($request['service_charge'] ?? '0'); ?>
                        </p>

                        <p>
                            <span class="label">Payment Status:</span>
                            <?php echo htmlspecialchars($request['payment_status'] ?? 'Pending'); ?>
                        </p>
                    </div>

                    <div>
                        <?php if (
                            $request['status'] !== 'Completed' &&
                            $request['status'] !== 'Cancelled'
                        ): ?>

                            <a
                                class="button status-btn"
                                href="update_status.php?id=<?php echo $request['id']; ?>"
                            >
                                Update Status
                            </a>

                            <a
                                class="button charge-btn"
                                href="update_charge.php?id=<?php echo $request['id']; ?>"
                            >
                                Update Charge
                            </a>

                        <?php endif; ?>

                        <?php if (!empty($request['location'])): ?>

                            <a
                                class="button map-btn"
                                target="_blank"
                                href="https://www.google.com/maps/search/?api=1&query=<?php echo urlencode($request['location']); ?>"
                            >
                                View Location
                            </a>

                        <?php endif; ?>
                    </div>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                <p>No requests have been assigned to you yet.</p>
            </div>

        <?php endif; ?>

    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>