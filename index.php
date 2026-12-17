<?php
session_start();

$conn = new mysqli("localhost", "root", "", "pathly_db");

if ($conn->connect_error) {
    die("Database connection failed");
}

$conn->set_charset("utf8mb4");

$sql = "SELECT career_paths.*, categories.name AS category_name
        FROM career_paths
        JOIN categories
        ON career_paths.category_id = categories.category_id";

$result = $conn->query($sql);

$categories_sql = "SELECT * FROM categories";
$categories_result = $conn->query($categories_sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pathly | Explore Careers</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<header>
    <div class="logo">Pathly.</div>

   <nav>
    <a href="index.php">Home</a>
    <a href="#careers">Careers</a>
    <a href="#about">About</a>

    <?php if (isset($_SESSION['user_id'])): ?>

    <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>

    <?php if ($_SESSION['role'] === 'admin'): ?>
        <a href="add_career.php">Add Career</a>
        <a href="manage_categories.php">Manage Categories</a>
        <a href="manage_users.php">Manage Users</a>
    <?php endif; ?>

    <a href="profile.php">My Profile</a>
    <a href="favorites.php">My Favorites</a>
    <a href="logout.php">Logout</a>

<?php else: ?>
        <a href="login.php">Login</a>
        <a href="register.php">Sign Up</a>

    <?php endif; ?>
</nav>
</header>

<section class="hero">
    <h1>Discover Your Future Career Path</h1>

    <p>
        Explore different career opportunities, discover your interests,
        and take your first step toward your professional future.
    </p>
</section>

<section class="container" id="careers">

    <h2 class="section-title">Explore Career Paths</h2>
    <div class="search-box">
    <input type="text" id="searchInput"
           placeholder="Search for a career path...">
</div>

<div class="filter-box">
    <select id="categoryFilter">
    <option value="">All Categories</option>

    <?php while ($category = $categories_result->fetch_assoc()): ?>
        <option value="<?php echo htmlspecialchars($category['name']); ?>">
            <?php echo htmlspecialchars($category['name']); ?>
        </option>
    <?php endwhile; ?>

</select>
</div>
    <div class="career-grid">

        <?php if ($result && $result->num_rows > 0): ?>

            <?php while ($career = $result->fetch_assoc()): ?>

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
                <a href="career_details.php?id=<?php echo $career['career_id']; ?>" class="details-btn">
                 View Details
                 <form action="add_favorite.php" method="POST">
                 <input type="hidden" name="career_id"
                  value="<?php echo $career['career_id']; ?>">
                 <button type="submit">Add to Favorites</button>
                 </form>
                 <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                 <div class="career-actions">

                  <a href="edit_career.php?id=<?php echo $career['career_id']; ?>">
                  Edit
                  </a>

                 <form action="delete_career.php" method="POST"
                     onsubmit="return confirm('Are you sure you want to delete this career?');">
                    <input type="hidden" name="id"
                     value="<?php echo $career['career_id']; ?>">
                     <button type="submit">Delete</button>
                     </form>

                 </div>
                 <?php endif; ?>
                </a>
                </div>

            <?php endwhile; ?>

        <?php else: ?>

            <p>No career paths available yet.</p>

        <?php endif; ?>

    </div>

</section>
<script>
const searchInput = document.getElementById("searchInput");
const categoryFilter = document.getElementById("categoryFilter");
const careerCards = document.querySelectorAll(".career-card");

function filterCareers() {
    const searchValue = searchInput.value.toLowerCase();
    const selectedCategory = categoryFilter.value.toLowerCase();

    careerCards.forEach(function(card) {
        const cardText = card.innerText.toLowerCase();

        const matchesSearch = cardText.includes(searchValue);
        const matchesCategory =
            selectedCategory === "" ||
            cardText.includes(selectedCategory);

        card.style.display =
            matchesSearch && matchesCategory ? "block" : "none";
    });
}

searchInput.addEventListener("input", filterCareers);
categoryFilter.addEventListener("change", filterCareers);
</script>
</body>
</html>

<?php
$conn->close();
?>