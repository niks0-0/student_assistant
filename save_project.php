<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'config.php';

if (!isset($_SESSION['user_logged_in'])) {
    header('Location: login.php');
    exit;
}

if (isset($_GET['id'])) {
    $project_id = intval($_GET['id']);
    $user_id = $_SESSION['user_id'];
    
    // Check if already saved
    $check = mysqli_query($conn, "SELECT id FROM saved_projects WHERE user_id = $user_id AND project_id = $project_id");
    
    if (mysqli_num_rows($check) == 0) {
        mysqli_query($conn, "INSERT INTO saved_projects (user_id, project_id, saved_at) VALUES ($user_id, $project_id, NOW())");
    }
}

header('Location: ' . $_SERVER['HTTP_REFERER']);
exit;
?>
