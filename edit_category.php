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

$stmt = $conn->prepare(
    "SELECT * FROM categories WHERE category_id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();
$category = $result->fetch_assoc();

$stmt->close();

if (!$category) {
    die("Category not found.");
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    $update = $conn->prepare(
        "UPDATE categories SET name = ?, description = ? WHERE category_id = ?"
    );

    $update->bind_param("ssi", $name, $description, $id);

    if ($update->execute()) {
        header("Location: manage_categories.php?updated=1");
        exit;
    } else {
        $message = "Could not update category.";
    }

    $update->close();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Category - Pathly</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2 class="section-title">Edit Category</h2>

    <form method="POST" class="category-form">

        <label>Category Name</label>
        <input
            type="text"
            name="name"
            value="<?php echo htmlspecialchars($category['name']); ?>"
            required
        >

        <br><br>

        <label>Description</label>
        <textarea name="description" required><?php echo htmlspecialchars($category['description']); ?></textarea>

        <br><br>

        <button type="submit">Save Changes</button>

    </form>
</div>

</body>
</html>