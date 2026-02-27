<?php
@session_start(); // Suppress warnings if session already started
if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once 'config.php';

$user_id = $_SESSION['user_id'];

// Get user's saved recommendations
$recommendations = mysqli_query($conn, "SELECT * FROM user_recommendations WHERE user_id = $user_id ORDER BY created_at DESC LIMIT 5");

// Get user's saved projects
$saved_projects = mysqli_query($conn, "SELECT p.* FROM saved_projects sp 
                                       JOIN project_ideas p ON sp.project_id = p.id 
                                       WHERE sp.user_id = $user_id 
                                       ORDER BY sp.saved_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Dashboard - Student Assistant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="dashboard-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['user_name']); ?>! 👋</h1>
        </div>
        
        <div class="cards">
            <div class="card">
                <h2>🎯 Get Recommendation</h2>
                <p>Find out what technology you should learn based on your goals</p>
                <a href="decision.php" class="btn">Start Quiz</a>
            </div>
            
            <div class="card">
                <h2>💡 Browse Projects</h2>
                <p>Discover project ideas that match your skills</p>
                <a href="projects.php" class="btn">Find Projects</a>
            </div>
        </div>
        
        <div class="dashboard-section">
            <h2>📋 Your Recent Recommendations</h2>
            <?php if (mysqli_num_rows($recommendations) > 0): ?>
                <div class="recommendation-list">
                    <?php while ($rec = mysqli_fetch_assoc($recommendations)): ?>
                        <div class="recommendation-item">
                            <div class="rec-meta">
                                <span>📅 <?php echo date('M d, Y', strtotime($rec['created_at'])); ?></span>
                            </div>
                            <p><?php echo htmlspecialchars($rec['recommendation_text']); ?></p>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="color: #666; text-align: center; padding: 2rem;">No recommendations yet. Take the quiz to get started!</p>
            <?php endif; ?>
        </div>
        
        <div class="dashboard-section">
            <h2>⭐ Your Saved Projects</h2>
            <?php if (mysqli_num_rows($saved_projects) > 0): ?>
                <div class="project-grid">
                    <?php while ($project = mysqli_fetch_assoc($saved_projects)): ?>
                        <div class="project-card">
                            <div class="project-header">
                                <h3><?php echo htmlspecialchars($project['title']); ?></h3>
                                <span class="badge"><?php echo htmlspecialchars($project['level']); ?></span>
                            </div>
                            <p class="project-desc"><?php echo htmlspecialchars(substr($project['description'], 0, 100)) . '...'; ?></p>
                            <div class="project-meta">
                                <span>💻 <?php echo htmlspecialchars($project['language']); ?></span>
                                <span>📁 <?php echo htmlspecialchars($project['type']); ?></span>
                            </div>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="project_detail.php?id=<?php echo $project['id']; ?>" class="btn btn-small">View</a>
                                <a href="unsave_project.php?id=<?php echo $project['id']; ?>" class="btn btn-small btn-secondary">Remove</a>
                            </div>
                        </div>
                    <?php endwhile; ?>
                </div>
            <?php else: ?>
                <p style="color: #666; text-align: center; padding: 2rem;">No saved projects yet. Browse projects and save your favorites!</p>
            <?php endif; ?>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
