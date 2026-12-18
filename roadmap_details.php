
<?php
session_start();

require_once 'db.php';

$roadmap_id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if (!$roadmap_id || $roadmap_id <= 0) {
    die("Invalid roadmap ID.");
}

// Get roadmap information
$sql = "SELECT
            roadmaps.roadmap_id,
            roadmaps.title,
            roadmaps.description,
            career_paths.title AS career_title
        FROM roadmaps
        INNER JOIN career_paths
        ON roadmaps.career_id = career_paths.career_id
        WHERE roadmaps.roadmap_id = ?";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $roadmap_id);
$stmt->execute();

$result = $stmt->get_result();
$roadmap = $result->fetch_assoc();
$stmt->close();

if (!$roadmap) {
    die("Roadmap not found.");
}

// Get roadmap steps
$steps_sql = "SELECT *
              FROM roadmap_steps
              WHERE roadmap_id = ?
              ORDER BY step_order ASC";

$steps_stmt = $conn->prepare($steps_sql);
$steps_stmt->bind_param("i", $roadmap_id);
$steps_stmt->execute();

$steps_result = $steps_stmt->get_result();

$is_logged_in = isset($_SESSION['user_id']);
$user_id = $is_logged_in ? (int)$_SESSION['user_id'] : 0;
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= htmlspecialchars($roadmap['title']) ?> - Pathly</title>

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

        <?php if ($is_logged_in): ?>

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

    <a href="roadmaps.php">← Back to Roadmaps</a>

    <h1><?= htmlspecialchars($roadmap['title']) ?></h1>

    <p>
        <?= htmlspecialchars($roadmap['description'] ?? '') ?>
    </p>

    <p>
        <strong>Career Path:</strong>
        <?= htmlspecialchars($roadmap['career_title']) ?>
    </p>

    <h2 class="section-title">Learning Steps</h2>

    <?php if ($steps_result->num_rows > 0): ?>

        <div class="roadmaps-container">

            <?php while ($step = $steps_result->fetch_assoc()): ?>

                <?php
                $completed = false;

                if ($is_logged_in) {
                    $progress_sql = "SELECT is_completed
                                     FROM user_step_progress
                                     WHERE user_id = ? AND step_id = ?";

                    $progress_stmt = $conn->prepare($progress_sql);
                    $progress_stmt->bind_param(
                        "ii",
                        $user_id,
                        $step['step_id']
                    );

                    $progress_stmt->execute();
                    $progress_result = $progress_stmt->get_result();

                    if ($progress_row = $progress_result->fetch_assoc()) {
                        $completed = (bool)$progress_row['is_completed'];
                    }

                    $progress_stmt->close();
                }
                ?>

                <div class="roadmap-card">

                    <h2>
                        Step <?= (int)$step['step_order'] ?>:
                        <?= htmlspecialchars($step['title']) ?>
                    </h2>

                    <p>
                        <?= htmlspecialchars($step['description'] ?? '') ?>
                    </p>

                    <?php if ($is_logged_in): ?>

                        <?php if ($completed): ?>

                            <span class="difficulty">
                                Completed
                            </span>

                        <?php else: ?>

                            <form action="toggle_step.php" method="POST">

                                <input type="hidden"
                                       name="step_id"
                                       value="<?= (int)$step['step_id'] ?>">

                                <input type="hidden"
                                       name="roadmap_id"
                                       value="<?= (int)$roadmap_id ?>">

                                <button type="submit">
                                    Mark as Completed
                                </button>

                            </form>

                        <?php endif; ?>

                    <?php else: ?>

                        <p>
                            <a href="login.php">
                                Login to track your progress
                            </a>
                        </p>

                    <?php endif; ?>

                    <h3>Learning Resources</h3>

                    <?php
                    $resources_sql = "SELECT *
                                      FROM learning_resources
                                      WHERE step_id = ?";

                    $resources_stmt = $conn->prepare($resources_sql);
                    $resources_stmt->bind_param("i", $step['step_id']);
                    $resources_stmt->execute();

                    $resources_result = $resources_stmt->get_result();
                    ?>

                    <?php if ($resources_result->num_rows > 0): ?>

                        <?php while ($resource = $resources_result->fetch_assoc()): ?>

                            <p>
                                <strong>
                                    <?= htmlspecialchars($resource['resource_type']) ?>:
                                </strong>

                                <a href="<?= htmlspecialchars($resource['url']) ?>"
                                   target="_blank"
                                   rel="noopener noreferrer">
                                    <?= htmlspecialchars($resource['title']) ?>
                                </a>
                            </p>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <p>No learning resources available yet.</p>

                    <?php endif; ?>

                    <?php $resources_stmt->close(); ?>

                </div>

            <?php endwhile; ?>

        </div>

    <?php else: ?>

        <p>No learning steps available yet.</p>

    <?php endif; ?>

</main>

</body>
</html>

<?php
$steps_stmt->close();
$conn->close();
?>
