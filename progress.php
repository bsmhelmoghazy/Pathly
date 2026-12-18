<?php
session_start();

require_once 'db.php';

// Make sure the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];

// Get all roadmaps and calculate user progress
$sql = "SELECT
            roadmaps.roadmap_id,
            roadmaps.title,
            career_paths.title AS career_title,
            COUNT(roadmap_steps.step_id) AS total_steps,
            SUM(
                CASE
                    WHEN user_step_progress.is_completed = 1 THEN 1
                    ELSE 0
                END
            ) AS completed_steps
        FROM roadmaps
        INNER JOIN career_paths
            ON roadmaps.career_id = career_paths.career_id
        LEFT JOIN roadmap_steps
            ON roadmaps.roadmap_id = roadmap_steps.roadmap_id
        LEFT JOIN user_step_progress
            ON roadmap_steps.step_id = user_step_progress.step_id
            AND user_step_progress.user_id = ?
        GROUP BY
            roadmaps.roadmap_id,
            roadmaps.title,
            career_paths.title
        ORDER BY roadmaps.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $user_id);
$stmt->execute();

$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Learning Progress - Pathly</title>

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
        <a href="progress.php">My Progress</a>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="container">

    <h1>My Learning Progress</h1>

    <p>Track your completed learning steps and keep moving forward.</p>

    <div class="roadmaps-container">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($roadmap = $result->fetch_assoc()): ?>

                <?php
                $total = (int) $roadmap['total_steps'];
                $completed = (int) $roadmap['completed_steps'];

                $percentage = $total > 0
                    ? round(($completed / $total) * 100)
                    : 0;
                ?>

                <div class="roadmap-card">

                    <h2>
                        <?= htmlspecialchars($roadmap['title']) ?>
                    </h2>

                    <p>
                        <strong>Career Path:</strong>
                        <?= htmlspecialchars($roadmap['career_title']) ?>
                    </p>

                    <p>
                        <?= $completed ?> of <?= $total ?> steps completed
                    </p>

                    <h2><?= $percentage ?>%</h2>

                    <progress
                        value="<?= $percentage ?>"
                        max="100">
                    </progress>

                    <p>
                        <?php if ($percentage == 100): ?>
                            Congratulations! Roadmap completed.
                        <?php elseif ($percentage > 0): ?>
                            Keep going! You are making progress.
                        <?php else: ?>
                            Start learning to track your progress.
                        <?php endif; ?>
                    </p>

                    <a href="roadmap_details.php?id=<?= (int) $roadmap['roadmap_id'] ?>">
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
$stmt->close();
$conn->close();
?>