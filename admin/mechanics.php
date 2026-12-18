<?php
session_start();

require_once "../config.php";

if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}

$message = "";
$message_type = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $phone = trim($_POST["phone"] ?? "");
    $specialization = trim($_POST["specialization"] ?? "");
    $address = trim($_POST["address"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        $name === "" ||
        $email === "" ||
        $phone === "" ||
        $password === ""
    ) {

        $message = "Please fill in all required fields.";
        $message_type = "error";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";
        $message_type = "error";

    } elseif (strlen($password) < 6) {

        $message = "Password must contain at least 6 characters.";
        $message_type = "error";

    } else {

        /*
         * Check whether email already exists.
         */
        $check_stmt = $conn->prepare(
            "SELECT id
             FROM mechanics
             WHERE email = ?
             LIMIT 1"
        );

        if (!$check_stmt) {

            $message = "Unable to validate mechanic email.";
            $message_type = "error";

        } else {

            $check_stmt->bind_param("s", $email);
            $check_stmt->execute();

            $check_result = $check_stmt->get_result();

            if ($check_result->num_rows > 0) {

                $message = "A mechanic with this email already exists.";
                $message_type = "error";

            } else {

                $hashed_password = password_hash(
                    $password,
                    PASSWORD_DEFAULT
                );

                /*
                 * New mechanics are initially Available.
                 * Change this value if your database uses another
                 * default status.
                 */
                $status = "Available";

                $stmt = $conn->prepare(
                    "INSERT INTO mechanics
                    (
                        name,
                        email,
                        phone,
                        specialization,
                        address,
                        password,
                        status
                    )
                    VALUES (?, ?, ?, ?, ?, ?, ?)"
                );

                if (!$stmt) {

                    $message = "Failed to prepare mechanic insertion.";
                    $message_type = "error";

                } else {

                    $stmt->bind_param(
                        "sssssss",
                        $name,
                        $email,
                        $phone,
                        $specialization,
                        $address,
                        $hashed_password,
                        $status
                    );

                    if ($stmt->execute()) {

                        $message = "Mechanic added successfully.";
                        $message_type = "success";

                    } else {

                        $message = "Failed to add mechanic.";
                        $message_type = "error";

                    }

                    $stmt->close();
                }
            }

            $check_stmt->close();
        }
    }
}

/*
 * Get mechanics.
 */
$result = $conn->query(
    "SELECT
        id,
        name,
        email,
        phone,
        specialization,
        address,
        status
     FROM mechanics
     ORDER BY id DESC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Manage Mechanics - VehicleAssist</title>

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

        .form-box {
            background: white;
            padding: 25px;
            border-radius: 10px;
            margin-bottom: 30px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        .form-row {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 220px;
        }

        label {
            display: block;
            margin-top: 12px;
            margin-bottom: 5px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 11px;
            margin-top: 4px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #007bff;
            box-shadow: 0 0 0 3px rgba(0, 123, 255, 0.12);
        }

        button {
            margin-top: 22px;
            padding: 12px 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: bold;
        }

        button:hover {
            background-color: #218838;
        }

        .message {
            padding: 12px;
            margin-bottom: 18px;
            border-radius: 6px;
        }

        .success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .error {
            background: #f8d7da;
            color: #842029;
            border: 1px solid #f5c2c7;
        }

        .table-box {
            overflow-x: auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
        }

        table {
            width: 100%;
            min-width: 1000px;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            border-bottom: 1px solid #dee2e6;
            text-align: left;
        }

        th {
            background-color: #343a40;
            color: white;
        }

        tr:hover {
            background: #f8f9fa;
        }

        .status {
            font-weight: bold;
            color: #28a745;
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

        .note {
            margin-top: 8px;
            color: #6c757d;
            font-size: 13px;
        }
    </style>
</head>

<body>

<div class="navbar">
    <h2>VehicleAssist - Manage Mechanics</h2>
</div>

<div class="container">

    <div class="form-box">

        <h2>🔧 Add New Mechanic</h2>

        <?php if ($message !== ""): ?>

            <div class="message <?php echo $message_type; ?>">
                <?php echo htmlspecialchars(
                    $message,
                    ENT_QUOTES,
                    "UTF-8"
                ); ?>
            </div>

        <?php endif; ?>

        <form method="POST" action="">

            <div class="form-row">

                <div class="form-group">

                    <label for="name">Name *</label>

                    <input
                        type="text"
                        id="name"
                        name="name"
                        placeholder="Mechanic name"
                        value="<?php echo htmlspecialchars(
                            $_POST["name"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="email">Email *</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        placeholder="Mechanic email"
                        value="<?php echo htmlspecialchars(
                            $_POST["email"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                        required
                    >

                </div>

            </div>

            <div class="form-row">

                <div class="form-group">

                    <label for="phone">Phone *</label>

                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        placeholder="Phone number"
                        value="<?php echo htmlspecialchars(
                            $_POST["phone"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                        required
                    >

                </div>

                <div class="form-group">

                    <label for="specialization">
                        Specialization
                    </label>

                    <input
                        type="text"
                        id="specialization"
                        name="specialization"
                        placeholder="Engine / Electrical / General"
                        value="<?php echo htmlspecialchars(
                            $_POST["specialization"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                    >

                </div>

            </div>

            <div class="form-row">

                <div class="form-group">

                    <label for="password">Login Password *</label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        placeholder="Minimum 6 characters"
                        minlength="6"
                        required
                    >

                    <div class="note">
                        This password will be used by the mechanic to log in.
                    </div>

                </div>

                <div class="form-group">

                    <label for="address">Address</label>

                    <input
                        type="text"
                        id="address"
                        name="address"
                        placeholder="Mechanic address"
                        value="<?php echo htmlspecialchars(
                            $_POST["address"] ?? "",
                            ENT_QUOTES,
                            "UTF-8"
                        ); ?>"
                    >

                </div>

            </div>

            <button type="submit">
                + Add Mechanic
            </button>

        </form>

    </div>

    <h2>🔧 Registered Mechanics</h2>

    <?php if ($result && $result->num_rows > 0): ?>

        <div class="table-box">

            <table>

                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Specialization</th>
                        <th>Address</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>

                <?php while ($mechanic = $result->fetch_assoc()): ?>

                    <tr>

                        <td>
                            <?php echo (int)$mechanic["id"]; ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $mechanic["name"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $mechanic["email"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $mechanic["phone"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $mechanic["specialization"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td>
                            <?php echo htmlspecialchars(
                                $mechanic["address"] ?? "",
                                ENT_QUOTES,
                                "UTF-8"
                            ); ?>
                        </td>

                        <td class="status">
                            <?php echo htmlspecialchars(
                                $mechanic["status"] ?? "",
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

        <p>No mechanics found.</p>

    <?php endif; ?>

    <a href="dashboard.php" class="back">
        ← Back to Admin Dashboard
    </a>

</div>

</body>

</html>