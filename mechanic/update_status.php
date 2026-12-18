<?php

session_start();
require_once "../config.php";

// Check mechanic login
if (!isset($_SESSION["mechanic_id"])) {
    header("Location: login.php");
    exit();
}

$mechanic_id = $_SESSION["mechanic_id"];

// Validate request ID
$request_id = filter_input(
    INPUT_GET,
    "id",
    FILTER_VALIDATE_INT
);

if (!$request_id) {
    header("Location: requests.php");
    exit();
}

$message = "";

// Fetch request belonging to this mechanic
$sql = "
    SELECT id, status
    FROM breakdown_requests
    WHERE id = ?
    AND mechanic_id = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $request_id, $mechanic_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    $stmt->close();
    header("Location: requests.php");
    exit();
}

$request = $result->fetch_assoc();
$stmt->close();

$current_status = $request["status"];

// Process status update
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $new_status = trim($_POST["status"] ?? "");

    $allowed_statuses = [
        "Assigned",
        "On the Way",
        "In Progress",
        "Completed",
        "Cancelled"
    ];

    if (!in_array($new_status, $allowed_statuses, true)) {

        $message = "Invalid status selected.";

    } elseif (
        $current_status === "Completed" ||
        $current_status === "Cancelled"
    ) {

        $message = "This request cannot be updated anymore.";

    } else {

        $update_sql = "
            UPDATE breakdown_requests
            SET status = ?
            WHERE id = ?
            AND mechanic_id = ?
        ";

        $update_stmt = $conn->prepare($update_sql);

        $update_stmt->bind_param(
            "sii",
            $new_status,
            $request_id,
            $mechanic_id
        );

        if ($update_stmt->execute()) {

            // Make mechanic available after completing the request
            if ($new_status === "Completed") {

                $mechanic_sql = "
                    UPDATE mechanics
                    SET status = 'Available'
                    WHERE id = ?
                ";

                $mechanic_stmt = $conn->prepare($mechanic_sql);
                $mechanic_stmt->bind_param("i", $mechanic_id);
                $mechanic_stmt->execute();
                $mechanic_stmt->close();
            }

            $update_stmt->close();

            header("Location: requests.php");
            exit();

        } else {

            $message = "Failed to update status.";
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

    <title>Update Request - VehicleAssist</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background: #f4f7fb;
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 500px;
            margin: 60px auto;
        }

        .box {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 3px 12px rgba(0, 0, 0, 0.08);
        }

        h2 {
            color: #1e3a8a;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 18px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 12px;
            margin-top: 8px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 22px;
            background: #16a34a;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #15803d;
        }

        .message {
            color: #991b1b;
            background: #fee2e2;
            padding: 10px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .completed {
            color: #166534;
            background: #dcfce7;
            padding: 12px;
            border-radius: 6px;
        }

        .back {
            display: block;
            margin-top: 18px;
            text-align: center;
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="container">

    <div class="box">

        <h2>
            🔧 Update Request #<?= (int) $request_id ?>
        </h2>

        <p>
            <strong>Current Status:</strong>
            <?= htmlspecialchars($current_status) ?>
        </p>

        <?php if (!empty($message)): ?>
            <div class="message">
                <?= htmlspecialchars($message) ?>
            </div>
        <?php endif; ?>

        <?php if (
            $current_status !== "Completed" &&
            $current_status !== "Cancelled"
        ): ?>

            <form method="POST">

                <label for="status">
                    Select New Status
                </label>

                <select name="status" id="status" required>

                    <option value="">
                        -- Select Status --
                    </option>

                    <option value="On the Way">
                        🚗 On the Way
                    </option>

                    <option value="In Progress">
                        🔧 In Progress
                    </option>

                    <option value="Completed">
                        ✅ Completed
                    </option>

                </select>

                <button type="submit">
                    Update Status
                </button>

            </form>

        <?php else: ?>

            <div class="completed">
                This request can no longer be updated because it is
                <?= htmlspecialchars($current_status) ?>.
            </div>

        <?php endif; ?>

        <a href="requests.php" class="back">
            ← Back to Requests
        </a>

    </div>

</div>

</body>
</html>