<?php
session_start();

$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");
$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $full_name = trim($_POST["full_name"]);
    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    if (strlen($password) < 8) {
        $message = "Password must be at least 8 characters.";
    } else {

        $check = $conn->prepare(
            "SELECT user_id FROM users WHERE email = ?"
        );

        $check->bind_param("s", $email);
        $check->execute();

        if ($check->get_result()->num_rows > 0) {
            $message = "This email is already registered.";
        } else {

            $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $conn->prepare(
                "INSERT INTO users (full_name, email, password, role)
                 VALUES (?, ?, ?, 'user')"
            );

            $stmt->bind_param(
                "sss",
                $full_name,
                $email,
                $hashedPassword
            );

            if ($stmt->execute()) {

    $_SESSION['user_id'] = $conn->insert_id;
    $_SESSION['full_name'] = $full_name;
    $_SESSION['role'] = 'user';

    header("Location: index.php");
    exit;

} else {
    $message = "Registration failed.";
}

            $stmt->close();
        }

        $check->close();
    }
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sign Up | Pathly</title>
    <link rel="stylesheet" href="auth.css">
</head>

<body>
<div class="auth-wrapper">

    <div class="auth-info">
        <div class="auth-logo">Pathly.</div>

        <h1>Start Your Career Journey</h1>

        <p>
            Discover your interests, explore career paths,
            and build the future you dream of.
        </p>
    </div>

    <div class="auth-form">

        <h2>Create Account</h2>

        <p class="auth-subtitle">
            Join Pathly and explore your future.
        </p>

        <p class="auth-message">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <form method="POST">

            <label>Full Name</label>
            <input type="text" name="full_name"
                   placeholder="Enter your full name" required>

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="At least 8 characters"
                   minlength="8" required>

            <button type="submit">Create Account</button>

        </form>

        <p class="auth-switch">
            Already have an account?
            <a href="login.php">Login</a>
        </p>

    </div>

</div>
</body>
</html>