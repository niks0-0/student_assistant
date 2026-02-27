<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit;
}

require_once '../config.php';

$message = '';

// Handle delete
if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    mysqli_query($conn, "DELETE FROM project_ideas WHERE id = $id");
    $message = 'Project deleted successfully';
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $language = mysqli_real_escape_string($conn, $_POST['language']);
    $level = mysqli_real_escape_string($conn, $_POST['level']);
    $type = mysqli_real_escape_string($conn, $_POST['type']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $features = mysqli_real_escape_string($conn, $_POST['features']);
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $query = "UPDATE project_ideas SET title='$title', language='$language', level='$level', 
                  type='$type', description='$description', features='$features' WHERE id=$id";
        $message = 'Project updated successfully';
    } else {
        $query = "INSERT INTO project_ideas (title, language, level, type, description, features) 
                  VALUES ('$title', '$language', '$level', '$type', '$description', '$features')";
        $message = 'Project added successfully';
    }
    mysqli_query($conn, $query);
}

// Get project for editing
$edit_project = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM project_ideas WHERE id = $id");
    $edit_project = mysqli_fetch_assoc($result);
}

// Get all projects
$projects = mysqli_query($conn, "SELECT * FROM project_ideas ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Projects - Admin</title>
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
        <?php if ($message): ?>
            <div class="success-message"><?php echo $message; ?></div>
        <?php endif; ?>
        
        <div class="admin-card">
            <h2><?php echo $edit_project ? 'Edit Project' : 'Add New Project'; ?></h2>
            <form method="POST">
                <?php if ($edit_project): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_project['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Title</label>
                    <input type="text" name="title" value="<?php echo $edit_project ? htmlspecialchars($edit_project['title']) : ''; ?>" required>
                </div>
                
                <div class="form-group">
                    <label>Language</label>
                    <select name="language" required>
                        <option value="PHP" <?php echo ($edit_project && $edit_project['language']=='PHP')?'selected':''; ?>>PHP</option>
                        <option value="Python" <?php echo ($edit_project && $edit_project['language']=='Python')?'selected':''; ?>>Python</option>
                        <option value="Java" <?php echo ($edit_project && $edit_project['language']=='Java')?'selected':''; ?>>Java</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Level</label>
                    <select name="level" required>
                        <option value="Beginner" <?php echo ($edit_project && $edit_project['level']=='Beginner')?'selected':''; ?>>Beginner</option>
                        <option value="Intermediate" <?php echo ($edit_project && $edit_project['level']=='Intermediate')?'selected':''; ?>>Intermediate</option>
                        <option value="Final Year" <?php echo ($edit_project && $edit_project['level']=='Final Year')?'selected':''; ?>>Final Year</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Type</label>
                    <select name="type" required>
                        <option value="Web" <?php echo ($edit_project && $edit_project['type']=='Web')?'selected':''; ?>>Web</option>
                        <option value="AI" <?php echo ($edit_project && $edit_project['type']=='AI')?'selected':''; ?>>AI</option>
                        <option value="Android" <?php echo ($edit_project && $edit_project['type']=='Android')?'selected':''; ?>>Android</option>
                        <option value="Desktop" <?php echo ($edit_project && $edit_project['type']=='Desktop')?'selected':''; ?>>Desktop</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Description</label>
                    <textarea name="description" rows="4" style="width:100%; padding:0.8rem; border:2px solid #e0e0e0; border-radius:8px;" required><?php echo $edit_project ? htmlspecialchars($edit_project['description']) : ''; ?></textarea>
                </div>
                
                <div class="form-group">
                    <label>Features (comma separated)</label>
                    <textarea name="features" rows="3" style="width:100%; padding:0.8rem; border:2px solid #e0e0e0; border-radius:8px;" required><?php echo $edit_project ? htmlspecialchars($edit_project['features']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn"><?php echo $edit_project ? 'Update' : 'Add'; ?> Project</button>
                <?php if ($edit_project): ?>
                    <a href="manage_projects.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="admin-card">
            <h2>All Projects</h2>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Language</th>
                        <th>Level</th>
                        <th>Type</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($projects)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['language']); ?></td>
                            <td><?php echo htmlspecialchars($row['level']); ?></td>
                            <td><?php echo htmlspecialchars($row['type']); ?></td>
                            <td class="action-buttons">
                                <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-small btn-delete" onclick="return confirm('Delete this project?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
