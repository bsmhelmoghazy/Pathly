
<?php
session_start();

require_once 'db.php';

// Only logged-in users can update their progress
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: roadmaps.php");
    exit;
}

$user_id = (int) $_SESSION['user_id'];
$step_id = filter_input(INPUT_POST, 'step_id', FILTER_VALIDATE_INT);
$roadmap_id = filter_input(INPUT_POST, 'roadmap_id', FILTER_VALIDATE_INT);

if (!$step_id || !$roadmap_id) {
    die("Invalid step information.");
}

// Verify that the step belongs to the selected roadmap
$check_sql = "SELECT step_id
              FROM roadmap_steps
              WHERE step_id = ? AND roadmap_id = ?";

$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param("ii", $step_id, $roadmap_id);
$check_stmt->execute();

$check_result = $check_stmt->get_result();

if ($check_result->num_rows === 0) {
    $check_stmt->close();
    die("Step not found.");
}

$check_stmt->close();

// Mark the step as completed for this user
$sql = "INSERT INTO user_step_progress
        (user_id, step_id, is_completed, completed_at)
        VALUES (?, ?, 1, CURRENT_TIMESTAMP)
        ON DUPLICATE KEY UPDATE
        is_completed = 1,
        completed_at = CURRENT_TIMESTAMP";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $user_id, $step_id);

if ($stmt->execute()) {
    $stmt->close();
    $conn->close();

    header("Location: roadmap_details.php?id=" . $roadmap_id);
    exit;
} else {
    echo "Failed to update progress.";
}

$stmt->close();
$conn->close();
?>
