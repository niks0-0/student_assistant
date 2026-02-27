<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$query = "SELECT * FROM project_ideas WHERE id = $id";
$result = mysqli_query($conn, $query);
$project = mysqli_fetch_assoc($result);

if (!$project) {
    header('Location: projects.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo htmlspecialchars($project['title']); ?> - Student Assistant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="project-detail">
            <h1><?php echo htmlspecialchars($project['title']); ?></h1>
            
            <div class="project-badges">
                <span class="badge"><?php echo htmlspecialchars($project['language']); ?></span>
                <span class="badge"><?php echo htmlspecialchars($project['level']); ?></span>
                <span class="badge"><?php echo htmlspecialchars($project['type']); ?></span>
            </div>
            
            <div class="detail-section">
                <h2>Description</h2>
                <p><?php echo nl2br(htmlspecialchars($project['description'])); ?></p>
            </div>
            
            <div class="detail-section">
                <h2>Key Features</h2>
                <ul>
                    <?php 
                    $features = explode(',', $project['features']);
                    foreach ($features as $feature): 
                    ?>
                        <li><?php echo htmlspecialchars(trim($feature)); ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            
            <?php if (isset($_SESSION['user_logged_in'])): ?>
                <?php
                $user_id = $_SESSION['user_id'];
                $check_saved = mysqli_query($conn, "SELECT id FROM saved_projects WHERE user_id = $user_id AND project_id = $id");
                $is_saved = mysqli_num_rows($check_saved) > 0;
                ?>
                <div class="detail-section">
                    <?php if ($is_saved): ?>
                        <a href="unsave_project.php?id=<?php echo $id; ?>" class="btn btn-secondary">⭐ Saved</a>
                    <?php else: ?>
                        <a href="save_project.php?id=<?php echo $id; ?>" class="btn">⭐ Save Project</a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
            
            <div class="actions">
                <a href="project_results.php" class="btn btn-secondary">Back to Projects</a>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
