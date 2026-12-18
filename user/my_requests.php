<?php
session_start();

require_once "../config.php";

// Check user login
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$payment_success = isset($_GET['payment']) && $_GET['payment'] === 'success';
$feedback_success = isset($_GET['feedback']) && $_GET['feedback'] === 'success';

$user_id = $_SESSION['user_id'];

/*
|--------------------------------------------------------------------------
| Get feedback submitted by the logged-in user
|--------------------------------------------------------------------------
*/

$feedback_sql = "
    SELECT request_id
    FROM feedback
    WHERE user_id = ?
";

$feedback_stmt = $conn->prepare($feedback_sql);

if (!$feedback_stmt) {
    die("Feedback SQL Error: " . $conn->error);
}

$feedback_stmt->bind_param("i", $user_id);
$feedback_stmt->execute();

$feedback_result = $feedback_stmt->get_result();

$submitted_feedback = [];

while ($feedback_row = $feedback_result->fetch_assoc()) {
    $submitted_feedback[] = (int) $feedback_row['request_id'];
}

$feedback_stmt->close();

/*
|--------------------------------------------------------------------------
| Fetch user's breakdown requests
|--------------------------------------------------------------------------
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

        v.vehicle_number,
        v.brand,
        v.model,

        m.name AS mechanic_name,
        m.phone AS mechanic_phone,
        m.email AS mechanic_email

    FROM breakdown_requests br

    INNER JOIN vehicles v
        ON br.vehicle_id = v.id

    LEFT JOIN mechanics m
        ON br.mechanic_id = m.id

    WHERE br.user_id = ?

    ORDER BY br.id DESC
";

$stmt = $conn->prepare($sql);

if (!$stmt) {
    die("SQL Prepare Error: " . $conn->error);
}

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Requests - VehicleAssist</title>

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
            margin-bottom: 20px;
        }

        .request-card {
            background: white;
            border-radius: 10px;
            padding: 22px;
            margin-bottom: 20px;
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
            font-weight: bold;
            font-size: 13px;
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

        .mechanic-box {
            background: #eef6ff;
            border-left: 5px solid #457b9d;
            padding: 15px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .charge-box {
            background: #f1f8e9;
            border-left: 5px solid #6a994e;
            padding: 15px;
            margin-top: 15px;
            border-radius: 5px;
        }

        .cancel-btn {
            display: inline-block;
            margin-top: 15px;
            background: #dc3545;
            color: white;
            text-decoration: none;
            padding: 9px 14px;
            border-radius: 5px;
        }

        .cancel-btn:hover {
            background: #b02a37;
        }

        .pay-btn {
            display: inline-block;
            margin-top: 15px;
            background: #198754;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 5px;
            font-weight: bold;
        }

        .pay-btn:hover {
            background: #146c43;
        }

        .paid-label {
            display: inline-block;
            margin-top: 15px;
            background: #d1e7dd;
            color: #0f5132;
            padding: 10px 16px;
            border-radius: 5px;
            font-weight: bold;
        }

        /*
        |--------------------------------------------------------------------------
        | Feedback Button
        |--------------------------------------------------------------------------
        */

        .feedback-btn {
            display: inline-block;
            margin-top: 15px;
            margin-left: 8px;
            background: #0d6efd;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            border-radius: 5px;
            font-weight: bold;
        }

        .feedback-btn:hover {
            background: #0b5ed7;
        }

        .feedback-submitted {
            display: inline-block;
            margin-top: 15px;
            margin-left: 8px;
            background: #d1e7dd;
            color: #0f5132;
            padding: 10px 16px;
            border-radius: 5px;
            font-weight: bold;
        }

        .empty {
            background: white;
            padding: 25px;
            text-align: center;
            border-radius: 10px;
            color: #666;
        }

        .success-message {
            width: 95%;
            max-width: 1100px;
            margin: 20px auto 0;
            background: #d1e7dd;
            color: #0f5132;
            border: 1px solid #badbcc;
            padding: 12px 15px;
            border-radius: 6px;
            font-weight: bold;
        }
    </style>
</head>

<body>

    <?php if ($payment_success): ?>
        <div class="success-message">
            Payment completed successfully.
        </div>
    <?php endif; ?>

    <?php if ($feedback_success): ?>
        <div class="success-message">
            Thank you! Your feedback has been submitted successfully.
        </div>
    <?php endif; ?>

    <div class="header">
        <h2>My Breakdown Requests</h2>
        <a href="dashboard.php">Back to Dashboard</a>
    </div>

    <div class="container">

        <?php if ($result->num_rows > 0): ?>

            <?php while ($request = $result->fetch_assoc()): ?>

                <?php
                    $status_class = strtolower(
                        str_replace(" ", "-", $request['status'])
                    );

                    $request_id = (int) $request['id'];

                    $has_feedback = in_array(
                        $request_id,
                        $submitted_feedback
                    );
                ?>

                <div class="request-card">

                    <h3>
                        Request #<?php echo htmlspecialchars($request['id']); ?>
                    </h3>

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

                    <?php if (!empty($request['mechanic_name'])): ?>

                        <div class="mechanic-box">
                            <h4>Assigned Mechanic</h4>

                            <p>
                                <span class="label">Name:</span>
                                <?php echo htmlspecialchars($request['mechanic_name']); ?>
                            </p>

                            <p>
                                <span class="label">Phone:</span>
                                <?php echo htmlspecialchars($request['mechanic_phone']); ?>
                            </p>

                            <p>
                                <span class="label">Email:</span>
                                <?php echo htmlspecialchars($request['mechanic_email']); ?>
                            </p>
                        </div>

                    <?php else: ?>

                        <p>
                            <span class="label">Mechanic:</span>
                            Not assigned yet
                        </p>

                    <?php endif; ?>

                    <div class="charge-box">

                        <p>
                            <span class="label">Service Charge:</span>
                            ₹<?php echo htmlspecialchars(
                                $request['service_charge'] ?? '0'
                            ); ?>
                        </p>

                        <p>
                            <span class="label">Payment Status:</span>
                            <?php echo htmlspecialchars(
                                $request['payment_status'] ?? 'Pending'
                            ); ?>
                        </p>

                    </div>

                    <?php if (
                        (float) $request['service_charge'] > 0 &&
                        $request['payment_status'] === 'Pending'
                    ): ?>

                        <a
                            href="payment.php?id=<?php echo $request_id; ?>"
                            class="pay-btn"
                        >
                            Pay Now
                        </a>

                    <?php elseif ($request['payment_status'] === 'Paid'): ?>

                        <span class="paid-label">
                            Payment Completed
                        </span>

                    <?php endif; ?>

                    <?php if (
                        $request['status'] !== 'Completed' &&
                        $request['status'] !== 'Cancelled'
                    ): ?>

                        <a
                            class="cancel-btn"
                            href="cancel_request.php?id=<?php echo $request_id; ?>"
                            onclick="return confirm('Are you sure you want to cancel this request?');"
                        >
                            Cancel Request
                        </a>

                    <?php endif; ?>

                    <!-- Feedback Button for Completed Requests -->
                    <?php if ($request['status'] === 'Completed'): ?>

                        <?php if ($has_feedback): ?>

                            <span class="feedback-submitted">
                                Feedback Already Submitted
                            </span>

                        <?php else: ?>

                            <a
                                href="feedback.php?id=<?php echo $request_id; ?>"
                                class="feedback-btn"
                            >
                                Give Feedback
                            </a>

                        <?php endif; ?>

                    <?php endif; ?>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <div class="empty">
                <p>You have not submitted any breakdown requests yet.</p>
            </div>

        <?php endif; ?>

    </div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>