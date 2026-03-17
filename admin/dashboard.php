<?php
session_start();
$page_title = "Admin Dashboard";
include '../includes/db.php';

// Simple authentication check (in production, use proper authentication)
// For now, we'll allow access if admin session is set or with a simple password check
if (!isset($_SESSION['admin'])) {
    if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['password'])) {
        if ($_POST['password'] === 'admin123') {
            $_SESSION['admin'] = true;
        } else {
            $auth_error = "Invalid password";
        }
    }
    
    if (!isset($_SESSION['admin'])):
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <h2>Admin Login</h2>
        <?php if (isset($auth_error)): ?>
            <div class="alert alert-error"><?php echo $auth_error; ?></div>
        <?php endif; ?>
        <form method="POST" class="form">
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
        </form>
    </div>
</body>
</html>
<?php
        exit();
    endif;
}

// Handle logout
if (isset($_GET['logout'])) {
    session_destroy();
    header("Location: ../index.php");
    exit();
}

// Fetch statistics
$reservations_count = $conn->query("SELECT COUNT(*) as count FROM reservations")->fetch_assoc()['count'];
$menu_items_count = $conn->query("SELECT COUNT(*) as count FROM menu_items")->fetch_assoc()['count'];
$messages_count = $conn->query("SELECT COUNT(*) as count FROM contact_messages WHERE seen = 0")->fetch_assoc()['count'];

include '../includes/header.php';
?>

<section class="admin-dashboard">
    <h2>Admin Dashboard</h2>
    
    <div class="stats-grid">
        <div class="stat-card">
            <h3>Reservations</h3>
            <p class="stat-number"><?php echo $reservations_count; ?></p>
            <a href="reservations.php" class="btn btn-small">View</a>
        </div>
        <div class="stat-card">
            <h3>Menu Items</h3>
            <p class="stat-number"><?php echo $menu_items_count; ?></p>
            <a href="menu_management.php" class="btn btn-small">Manage</a>
        </div>
        <div class="stat-card">
            <h3>Messages</h3>
            <p class="stat-number"><?php echo $messages_count; ?></p>
            <a href="messages.php" class="btn btn-small">View</a>
        </div>
    </div>
    
    <div class="admin-menu">
        <h3>Admin Menu</h3>
        <ul>
            <li><a href="add_menu.php" class="btn btn-secondary">Add Menu Item</a></li>
            <li><a href="reservations.php" class="btn btn-secondary">View Reservations</a></li>
            <li><a href="messages.php" class="btn btn-secondary">View Messages</a></li>
            <li><a href="dashboard.php?logout=1" class="btn btn-secondary">Logout</a></li>
        </ul>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
