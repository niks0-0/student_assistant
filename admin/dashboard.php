<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config.php';

$rules_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM decision_rules"))['count'];
$projects_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as count FROM project_ideas"))['count'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Student Assistant</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="nav-container">
            <a href="dashboard.php" class="logo">🎓 Admin Panel</a>
            <ul class="nav-links">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="manage_rules.php">Decision Rules</a></li>
                <li><a href="manage_projects.php">Projects</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </div>
    </nav>
    
    <div class="admin-container">
        <div class="admin-header">
            <h1>Welcome, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></h1>
        </div>
        
        <div class="cards">
            <div class="card">
                <h2>📋 Decision Rules</h2>
                <p style="font-size: 2rem; color: #667eea; margin: 1rem 0;"><?php echo $rules_count; ?></p>
                <a href="manage_rules.php" class="btn">Manage Rules</a>
            </div>
            
            <div class="card">
                <h2>💡 Project Ideas</h2>
                <p style="font-size: 2rem; color: #667eea; margin: 1rem 0;"><?php echo $projects_count; ?></p>
                <a href="manage_projects.php" class="btn">Manage Projects</a>
            </div>
        </div>
    </div>
</body>
</html>
