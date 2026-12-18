
<?php
session_start();

require_once 'db.php';

// Get all roadmaps with their career path information
$sql = "SELECT
            roadmaps.roadmap_id,
            roadmaps.title,
            roadmaps.description,
            career_paths.title AS career_title
        FROM roadmaps
        INNER JOIN career_paths
        ON roadmaps.career_id = career_paths.career_id
        ORDER BY roadmaps.created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Learning Roadmaps - Pathly</title>

    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="roadmaps.css">
</head>

<body>

<header>
    <div class="logo">Pathly.</div>

    <nav>
        <a href="index.php">Home</a>
        <a href="index.php#careers">Careers</a>
        <a href="roadmaps.php">Learning Roadmaps</a>
        <a href="index.php#about">About</a>

        <?php if (isset($_SESSION['user_id'])): ?>

            <span>
                Welcome, <?= htmlspecialchars($_SESSION['full_name']) ?>
            </span>

            <a href="profile.php">My Profile</a>
            <a href="favorites.php">My Favorites</a>
            <a href="progress.php">My Progress</a>
            <a href="logout.php">Logout</a>

        <?php else: ?>

            <a href="login.php">Login</a>
            <a href="register.php">Sign Up</a>

        <?php endif; ?>
    </nav>
</header>

<main class="container">

    <h1>Learning Roadmaps</h1>

    <p>
        Choose a learning roadmap to start developing your skills.
    </p>

    <div class="roadmaps-container">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($roadmap = $result->fetch_assoc()): ?>

                <div class="roadmap-card">

                    <h2>
                        <?= htmlspecialchars($roadmap['title']) ?>
                    </h2>

                    <p>
                        <?= htmlspecialchars($roadmap['description'] ?? '') ?>
                    </p>

                    <p>
                        <strong>Career:</strong>
                        <?= htmlspecialchars($roadmap['career_title']) ?>
                    </p>

                    <a href="roadmap_details.php?id=<?= (int)$roadmap['roadmap_id'] ?>">
                        View Roadmap
                    </a>

                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No learning roadmaps available yet.</p>

        <?php endif; ?>

    </div>

</main>

</body>
</html>

<?php
$conn->close();
?>
