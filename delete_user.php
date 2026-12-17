<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_users.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");

$user_id = filter_input(INPUT_POST, 'user_id', FILTER_VALIDATE_INT);

if (!$user_id) {
    header("Location: manage_users.php");
    exit;
}

$stmt = $conn->prepare(
    "DELETE FROM users WHERE user_id = ? AND role = 'user'"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: manage_users.php");
exit;
?>