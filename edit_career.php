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

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$message = "";

// Update career
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $id = (int) $_POST['career_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category_id = (int) $_POST['category_id'];
    $difficulty = $_POST['difficulty'];

    $stmt = $conn->prepare(
        "UPDATE career_paths
         SET title = ?, description = ?, category_id = ?, difficulty = ?
         WHERE career_id = ?"
    );

    $stmt->bind_param(
        "ssisi",
        $title,
        $description,
        $category_id,
        $difficulty,
        $id
    );

    if ($stmt->execute()) {
        $message = "Career updated successfully!";
    } else {
        $message = "Update failed.";
    }

    $stmt->close();
}

// Get career data
$stmt = $conn->prepare(
    "SELECT * FROM career_paths WHERE career_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$career = $result->fetch_assoc();

$stmt->close();

if (!$career) {
    die("Career not found");
}

$categories = $conn->query("SELECT * FROM categories ORDER BY name");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Career | Pathly</title>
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

    <h2 class="section-title">Edit Career Path</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST"
     class="category-form">

        <input type="hidden" name="career_id"
               value="<?php echo $career['career_id']; ?>">

        <input type="text" name="title"
               value="<?php echo htmlspecialchars($career['title']); ?>"
               required>

        <br><br>

        <textarea name="description" required><?php
            echo htmlspecialchars($career['description']);
        ?></textarea>

        <br><br>

        <select name="category_id" required>

            <?php while ($category = $categories->fetch_assoc()): ?>

                <option value="<?php echo $category['category_id']; ?>"
                    <?php
                    if ($category['category_id'] == $career['category_id']) {
                        echo "selected";
                    }
                    ?>>
                    <?php echo htmlspecialchars($category['name']); ?>
                </option>

            <?php endwhile; ?>

        </select>

        <br><br>

        <select name="difficulty" required>
            <option value="Beginner"
                <?php if ($career['difficulty'] == 'Beginner') echo 'selected'; ?>>
                Beginner
            </option>

            <option value="Intermediate"
                <?php if ($career['difficulty'] == 'Intermediate') echo 'selected'; ?>>
                Intermediate
            </option>

            <option value="Advanced"
                <?php if ($career['difficulty'] == 'Advanced') echo 'selected'; ?>>
                Advanced
            </option>
        </select>

        <br><br>

        <button type="submit">Save Changes</button>

    </form>

</section>

</body>
</html>

<?php $conn->close(); ?>