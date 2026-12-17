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

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $name = trim($_POST['name']);
    $description = trim($_POST['description']);

    $stmt = $conn->prepare(
        "INSERT INTO categories (name, description) VALUES (?, ?)"
    );

    $stmt->bind_param("ss", $name, $description);

    if ($stmt->execute()) {
        $message = "Category added successfully!";
    } else {
        $message = "Could not add category.";
    }

    $stmt->close();
}
$categories_sql = "SELECT * FROM categories ORDER BY category_id DESC";
$categories_result = $conn->query($categories_sql);
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories - Pathly</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
    <h2 class="section-title">Manage Categories</h2>
    <h3>Existing Categories</h3>

<table class="category-table">
    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Actions</th>
    </tr>

    <?php while ($category = $categories_result->fetch_assoc()): ?>
        <tr>
            <td><?php echo $category['category_id']; ?></td>

            <td><?php echo htmlspecialchars($category['name']); ?></td>

            <td><?php echo htmlspecialchars($category['description']); ?></td>

            <td>
               <a href="edit_category.php?id=<?php echo $category['category_id']; ?>">
    Edit
</a>

<form action="delete_category.php" method="POST"
      onsubmit="return confirm('Are you sure you want to delete this category?');"
      style="display: inline;">

    <input type="hidden" name="id"
           value="<?php echo $category['category_id']; ?>">

    <button type="submit">Delete</button>
</form>
            </td>
        </tr>
    <?php endwhile; ?>
</table>

   <p class="category-message">
    <?php echo htmlspecialchars($message); ?>
</p>

    <form method="POST" 
       class="category-form">
        <label>Category Name</label>
        <input type="text" name="name" required>

        <br><br>

        <label>Description</label>
        <textarea name="description" required></textarea>

        <br><br>

        <button type="submit">Add Category</button>
    </form>
</div>

</body>
</html>