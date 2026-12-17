<?php
session_start();

$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $conn->prepare(
        "SELECT user_id, full_name, email, password, role
         FROM users
         WHERE email = ? AND is_active = 1"
    );

    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();
    $user = $result->fetch_assoc();

    if ($user && password_verify($password, $user['password'])) {

        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];

        header("Location: index.php");
        exit;

    } else {
        $message = "Invalid email or password.";
    }

    $stmt->close();
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login | Pathly</title>
    <link rel="stylesheet" href="auth.css">
</head>

<body>
<div class="auth-wrapper">

    <div class="auth-info">
        <div class="auth-logo">Pathly.</div>

        <h1>Welcome Back!</h1>

        <p>
            Continue exploring career opportunities
            and take another step toward your future.
        </p>
    </div>

    <div class="auth-form">

        <h2>Login</h2>

        <p class="auth-subtitle">
            Enter your account details to continue.
        </p>

        <p class="auth-message">
            <?php echo htmlspecialchars($message); ?>
        </p>

        <form method="POST">

            <label>Email Address</label>
            <input type="email" name="email"
                   placeholder="Enter your email" required>

            <label>Password</label>
            <input type="password" name="password"
                   placeholder="Enter your password" required>

            <button type="submit">Login</button>

        </form>

        <p class="auth-switch">
            Don't have an account?
            <a href="register.php">Sign Up</a>
        </p>

    </div>

</div>
</body>
</html>