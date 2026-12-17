<?php
session_start();

// Only admin can delete categories
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");

// Accept POST requests only
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: manage_categories.php");
    exit;
}

$id = isset($_POST['id']) ? (int) $_POST['id'] : 0;

// Check if this category is used by any career
$check = $conn->prepare(
    "SELECT COUNT(*) AS total FROM career_paths WHERE category_id = ?"
);

$check->bind_param("i", $id);
$check->execute();

$result = $check->get_result();
$row = $result->fetch_assoc();

$check->close();

if ($row['total'] > 0) {
    header("Location: manage_categories.php?error=category_in_use");
    exit;
}

// Delete category
$stmt = $conn->prepare(
    "DELETE FROM categories WHERE category_id = ?"
);

$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: manage_categories.php?deleted=1");
    exit;
} else {
    echo "Could not delete category.";
}

$stmt->close();
$conn->close();
?>