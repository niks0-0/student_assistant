<?php
@session_start(); // Suppress warnings
?>
<nav class="navbar">
    <div class="nav-container">
        <a href="/student_assistant/index.php" class="logo">🎓 Student Assistant</a>
        <ul class="nav-links">
            <li><a href="/student_assistant/index.php">Home</a></li>
            <li><a href="/student_assistant/decision.php">Decision Helper</a></li>
            <li><a href="/student_assistant/projects.php">Projects</a></li>
            <li><a href="/student_assistant/about.php">About</a></li>
            <?php if (isset($_SESSION['user_logged_in'])): ?>
                <li><a href="/student_assistant/dashboard.php">Dashboard</a></li>
                <li><a href="/student_assistant/logout.php">Logout</a></li>
            <?php else: ?>
                <li><a href="/student_assistant/login.php">Login</a></li>
                <li><a href="/student_assistant/register.php">Register</a></li>
            <?php endif; ?>
            <li><a href="/student_assistant/admin/login.php">Admin</a></li>
        </ul>
    </div>
</nav>
