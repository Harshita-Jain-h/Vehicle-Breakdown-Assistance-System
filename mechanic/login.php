<?php
session_start();

require_once "../config.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {

        $message = "Please enter both email and password.";

    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {

        $message = "Please enter a valid email address.";

    } else {

        $stmt = $conn->prepare(
            "SELECT id, name, email, password, status
             FROM mechanics
             WHERE email = ?
             LIMIT 1"
        );

        if (!$stmt) {

            $message = "Something went wrong. Please try again.";

        } else {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();

            if ($result->num_rows === 1) {

                $mechanic = $result->fetch_assoc();

                /*
                 * Check password.
                 */
                $valid_password = (
                    !empty($mechanic["password"]) &&
                    password_verify($password, $mechanic["password"])
                );

                if (!$valid_password) {

                    $message = "Invalid email or password.";

                } else {

                    /*
                     * Check mechanic account status.
                     *
                     * Adjust these values according to your database.
                     * If your mechanics table does not use status,
                     * remove this block.
                     */
                    $mechanic_status = strtolower(
                        trim((string)($mechanic["status"] ?? ""))
                    );

                    if (
                        $mechanic_status !== "" &&
                        !in_array(
                            $mechanic_status,
                            ["active", "available"],
                            true
                        )
                    ) {

                        $message = "Your mechanic account is not active.";

                    } else {

                        /*
                         * Prevent session fixation.
                         */
                        session_regenerate_id(true);

                        $_SESSION["mechanic_id"] = (int)$mechanic["id"];
                        $_SESSION["mechanic_name"] = $mechanic["name"];
                        $_SESSION["mechanic_email"] = $mechanic["email"];

                        header("Location: dashboard.php");
                        exit();
                    }
                }

            } else {

                $message = "Invalid email or password.";

            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mechanic Login - VehicleAssist</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #e8f5e9, #f1f3f6);
        }

        .container {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.12);
        }

        h2 {
            margin-top: 0;
            margin-bottom: 25px;
            text-align: center;
            color: #343a40;
        }

        .subtitle {
            margin-bottom: 20px;
            color: #6c757d;
            text-align: center;
            font-size: 14px;
        }

        label {
            display: block;
            margin-top: 15px;
            margin-bottom: 6px;
            font-weight: bold;
            color: #343a40;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ced4da;
            border-radius: 6px;
            font-size: 15px;
        }

        input:focus {
            outline: none;
            border-color: #28a745;
            box-shadow: 0 0 0 3px rgba(40, 167, 69, 0.15);
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 25px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
        }

        button:hover {
            background: #218838;
        }

        .message {
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 6px;
            color: #842029;
            background: #f8d7da;
            border: 1px solid #f5c2c7;
            text-align: center;
            font-size: 14px;
        }

        .back-link {
            display: block;
            margin-top: 20px;
            text-align: center;
            color: #007bff;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .container {
                padding: 22px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <h2>🔧 Mechanic Login</h2>

    <div class="subtitle">
        Login to manage your assigned service requests
    </div>

    <?php if ($message !== ""): ?>
        <div class="message">
            <?php echo htmlspecialchars($message, ENT_QUOTES, "UTF-8"); ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="">

        <label for="email">Email</label>

        <input
            type="email"
            id="email"
            name="email"
            placeholder="Enter your email"
            value="<?php echo htmlspecialchars(
                $_POST["email"] ?? "",
                ENT_QUOTES,
                "UTF-8"
            ); ?>"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <button type="submit">
            🔧 Login
        </button>

    </form>

    <a class="back-link" href="../index.php">
        ← Back to Home
    </a>

</div>

</body>

</html>