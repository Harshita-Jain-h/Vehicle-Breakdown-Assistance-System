<?php
session_start();

require_once "../config.php";

// Check whether the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check whether request ID is provided
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request ID.");
}

$request_id = (int) $_GET['id'];

// Fetch the request belonging to the logged-in user
$sql = "SELECT 
            br.id,
            br.problem_type,
            br.description,
            br.location,
            br.status,
            br.service_charge,
            br.payment_status,
            v.vehicle_number,
            v.model AS vehicle_model
        FROM breakdown_requests br
        INNER JOIN vehicles v ON br.vehicle_id = v.id
        WHERE br.id = ? AND br.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $request_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$request = $result->fetch_assoc();

$stmt->close();

// Check whether request exists
if (!$request) {
    die("Request not found or you do not have permission to access it.");
}

// Check whether service charge has been added
if ((float) $request['service_charge'] <= 0) {
    die("Payment is not available because no service charge has been added yet.");
}

// Check whether payment is already completed
if ($request['payment_status'] === 'Paid') {
    die("This request has already been paid.");
}

$success = "";
$error = "";

// Process payment form
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $payment_method = $_POST['payment_method'] ?? "";

    $allowed_methods = [
        "UPI Demo",
        "Card Demo",
        "Cash"
    ];

    if (!in_array($payment_method, $allowed_methods, true)) {
        $error = "Please select a valid payment method.";
    } else {

        // Demo payment: update payment status
        $update_sql = "UPDATE breakdown_requests
                       SET payment_status = 'Paid'
                       WHERE id = ? AND user_id = ?";

        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("ii", $request_id, $user_id);

        if ($update_stmt->execute()) {
            $update_stmt->close();

            header("Location: my_requests.php?payment=success");
            exit();
        } else {
            $error = "Payment failed. Please try again.";
        }

        $update_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Make Payment - VehicleAssist</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
        }

        .payment-container {
            width: 100%;
            max-width: 600px;
            margin: 30px auto;
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #212529;
            margin-bottom: 25px;
        }

        .details {
            background: #f8f9fa;
            padding: 18px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .details p {
            margin: 10px 0;
            color: #333;
        }

        .label {
            font-weight: bold;
        }

        .amount {
            color: #198754;
            font-size: 22px;
            font-weight: bold;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 15px;
            margin-bottom: 20px;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #198754;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #146c43;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #0d6efd;
            text-decoration: none;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }

        .demo-note {
            margin-top: 20px;
            padding: 12px;
            background: #fff3cd;
            color: #664d03;
            border: 1px solid #ffecb5;
            border-radius: 5px;
            font-size: 14px;
        }
    </style>
</head>

<body>

<div class="payment-container">

    <h2>Make Payment</h2>

    <?php if (!empty($error)): ?>
        <div class="error">
            <?php echo htmlspecialchars($error); ?>
        </div>
    <?php endif; ?>

    <div class="details">
        <p>
            <span class="label">Vehicle:</span>
            <?php
                echo htmlspecialchars(
                    $request['vehicle_number'] . " - " . $request['vehicle_model']
                );
            ?>
        </p>

        <p>
            <span class="label">Problem:</span>
            <?php echo htmlspecialchars($request['problem_type']); ?>
        </p>

        <p>
            <span class="label">Location:</span>
            <?php echo htmlspecialchars($request['location']); ?>
        </p>

        <p>
            <span class="label">Request Status:</span>
            <?php echo htmlspecialchars($request['status']); ?>
        </p>

        <p>
            <span class="label">Service Charge:</span>
            <span class="amount">
                ₹<?php echo number_format((float) $request['service_charge'], 2); ?>
            </span>
        </p>
    </div>

    <form method="POST">

        <label for="payment_method">
            Select Payment Method
        </label>

        <select name="payment_method" id="payment_method" required>
            <option value="">-- Select Method --</option>
            <option value="UPI Demo">UPI Demo</option>
            <option value="Card Demo">Card Demo</option>
            <option value="Cash">Cash</option>
        </select>

        <button type="submit">
            Confirm Payment
        </button>

    </form>

    <div class="demo-note">
        This is a demo payment system for the project.
        No real money will be transferred.
    </div>

    <a href="my_requests.php" class="back-link">
        ← Back to My Requests
    </a>

</div>

</body>
</html>