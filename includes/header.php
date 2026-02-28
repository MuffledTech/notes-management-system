<?php
// includes/header.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$base_url = '/project';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes Management System</title>
    <!-- Google Fonts: Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $base_url; ?>/assets/css/style.css">
</head>
<body>
    <?php if(isset($_SESSION['user_id'])): ?>
    <nav class="top-nav">
        <div class="nav-brand">NMS</div>
        <div class="nav-links">
            <span class="nav-user">Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?> 
            (<?php echo ucfirst($_SESSION['role']); ?>)</span>
            <a href="<?php echo $base_url; ?>/logout.php" class="btn-logout">Logout</a>
        </div>
    </nav>
    <?php endif; ?>
    
    <div class="main-container">
        <!-- Sidebar Navigation -->
        <?php if(isset($_SESSION['user_id'])): ?>
        <aside class="sidebar">
            <ul class="sidebar-menu">
                <?php if($_SESSION['role'] === 'admin'): ?>
                    <li><a href="<?php echo $base_url; ?>/admin/index.php">Dashboard</a></li>
                    <li><a href="<?php echo $base_url; ?>/admin/manage_hierarchy.php">Structure (Classes/Subjects)</a></li>
                    <li><a href="<?php echo $base_url; ?>/admin/manage_users.php">Manage Users</a></li>
                    <li><a href="<?php echo $base_url; ?>/admin/manage_notes.php">All Notes</a></li>
                    <li><a href="<?php echo $base_url; ?>/admin/manage_info.php">Information Page</a></li>
                <?php else: ?>
                    <li><a href="<?php echo $base_url; ?>/user/index.php">Dashboard</a></li>
                    <li><a href="<?php echo $base_url; ?>/user/my_notes.php">My Notes</a></li>
                    <li><a href="<?php echo $base_url; ?>/user/members.php">Members List</a></li>
                    <li><a href="<?php echo $base_url; ?>/user/info.php">Information Page</a></li>
                <?php endif; ?>
            </ul>
        </aside>
        <?php endif; ?>
        
        <main class="content-area">
