
<?php
require_once "db_connect.php";

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "member"
) {
    header("Location: login.php");
    exit();
}

function e($value) {
    return htmlspecialchars((string)$value, ENT_QUOTES, "UTF-8");
}

$userId = (int)$_SESSION["user_id"];

$stmt = $conn->prepare(
    "SELECT id, name, user_email, address, phonenumber
     FROM user_data WHERE id = ?"
);

$stmt->bind_param("i", $userId);
$stmt->execute();

$member = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$member) {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit();
}
?>
