<?php
session_start();

require_once "../config.php";

// Check mechanic login
if (!isset($_SESSION['mechanic_id'])) {
    header("Location: login.php");
    exit();
}

$mechanic_id = $_SESSION['mechanic_id'];

$request_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$request_id) {
    header("Location: requests.php");
    exit();
}

// Fetch request assigned to this mechanic
$sql = "
    SELECT
        br.id,
        br.problem_type,
        br.service_charge,
        br.payment_status,
        u.name AS customer_name,
        v.vehicle_number
    FROM breakdown_requests br
    INNER JOIN users u
        ON br.user_id = u.id
    INNER JOIN vehicles v
        ON br.vehicle_id = v.id
    WHERE br.id = ?
      AND br.mechanic_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $request_id, $mechanic_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("Request not found or not assigned to you.");
}

$request = $result->fetch_assoc();

$error = "";
$success = "";

// Update charge
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $service_charge = trim($_POST['service_charge']);

    if ($service_charge === "" || !is_numeric($service_charge)) {
        $error = "Please enter a valid service charge.";
    } elseif ((float)$service_charge < 0) {
        $error = "Service charge cannot be negative.";
    } else {

        $service_charge = (float)$service_charge;

        $update_sql = "
            UPDATE breakdown_requests
            SET service_charge = ?
            WHERE id = ?
              AND mechanic_id = ?
        ";

        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param(
            "dii",
            $service_charge,
            $request_id,
            $mechanic_id
        );

        if ($update_stmt->execute()) {
            $success = "Service charge updated successfully.";
            $request['service_charge'] = $service_charge;
        } else {
            $error = "Failed to update service charge.";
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
    <title>Update Service Charge</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f7fb;
        }

        .container {
            width: 90%;
            max-width: 550px;
            margin: 50px auto;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.1);
        }

        h2 {
            color: #1d3557;
            margin-top: 0;
        }

        p {
            line-height: 1.6;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 15px;
        }

        button,
        a {
            display: inline-block;
            margin-top: 20px;
            padding: 11px 16px;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        button {
            background: #2a9d8f;
            color: white;
        }

        a {
            background: #6c757d;
            color: white;
        }

        button:hover,
        a:hover {
            opacity: 0.85;
        }

        .success {
            background: #d4edda;
            color: #155724;
            padding: 12px;
            border-radius: 5px;
        }

        .error {
            background: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="card">

        <h2>Update Service Charge</h2>

        <p>
            <strong>Request ID:</strong>
            <?php echo htmlspecialchars($request['id']); ?>
        </p>

        <p>
            <strong>Customer:</strong>
            <?php echo htmlspecialchars($request['customer_name']); ?>
        </p>

        <p>
            <strong>Vehicle:</strong>
            <?php echo htmlspecialchars($request['vehicle_number']); ?>
        </p>

        <p>
            <strong>Problem:</strong>
            <?php echo htmlspecialchars($request['problem_type']); ?>
        </p>

        <?php if ($success !== ""): ?>
            <div class="success">
                <?php echo htmlspecialchars($success); ?>
            </div>
        <?php endif; ?>

        <?php if ($error !== ""): ?>
            <div class="error">
                <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <form method="POST">

            <label for="service_charge">Service Charge (₹)</label>

            <input
                type="number"
                id="service_charge"
                name="service_charge"
                min="0"
                step="0.01"
                value="<?php echo htmlspecialchars($request['service_charge'] ?? '0'); ?>"
                required
            >

            <button type="submit">
                Save Charge
            </button>

            <a href="requests.php">
                Back to Requests
            </a>

        </form>

    </div>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>