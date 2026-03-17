<?php
session_start();
$page_title = "View Reservations";
include '../includes/db.php';

// Check admin access
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

// Handle status update
if (isset($_POST['update_status'])) {
    $id = (int)$_POST['id'];
    $status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE reservations SET status = '$status' WHERE id = $id");
    header("Location: reservations.php");
    exit();
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM reservations WHERE id = $id");
    header("Location: reservations.php");
    exit();
}

// Fetch all reservations
$result = $conn->query("SELECT * FROM reservations ORDER BY date DESC, time DESC");

include '../includes/header.php';
?>

<section class="admin-section">
    <h2>Manage Reservations</h2>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Date & Time</th>
                <th>Guests</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo $row['date'] . ' ' . $row['time']; ?></td>
                <td><?php echo $row['guests']; ?></td>
                <td>
                    <form method="POST" style="display: inline;">
                        <input type="hidden" name="id" value="<?php echo $row['id']; ?>">
                        <select name="status" onchange="this.form.submit();">
                            <option value="pending" <?php echo $row['status'] == 'pending' ? 'selected' : ''; ?>>Pending</option>
                            <option value="confirmed" <?php echo $row['status'] == 'confirmed' ? 'selected' : ''; ?>>Confirmed</option>
                            <option value="cancelled" <?php echo $row['status'] == 'cancelled' ? 'selected' : ''; ?>>Cancelled</option>
                        </select>
                        <input type="hidden" name="update_status" value="1">
                    </form>
                </td>
                <td>
                    <button class="btn btn-small" onclick="alert('Requests: <?php echo addslashes($row['special_requests']); ?>')">View</button>
                    <a href="reservations.php?delete=<?php echo $row['id']; ?>" class="btn btn-small" onclick="return confirm('Delete this reservation?');">Delete</a>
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
    font-size: 0.95rem;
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
    padding: 0.8rem;
    border-bottom: 1px solid #ddd;
}

.admin-table tbody tr:hover {
    background-color: #f9f9f9;
}

.admin-table select {
    padding: 0.4rem;
    border: 1px solid #bdc3c7;
    border-radius: 4px;
}
</style>

<?php include '../includes/footer.php'; ?>
