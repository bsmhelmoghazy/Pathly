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

$stmt = $conn->prepare(
    "SELECT career_paths.*, categories.name AS category_name
     FROM favorites
     JOIN career_paths
        ON favorites.career_id = career_paths.career_id
     JOIN categories
        ON career_paths.category_id = categories.category_id
     WHERE favorites.user_id = ?
     ORDER BY favorites.created_at DESC"
);

$stmt->bind_param("i", $user_id);
$stmt->execute();

$favorites = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Favorites - Pathly</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Pathly</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<div class="container">

    <h2 class="section-title">My Favorites</h2>

    <div class="career-grid">

        <?php if ($favorites->num_rows > 0): ?>

            <?php while ($career = $favorites->fetch_assoc()): ?>

                <div class="career-card">

                    <h3>
                        <?php echo htmlspecialchars($career['title']); ?>
                    </h3>

                    <p>
                        <?php echo htmlspecialchars($career['description']); ?>
                    </p>

                    <span class="difficulty">
                        <?php echo htmlspecialchars($career['difficulty']); ?>
                    </span>

                    <p>
                        Category:
                        <?php echo htmlspecialchars($career['category_name']); ?>
                    </p>

                    <a href="career_details.php?id=<?php echo $career['career_id']; ?>">
                        View Details
                    </a>

                    <form action="remove_favorite.php" method="POST">
                        <input type="hidden" name="career_id"
                               value="<?php echo $career['career_id']; ?>">

                        <button type="submit">Remove from Favorites</button>
                    </form>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>You haven't added any favorites yet.</p>

        <?php endif; ?>

    </div>

</div>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>