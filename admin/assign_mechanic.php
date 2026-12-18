<?php

session_start();

include "../config.php";

// Check admin login
if (!isset($_SESSION["admin_id"])) {
    header("Location: login.php");
    exit();
}


// Check request ID
if (!isset($_GET["id"]) || !is_numeric($_GET["id"])) {
    header("Location: requests.php");
    exit();
}

$request_id = $_GET["id"];

$message = "";


// Get request details
$stmt = $conn->prepare(
    "SELECT
        breakdown_requests.*,
        users.name AS user_name,
        users.phone AS user_phone,
        vehicles.vehicle_number,
        vehicles.brand,
        vehicles.model
     FROM breakdown_requests

     INNER JOIN users
        ON breakdown_requests.user_id = users.id

     INNER JOIN vehicles
        ON breakdown_requests.vehicle_id = vehicles.id

     WHERE breakdown_requests.id = ?"
);

$stmt->bind_param("i", $request_id);

$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows != 1) {

    header("Location: requests.php");
    exit();

}

$request = $result->fetch_assoc();

$stmt->close();


// Assign mechanic
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $mechanic_id = $_POST["mechanic_id"];


    // Check mechanic exists and is available
    $check = $conn->prepare(
        "SELECT id
         FROM mechanics
         WHERE id = ? AND status = 'Available'"
    );

    $check->bind_param(
        "i",
        $mechanic_id
    );

    $check->execute();

    $mechanic_result = $check->get_result();


    if ($mechanic_result->num_rows != 1) {

        $message = "Selected mechanic is not available.";

    } else {

        // Assign mechanic to request
        $stmt = $conn->prepare(
            "UPDATE breakdown_requests
             SET mechanic_id = ?,
                 status = 'Assigned'
             WHERE id = ?"
        );

        $stmt->bind_param(
            "ii",
            $mechanic_id,
            $request_id
        );


        if ($stmt->execute()) {

            // Change mechanic status
            $update_mechanic = $conn->prepare(
                "UPDATE mechanics
                 SET status = 'Busy'
                 WHERE id = ?"
            );

            $update_mechanic->bind_param(
                "i",
                $mechanic_id
            );

            $update_mechanic->execute();

            $update_mechanic->close();


            header("Location: requests.php");
            exit();

        } else {

            $message = "Failed to assign mechanic.";

        }

        $stmt->close();
    }

    $check->close();
}


// Get available mechanics
$mechanics = $conn->query(
    "SELECT id, name, phone, specialization
     FROM mechanics
     WHERE status = 'Available'
     ORDER BY name ASC"
);

?>

<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Assign Mechanic - VehicleAssist</title>

    <style>

        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
            margin: 0;
        }

        .navbar {
            background-color: #343a40;
            color: white;
            padding: 15px 30px;
        }

        .container {
            width: 90%;
            max-width: 700px;
            margin: 40px auto;
        }

        .box {
            background-color: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ddd;
            margin-bottom: 20px;
        }

        h2 {
            color: #343a40;
        }

        .request-info p {
            margin: 10px 0;
        }

        label {
            display: block;
            margin-top: 15px;
            font-weight: bold;
        }

        select {
            width: 100%;
            padding: 12px;
            margin-top: 5px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 20px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #218838;
        }

        .message {
            background-color: #f8d7da;
            color: #721c24;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 15px;
        }

        .back {
            display: inline-block;
            margin-top: 15px;
            padding: 10px 15px;
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            border-radius: 5px;
        }

    </style>

</head>

<body>

<div class="navbar">

    <h2>VehicleAssist - Assign Mechanic</h2>

</div>


<div class="container">


    <!-- Request Information -->

    <div class="box">

        <h2>
            🚨 Request #<?php echo $request["id"]; ?>
        </h2>


        <div class="request-info">

            <p>

                <strong>Customer:</strong>

                <?php
                echo htmlspecialchars(
                    $request["user_name"]
                );
                ?>

            </p>


            <p>

                <strong>Phone:</strong>

                <?php
                echo htmlspecialchars(
                    $request["user_phone"]
                );
                ?>

            </p>


            <p>

                <strong>Vehicle:</strong>

                <?php
                echo htmlspecialchars(
                    $request["vehicle_number"]
                );
                ?>

                -

                <?php
                echo htmlspecialchars(
                    $request["brand"]
                );
                ?>

                <?php
                echo htmlspecialchars(
                    $request["model"]
                );
                ?>

            </p>


            <p>

                <strong>Problem:</strong>

                <?php
                echo htmlspecialchars(
                    $request["problem_type"]
                );
                ?>

            </p>


            <p>

                <strong>Description:</strong>

                <?php
                echo htmlspecialchars(
                    $request["description"]
                );
                ?>

            </p>


            <p>

                <strong>Location:</strong>

                <?php
                echo htmlspecialchars(
                    $request["location"]
                );
                ?>

            </p>


            <p>

                <strong>Status:</strong>

                <?php
                echo htmlspecialchars(
                    $request["status"]
                );
                ?>

            </p>

        </div>

    </div>


    <!-- Assign Mechanic -->

    <div class="box">

        <h2>🔧 Select Mechanic</h2>


        <?php if ($message != "") { ?>

            <div class="message">

                <?php
                echo htmlspecialchars($message);
                ?>

            </div>

        <?php } ?>


        <?php if ($mechanics->num_rows > 0) { ?>

            <form method="POST">

                <label>
                    Available Mechanic
                </label>


                <select name="mechanic_id" required>

                    <option value="">
                        -- Select Mechanic --
                    </option>


                    <?php while ($mechanic = $mechanics->fetch_assoc()) { ?>

                        <option value="<?php echo $mechanic["id"]; ?>">

                            <?php
                            echo htmlspecialchars(
                                $mechanic["name"]
                            );
                            ?>

                            -

                            <?php
                            echo htmlspecialchars(
                                $mechanic["phone"]
                            );
                            ?>

                            -

                            <?php
                            echo htmlspecialchars(
                                $mechanic["specialization"]
                            );
                            ?>

                        </option>

                    <?php } ?>

                </select>


                <button type="submit">

                    🔧 Assign Mechanic

                </button>

            </form>

        <?php } else { ?>

            <p>
                ❌ No available mechanics found.
            </p>

            <p>
                Please add a mechanic or make an existing
                mechanic available.
            </p>

        <?php } ?>


        <a href="requests.php" class="back">
            ← Back to Requests
        </a>

    </div>

</div>

</body>

</html>
