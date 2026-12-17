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

    <a href="index.php">Back to Careers</a>

</section>

</body>
</html>

<?php
$stmt->close();
$conn->close();
?>