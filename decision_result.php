<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../config.php';

$result = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $interest = mysqli_real_escape_string($conn, $_POST['interest']);
    $difficulty = mysqli_real_escape_string($conn, $_POST['difficulty']);
    $goal = mysqli_real_escape_string($conn, $_POST['goal']);
    $time_available = mysqli_real_escape_string($conn, $_POST['time_available']);
    
    // Query to find matching rule
    $query = "SELECT result_text FROM decision_rules 
              WHERE interest = '$interest' 
              AND difficulty = '$difficulty' 
              AND goal = '$goal' 
              AND time_available = '$time_available' 
              LIMIT 1";
    
    $result_query = mysqli_query($conn, $query);
    
    if ($result_query && mysqli_num_rows($result_query) > 0) {
        $row = mysqli_fetch_assoc($result_query);
        $result = $row['result_text'];
        
        // Save to user history if logged in
        if (isset($_SESSION['user_logged_in'])) {
            $user_id = $_SESSION['user_id'];
            $save_query = "INSERT INTO user_recommendations (user_id, interest, difficulty, goal, time_available, recommendation_text, created_at) 
                          VALUES ($user_id, '$interest', '$difficulty', '$goal', '$time_available', '$result', NOW())";
            mysqli_query($conn, $save_query);
        }
    } else {
        $error = "No specific recommendation found. Try different combinations or contact admin.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Recommendation - Student Assistant</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <?php include 'includes/header.php'; ?>
    
    <div class="container">
        <div class="result-container">
            <h1>Your Personalized Recommendation</h1>
            
            <?php if ($result): ?>
                <div class="result-box success">
                    <h2>📚 Here's what we recommend:</h2>
                    <p><?php echo htmlspecialchars($result); ?></p>
                </div>
            <?php elseif ($error): ?>
                <div class="result-box error">
                    <p><?php echo htmlspecialchars($error); ?></p>
                </div>
            <?php else: ?>
                <div class="result-box error">
                    <p>Please submit the form first.</p>
                </div>
            <?php endif; ?>
            
            <div class="actions">
                <a href="decision.php" class="btn">Try Again</a>
                <a href="projects.php" class="btn btn-secondary">Browse Projects</a>
            </div>
        </div>
    </div>
    
    <?php include 'includes/footer.php'; ?>
</body>
</html>
