<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?> - Resume Matcher</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div class="dashboard-wrapper">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2>📄 Resume Matcher</h2>
            </div>
            <ul class="sidebar-menu">
                <li><a href="index.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                    <span class="icon">🏠</span> Dashboard
                </a></li>
                <li><a href="job.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'job.php' ? 'active' : ''; ?>">
                    <span class="icon">💼</span> Jobs
                </a></li>
                <li><a href="analysis.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'analysis.php' ? 'active' : ''; ?>">
                    <span class="icon">🔍</span> Analysis
                </a></li>
                <li><a href="report.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'report.php' ? 'active' : ''; ?>">
                    <span class="icon">📊</span> Reports
                </a></li>
            </ul>
            <div class="sidebar-footer">
                <div class="user-info">
                    <p><strong><?php echo $_SESSION['name']; ?></strong></p>
                    <p><?php echo $_SESSION['email']; ?></p>
                </div>
                <a href="../logout.php" class="btn btn-logout">Logout</a>
            </div>
        </nav>
        <main class="main-content">
            <div class="topbar">
                <h1><?php echo isset($page_title) ? $page_title : 'Dashboard'; ?></h1>
                <div class="user-profile">
                    <span>Welcome, <?php echo $_SESSION['name']; ?>!</span>
                </div>
            </div>
            <div class="content-area">
