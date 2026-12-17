<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Connect to database
$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");

// Get current user's information
$user_id = $_SESSION['user_id'];

$stmt = $conn->prepare(
    "SELECT user_id, full_name, email, role, created_at
     FROM users
     WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

if (!$user) {
    die("User not found.");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Profile - Pathly</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Pathly</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2 class="section-title">My Profile</h2>

    <div class="category-form">

        <h3>Personal Information</h3>

        <p><strong>Full Name:</strong>
            <?php echo htmlspecialchars($user['full_name']); ?>
        </p>

        <p><strong>Email:</strong>
            <?php echo htmlspecialchars($user['email']); ?>
        </p>

        <p><strong>Account Type:</strong>
            <?php echo htmlspecialchars($user['role']); ?>
        </p>

        <p><strong>Member Since:</strong>
            <?php echo htmlspecialchars($user['created_at']); ?>
        </p>

        <br>

        <a href="edit_profile.php">Edit Profile</a>

    </div>

</div>

</body>
</html>