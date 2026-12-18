<?php

session_start();
require_once "../config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$vehicle_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if (!$vehicle_id) {
    header("Location: vehicles.php");
    exit;
}

// Check whether vehicle belongs to the logged-in user
$check_sql = "
    SELECT id
    FROM vehicles
    WHERE id = ? AND user_id = ?
";

$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $vehicle_id, $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 1) {

    $delete_sql = "
        DELETE FROM vehicles
        WHERE id = ? AND user_id = ?
    ";

    $delete_stmt = $conn->prepare($delete_sql);
    $delete_stmt->bind_param("ii", $vehicle_id, $user_id);

    if (!$delete_stmt->execute()) {
        $delete_stmt->close();
        $check_stmt->close();

        die("Vehicle cannot be deleted because it may be linked to an assistance request.");
    }

    $delete_stmt->close();
}

$check_stmt->close();

header("Location: vehicles.php");
exit;

?>