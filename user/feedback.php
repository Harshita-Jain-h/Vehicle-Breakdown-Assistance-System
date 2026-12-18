<?php
session_start();

require_once "../config.php";

// Check whether user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: ../login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Check request ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    die("Invalid request ID.");
}

$request_id = (int) $_GET['id'];

$error = "";
$success = "";

// Check whether this completed request belongs to the logged-in user
$sql = "SELECT 
            br.id,
            br.status,
            br.problem_type,
            v.vehicle_number,
            v.model AS vehicle_model
        FROM breakdown_requests br
        INNER JOIN vehicles v ON br.vehicle_id = v.id
        WHERE br.id = ? 
        AND br.user_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $request_id, $user_id);
$stmt->execute();

$result = $stmt->get_result();
$request = $result->fetch_assoc();

$stmt->close();

if (!$request) {
    die("Request not found or you do not have permission to access it.");
}

// Only completed requests can receive feedback
if ($request['status'] !== 'Completed') {
    die("Feedback can be submitted only after the request is completed.");
}

// Check whether feedback has already been submitted
$check_sql = "SELECT id FROM feedback WHERE user_id = ? AND request_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $user_id, $request_id);
$check_stmt->execute();

$check_result = $check_stmt->get_result();

if ($check_result->num_rows > 0) {
    die("You have already submitted feedback for this request.");
}

$check_stmt->close();

// Submit feedback
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $rating = isset($_POST['rating']) ? (int) $_POST['rating'] : 0;
    $comments = trim($_POST['comments'] ?? "");

    if ($rating < 1 || $rating > 5) {
        $error = "Please select a rating between 1 and 5.";
    } else {

        $insert_sql = "INSERT INTO feedback
                       (user_id, request_id, rating, comments)
                       VALUES (?, ?, ?, ?)";

        $insert_stmt = $conn->prepare($insert_sql);
        $insert_stmt->bind_param(
            "iiis",
            $user_id,
            $request_id,
            $rating,
            $comments
        );

        if ($insert_stmt->execute()) {
            $insert_stmt->close();

            header("Location: my_requests.php?feedback=success");
            exit();
        } else {
            $error = "Unable to submit feedback. Please try again.";
        }

        $insert_stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Feedback - VehicleAssist</title>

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

        .feedback-container {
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
            margin-bottom: 25px;
            color: #212529;
        }

        .details {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 6px;
            margin-bottom: 25px;
        }

        .details p {
            margin: 8px 0;
        }

        .label {
            font-weight: bold;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        select,
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 15px;
            margin-bottom: 20px;
        }

        textarea {
            resize: vertical;
        }

        button {
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 5px;
            background: #0d6efd;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #0b5ed7;
        }

        .back-link {
            display: block;
            text-align: center;
            margin-top: 18px;
            color: #0d6efd;
            text-decoration: none;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>

<div class="feedback-container">

    <h2>Submit Feedback</h2>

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
            <span class="label">Status:</span>
            <?php echo htmlspecialchars($request['status']); ?>
        </p>
    </div>

    <form method="POST">

        <label for="rating">Rating</label>

        <select name="rating" id="rating" required>
            <option value="">-- Select Rating --</option>
            <option value="5">5 - Excellent</option>
            <option value="4">4 - Very Good</option>
            <option value="3">3 - Good</option>
            <option value="2">2 - Poor</option>
            <option value="1">1 - Very Poor</option>
        </select>

        <label for="comments">Comments</label>

        <textarea
            name="comments"
            id="comments"
            rows="5"
            placeholder="Write your feedback here..."
        ></textarea>

        <button type="submit">
            Submit Feedback
        </button>

    </form>

    <a href="my_requests.php" class="back-link">
        ← Back to My Requests
    </a>

</div>

</body>
</html>