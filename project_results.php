<?php
require_once 'config.php';

$language = isset($_GET['language']) ? mysqli_real_escape_string($conn, $_GET['language']) : '';
$level = isset($_GET['level']) ? mysqli_real_escape_string($conn, $_GET['level']) : '';
$type = isset($_GET['type']) ? mysqli_real_escape_string($conn, $_GET['type']) : '';

// Build query with filters
$query = "SELECT * FROM project_ideas WHERE 1=1";

if (!empty($language)) {
    $query .= " AND language = '$language'";
}
if (!empty($level)) {
    $query .= " AND level = '$level'";
}
if (!empty($type)) {
    $query .= " AND type = '$type'";
}

$result = mysqli_query($conn, $query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Project Results - Student Assistant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <h1>Project Ideas</h1>
        
        <?php if (mysqli_num_rows($result) > 0): ?>
            <div class="project-grid">
                <?php while ($row = mysqli_fetch_assoc($result)): ?>
                    <div class="project-card">
                        <div class="project-header">
                            <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                            <span class="badge"><?php echo htmlspecialchars($row['level']); ?></span>
                        </div>
                        <p class="project-desc"><?php echo htmlspecialchars(substr($row['description'], 0, 100)) . '...'; ?></p>
                        <div class="project-meta">
                            <span>💻 <?php echo htmlspecialchars($row['language']); ?></span>
                            <span>📁 <?php echo htmlspecialchars($row['type']); ?></span>
                        </div>
                        <a href="project_detail.php?id=<?php echo $row['id']; ?>" class="btn btn-small">View Details</a>
                    </div>
                <?php endwhile; ?>
            </div>
        <?php else: ?>
            <div class="result-box">
                <p>No projects found matching your criteria. Try different filters.</p>
            </div>
        <?php endif; ?>
        
        <div class="actions">
            <a href="projects.php" class="btn btn-secondary">Change Filters</a>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
