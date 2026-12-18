
<?php
$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");

if (!isset($_GET['id'])) {
    die("Career not found");
}

$id = (int) $_GET['id'];

$stmt = $conn->prepare("
    SELECT career_paths.*, categories.name AS category_name
    FROM career_paths
    JOIN categories
    ON career_paths.category_id = categories.category_id
    WHERE career_paths.career_id = ?
");

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$career = $result->fetch_assoc();

if (!$career) {
    die("Career not found");
}

// Get the learning roadmap related to this career
$roadmap_stmt = $conn->prepare("
    SELECT roadmap_id
    FROM roadmaps
    WHERE career_id = ?
    LIMIT 1
");

$roadmap_stmt->bind_param("i", $id);
$roadmap_stmt->execute();

$roadmap_result = $roadmap_stmt->get_result();
$roadmap = $roadmap_result->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Career Details | Pathly</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Pathly.</div>

    <nav>
        <a href="index.php">Home</a>
    </nav>
</header>

<section class="container">

    <h2 class="section-title">
        <?php echo htmlspecialchars($career['title']); ?>
    </h2>

    <p>
        <?php echo htmlspecialchars($career['description']); ?>
    </p>

    <p>
        Category:
        <?php echo htmlspecialchars($career['category_name']); ?>
    </p>

    <p>
        Difficulty:
        <?php echo htmlspecialchars($career['difficulty']); ?>
    </p>

    <?php if ($roadmap): ?>

        <a href="roadmap_details.php?id=<?php echo (int)$roadmap['roadmap_id']; ?>">
            View Learning Roadmap
        </a>

    <?php else: ?>

        <p>Learning roadmap is not available yet.</p>

    <?php endif; ?>

    <a href="index.php">Back to Careers</a>

</section>

</body>
</html>

<?php
$roadmap_stmt->close();
$stmt->close();
$conn->close();
?>
