<?php

session_start();
require_once "../config.php";

if (!isset($_SESSION["user_id"])) {
    header("Location: ../login.php");
    exit;
}

$user_id = $_SESSION["user_id"];
$request_id = filter_input(INPUT_GET, "id", FILTER_VALIDATE_INT);

if ($request_id) {

    $sql = "
        UPDATE breakdown_requests
        SET status = 'Cancelled'
        WHERE id = ?
        AND user_id = ?
        AND status = 'Pending'
    ";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $request_id, $user_id);
    $stmt->execute();
    $stmt->close();
}

header("Location: my_requests.php");
exit;

?>