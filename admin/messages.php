<?php
session_start();
$page_title = "View Messages";
include '../includes/db.php';

// Check admin access
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

// Mark as seen
if (isset($_GET['seen'])) {
    $id = (int)$_GET['seen'];
    $conn->query("UPDATE contact_messages SET seen = 1 WHERE id = $id");
}

// Handle delete
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $conn->query("DELETE FROM contact_messages WHERE id = $id");
    header("Location: messages.php");
    exit();
}

// Fetch all messages
$result = $conn->query("SELECT * FROM contact_messages ORDER BY created_at DESC");

include '../includes/header.php';
?>

<section class="admin-section">
    <h2>Contact Messages</h2>
    
    <table class="admin-table">
        <thead>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Subject</th>
                <th>Status</th>
                <th>Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($row = $result->fetch_assoc()): ?>
            <tr <?php echo !$row['seen'] ? 'style="background-color: #fff3cd;"' : ''; ?>>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['subject']); ?></td>
                <td>
                    <?php echo $row['seen'] ? '<span style="color: green;">✓ Seen</span>' : '<span style="color: red;">New</span>'; ?>
                </td>
                <td><?php echo date('M d, Y H:i', strtotime($row['created_at'])); ?></td>
                <td>
                    <button class="btn btn-small" onclick="showMessage(<?php echo $row['id']; ?>, '<?php echo addslashes($row['message']); ?>')">View</button>
                    <?php if (!$row['seen']): ?>
                        <a href="messages.php?seen=<?php echo $row['id']; ?>" class="btn btn-small">Mark as Seen</a>
                    <?php endif; ?>
                    <a href="messages.php?delete=<?php echo $row['id']; ?>" class="btn btn-small" onclick="return confirm('Delete this message?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</section>

<div id="messageModal" style="display:none; position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%); background: white; padding: 2rem; border-radius: 8px; box-shadow: 0 0 20px rgba(0,0,0,0.3); z-index: 1000; max-width: 500px; max-height: 80vh; overflow-y: auto;">
    <button onclick="closeMessage()" style="float: right; background: none; border: none; font-size: 1.5rem; cursor: pointer;">×</button>
    <h3 id="modalSubject"></h3>
    <p><strong>From:</strong> <span id="modalEmail"></span></p>
    <p id="modalMessage"></p>
</div>

<div id="messageOverlay" style="display:none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(0,0,0,0.5); z-index: 999;" onclick="closeMessage()"></div>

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
    padding: 0.8rem;
    border-bottom: 1px solid #ddd;
}

.admin-table tbody tr:hover {
    background-color: #f9f9f9;
}
</style>

<script>
function showMessage(id, message) {
    const modal = document.getElementById('messageModal');
    const overlay = document.getElementById('messageOverlay');
    document.getElementById('modalMessage').textContent = message;
    // Note: In a real app, you'd fetch the full message with AJAX
    modal.style.display = 'block';
    overlay.style.display = 'block';
}

function closeMessage() {
    document.getElementById('messageModal').style.display = 'none';
    document.getElementById('messageOverlay').style.display = 'none';
}
</script>

<?php include '../includes/footer.php'; ?>
