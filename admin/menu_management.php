<?php
session_start();
$page_title = "Manage Menu";
include '../includes/db.php';

// Check admin access
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM menu_items WHERE id = $id");
    header("Location: menu_management.php");
    exit();
}

// Fetch all menu items
$result = $conn->query("SELECT * FROM menu_items ORDER BY category, name");

include '../includes/header.php';
?>

<section class="admin-section">
    <h2>Manage Menu Items</h2>
    <a href="add_menu.php" class="btn btn-primary">Add New Item</a>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Price</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['category']); ?></td>
                <td>$<?php echo number_format($row['price'], 2); ?></td>
                <td>
                    <a href="edit_menu.php?id=<?php echo $row['id']; ?>" class="btn btn-small">Edit</a>
                    <a href="menu_management.php?delete=<?php echo $row['id']; ?>" class="btn btn-small" onclick="return confirm('Are you sure?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</section>

<style>
.admin-section {
    background-color: white;
    padding: 2rem;
    border-radius: 8px;
    margin-bottom: 2rem;
}

.admin-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 1.5rem;
}

.admin-table thead {
    background-color: #2c3e50;
    color: white;
}

.admin-table th {
    padding: 1rem;
    text-align: left;
}

.admin-table td {
    padding: 1rem;
    border-bottom: 1px solid #ddd;
}

.admin-table tbody tr:hover {
    background-color: #f9f9f9;
}
</style>

<?php include '../includes/footer.php'; ?>
