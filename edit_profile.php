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

$user_id = $_SESSION['user_id'];
$message = "";

// Get current user data
$stmt = $conn->prepare(
    "SELECT full_name, email FROM users WHERE user_id = ?"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

// Update profile
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $full_name = trim($_POST['full_name']);
    $email = trim($_POST['email']);

    if ($full_name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Please enter a valid name and email.";
    } else {

        // Check if email belongs to another account
        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ? AND user_id != ?"
        );

        $check->bind_param("si", $email, $user_id);
        $check->execute();

        $check_result = $check->get_result();

        if ($check_result->num_rows > 0) {
            $message = "This email is already used.";
        } else {

            $update = $conn->prepare(
                "UPDATE users SET full_name = ?, email = ? WHERE user_id = ?"
            );

            $update->bind_param("ssi", $full_name, $email, $user_id);

            if ($update->execute()) {

                $_SESSION['full_name'] = $full_name;

                header("Location: profile.php?updated=1");
                exit;

            } else {
                $message = "Could not update profile.";
            }

            $update->close();
        }

        $check->close();
    }

    // Keep entered values in the form
    $user['full_name'] = $full_name;
    $user['email'] = $email;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile - Pathly</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Pathly</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="profile.php">My Profile</a>
    </nav>
</header>

<div class="container">

    <h2 class="section-title">Edit Profile</h2>

    <div class="category-form">

        <p><?php echo htmlspecialchars($message); ?></p>

        <form method="POST">

            <label>Full Name</label>

            <input
                type="text"
                name="full_name"
                value="<?php echo htmlspecialchars($user['full_name']); ?>"
                required
            >

            <br><br>

            <label>Email</label>

            <input
                type="email"
                name="email"
                value="<?php echo htmlspecialchars($user['email']); ?>"
                required
            >

            <br><br>

            <button type="submit">Save Changes</button>

        </form>

    </div>

</div>

</body>
</html>