<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: favorites.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$user_id = $_SESSION['user_id'];
$career_id = isset($_POST['career_id']) ? (int) $_POST['career_id'] : 0;

$stmt = $conn->prepare(
    "DELETE FROM favorites
     WHERE user_id = ? AND career_id = ?"
);

$stmt->bind_param("ii", $user_id, $career_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: favorites.php");
exit;
?>