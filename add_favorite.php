<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$career_id = isset($_POST['career_id']) ? (int) $_POST['career_id'] : 0;

// Check that the career exists
$check = $conn->prepare(
    "SELECT career_id FROM career_paths WHERE career_id = ?"
);

$check->bind_param("i", $career_id);
$check->execute();

$result = $check->get_result();

if ($result->num_rows === 0) {
    $check->close();
    $conn->close();
    header("Location: index.php");
    exit;
}

$check->close();

// Add career to favorites
$stmt = $conn->prepare(
    "INSERT IGNORE INTO favorites (user_id, career_id)
     VALUES (?, ?)"
);

$stmt->bind_param("ii", $user_id, $career_id);
$stmt->execute();

$stmt->close();
$conn->close();

header("Location: favorites.php");
exit;
?>