<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Restaurant' : 'Restaurant'; ?></title>
    <link rel="stylesheet" href="<?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? '../' : ''); ?>assets/css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <div class="logo">🍽️ Restaurant</div>
            <ul class="nav-links">
                <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? '../' : ''); ?>index.php">Home</a></li>
                <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? '../' : ''); ?>menu.php">Menu</a></li>
                <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? '../' : ''); ?>reservation.php">Reservations</a></li>
                <li><a href="<?php echo (strpos($_SERVER['PHP_SELF'], '/admin/') !== false ? '../' : ''); ?>contact.php">Contact</a></li>
                <?php if (isset($_SESSION['admin']) && $_SESSION['admin']): ?>
                    <li><a href="admin/dashboard.php" class="admin-link">Admin</a></li>
                    <li><a href="?logout=1" class="logout-link">Logout</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
    <div class="container">
