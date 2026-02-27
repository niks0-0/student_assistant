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
    mysqli_query($conn, "DELETE FROM decision_rules WHERE id = $id");
    $message = 'Rule deleted successfully';
}

// Handle add/edit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $interest = mysqli_real_escape_string($conn, $_POST['interest']);
    $difficulty = mysqli_real_escape_string($conn, $_POST['difficulty']);
    $goal = mysqli_real_escape_string($conn, $_POST['goal']);
    $time_available = mysqli_real_escape_string($conn, $_POST['time_available']);
    $result_text = mysqli_real_escape_string($conn, $_POST['result_text']);
    
    if (isset($_POST['id']) && !empty($_POST['id'])) {
        $id = intval($_POST['id']);
        $query = "UPDATE decision_rules SET interest='$interest', difficulty='$difficulty', 
                  goal='$goal', time_available='$time_available', result_text='$result_text' 
                  WHERE id=$id";
        $message = 'Rule updated successfully';
    } else {
        $query = "INSERT INTO decision_rules (interest, difficulty, goal, time_available, result_text) 
                  VALUES ('$interest', '$difficulty', '$goal', '$time_available', '$result_text')";
        $message = 'Rule added successfully';
    }
    mysqli_query($conn, $query);
}

// Get rule for editing
$edit_rule = null;
if (isset($_GET['edit'])) {
    $id = intval($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM decision_rules WHERE id = $id");
    $edit_rule = mysqli_fetch_assoc($result);
}

// Get all rules
$rules = mysqli_query($conn, "SELECT * FROM decision_rules ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Rules - Admin</title>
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
            <h2><?php echo $edit_rule ? 'Edit Rule' : 'Add New Rule'; ?></h2>
            <form method="POST">
                <?php if ($edit_rule): ?>
                    <input type="hidden" name="id" value="<?php echo $edit_rule['id']; ?>">
                <?php endif; ?>
                
                <div class="form-group">
                    <label>Interest</label>
                    <select name="interest" required>
                        <option value="Logic" <?php echo ($edit_rule && $edit_rule['interest']=='Logic')?'selected':''; ?>>Logic</option>
                        <option value="Design" <?php echo ($edit_rule && $edit_rule['interest']=='Design')?'selected':''; ?>>Design</option>
                        <option value="Theory" <?php echo ($edit_rule && $edit_rule['interest']=='Theory')?'selected':''; ?>>Theory</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Difficulty</label>
                    <select name="difficulty" required>
                        <option value="Easy" <?php echo ($edit_rule && $edit_rule['difficulty']=='Easy')?'selected':''; ?>>Easy</option>
                        <option value="Medium" <?php echo ($edit_rule && $edit_rule['difficulty']=='Medium')?'selected':''; ?>>Medium</option>
                        <option value="Hard" <?php echo ($edit_rule && $edit_rule['difficulty']=='Hard')?'selected':''; ?>>Hard</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Goal</label>
                    <select name="goal" required>
                        <option value="Job" <?php echo ($edit_rule && $edit_rule['goal']=='Job')?'selected':''; ?>>Job</option>
                        <option value="Knowledge" <?php echo ($edit_rule && $edit_rule['goal']=='Knowledge')?'selected':''; ?>>Knowledge</option>
                        <option value="Marks" <?php echo ($edit_rule && $edit_rule['goal']=='Marks')?'selected':''; ?>>Marks</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Time Available</label>
                    <select name="time_available" required>
                        <option value="Short" <?php echo ($edit_rule && $edit_rule['time_available']=='Short')?'selected':''; ?>>Short</option>
                        <option value="Long" <?php echo ($edit_rule && $edit_rule['time_available']=='Long')?'selected':''; ?>>Long</option>
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Result Text</label>
                    <textarea name="result_text" rows="4" style="width:100%; padding:0.8rem; border:2px solid #e0e0e0; border-radius:8px;" required><?php echo $edit_rule ? htmlspecialchars($edit_rule['result_text']) : ''; ?></textarea>
                </div>
                
                <button type="submit" class="btn"><?php echo $edit_rule ? 'Update' : 'Add'; ?> Rule</button>
                <?php if ($edit_rule): ?>
                    <a href="manage_rules.php" class="btn btn-secondary">Cancel</a>
                <?php endif; ?>
            </form>
        </div>
        
        <div class="admin-card">
            <h2>All Decision Rules</h2>
            <table>
                <thead>
                    <tr>
                        <th>Interest</th>
                        <th>Difficulty</th>
                        <th>Goal</th>
                        <th>Time</th>
                        <th>Result</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($row = mysqli_fetch_assoc($rules)): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['interest']); ?></td>
                            <td><?php echo htmlspecialchars($row['difficulty']); ?></td>
                            <td><?php echo htmlspecialchars($row['goal']); ?></td>
                            <td><?php echo htmlspecialchars($row['time_available']); ?></td>
                            <td><?php echo htmlspecialchars(substr($row['result_text'], 0, 50)) . '...'; ?></td>
                            <td class="action-buttons">
                                <a href="?edit=<?php echo $row['id']; ?>" class="btn btn-small btn-edit">Edit</a>
                                <a href="?delete=<?php echo $row['id']; ?>" class="btn btn-small btn-delete" onclick="return confirm('Delete this rule?')">Delete</a>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>
