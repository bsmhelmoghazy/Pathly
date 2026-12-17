<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}
$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

$stmt = $conn->prepare(
    "DELETE FROM career_paths WHERE career_id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute() && $stmt->affected_rows > 0) {
    header("Location: index.php?deleted=1");
    exit;
} else {
    echo "Career not found or could not be deleted.";
}

$stmt->close();
$conn->close();
?>