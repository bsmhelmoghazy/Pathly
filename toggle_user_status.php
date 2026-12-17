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

$user_id = isset($_POST['user_id']) ? (int) $_POST['user_id'] : 0;

// Admin cannot change their own account status
if ($user_id === (int) $_SESSION['user_id']) {
    header("Location: manage_users.php");
    exit;
}

// Toggle status for regular users only
$stmt = $conn->prepare(
    "UPDATE users
     SET is_active = IF(is_active = 1, 0, 1)
     WHERE user_id = ? AND role = 'user'"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: manage_users.php");
exit;
?>