<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CS Department | Student Information Portal</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="navbar">
        <div class="container nav-flex">
            <a href="index.php" class="brand">Dept. of Computer Science</a>
            <nav>
                <ul class="nav-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="programmes.php">Programmes</a></li>
                    <?php if (isset($_SESSION['student_id'])): ?>
                        <li><a href="dashboard.php">Dashboard</a></li>
                        <li><a href="records.php">Student Records</a></li>
                        <li><a href="logout.php" class="btn-nav-danger">Logout</a></li>
                    <?php else: ?>
                        <li><a href="register.php">Register</a></li>
                        <li><a href="login.php" class="btn-nav">Login</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
    <main class="container main-content">