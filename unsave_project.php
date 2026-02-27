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
    
    mysqli_query($conn, "DELETE FROM saved_projects WHERE user_id = $user_id AND project_id = $project_id");
}

header('Location: dashboard.php');
exit;
?>
