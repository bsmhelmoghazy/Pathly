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

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $category_id = (int) $_POST["category_id"];
    $difficulty = $_POST["difficulty"];

    $stmt = $conn->prepare(
        "INSERT INTO career_paths (title, description, category_id, difficulty)
         VALUES (?, ?, ?, ?)"
    );

    $stmt->bind_param("ssis", $title, $description, $category_id, $difficulty);

    if ($stmt->execute()) {
        $message = "Career path added successfully!";
    } else {
        $message = "Something went wrong.";
    }

    $stmt->close();
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Career | Pathly</title>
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

    <h2 class="section-title">Add New Career Path</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST" 
    class="category-form">

        <input type="text" name="title"
               placeholder="Career Title" required>

        <br><br>

        <textarea name="description"
                  placeholder="Career Description"
                  required></textarea>

        <br><br>

        <select name="category_id" required>
            <option value="">Choose Category</option>

            <?php while ($category = $categories->fetch_assoc()): ?>
                <option value="<?php echo $category['category_id']; ?>">
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>
            <?php endwhile; ?>

        </select>

        <br><br>

        <select name="difficulty" required>
            <option value="">Choose Difficulty</option>
            <option value="Beginner">Beginner</option>
            <option value="Intermediate">Intermediate</option>
            <option value="Advanced">Advanced</option>
        </select>

        <br><br>

        <button type="submit">Add Career</button>

    </form>

</section>

</body>
</html>

<?php $conn->close(); ?>