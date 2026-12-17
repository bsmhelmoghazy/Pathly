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

$conn->set_charset("utf8mb4");

$sql = "SELECT user_id, full_name, email, role, is_active, created_at
        FROM users
        ORDER BY user_id DESC";

$users = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users - Pathly</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Pathly</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="manage_categories.php">Categories</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2 class="section-title">Manage Users</h2>

    <table class="category-table">

        <tr>
            <th>ID</th>
            <th>Full Name</th>
            <th>Email</th>
            <th>Role</th>
            <th>Status</th>
            <th>Created At</th>
            <th>Actions</th>
        </tr>

        <?php while ($user = $users->fetch_assoc()): ?>

            <tr>
                <td><?php echo $user['user_id']; ?></td>

                <td>
                    <?php echo htmlspecialchars($user['full_name']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($user['email']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($user['role']); ?>
                </td>

                <td>
                    <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>

                    <?php if ($user['role'] === 'user'): ?>

                        <form action="toggle_user_status.php" method="POST">

                            <input type="hidden" name="user_id"
                                   value="<?php echo $user['user_id']; ?>">

                            <button type="submit">
                                <?php echo $user['is_active'] ? 'Deactivate' : 'Activate'; ?>
                            </button>

                        </form>

                    <?php endif; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($user['created_at']); ?>
                </td>

                <td>
                    <?php if ($user['role'] === 'user'): ?>

                        <form action="delete_user.php" method="POST"
                              onsubmit="return confirm('Are you sure you want to delete this user?');">

                            <input type="hidden" name="user_id"
                                   value="<?php echo $user['user_id']; ?>">

                            <button type="submit">Delete</button>

                        </form>

                    <?php else: ?>

                        -

                    <?php endif; ?>
                </td>

            </tr>

        <?php endwhile; ?>

    </table>

</div>

</body>
</html>

<?php
$conn->close();
?>