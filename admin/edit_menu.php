<?php
session_start();
$page_title = "Edit Menu Item";
include '../includes/db.php';

// Check admin access
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
$message_type = '';

if (!isset($_GET['id'])) {
    header("Location: menu_management.php");
    exit();
}

$id = (int)$_GET['id'];
$item = $conn->query("SELECT * FROM menu_items WHERE id = $id")->fetch_assoc();

if (!$item) {
    header("Location: menu_management.php");
    exit();
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];

    if (empty($name) || empty($category) || empty($price)) {
        $message = "Please fill in all required fields.";
        $message_type = "error";
    } else {
        $query = "UPDATE menu_items SET name = '$name', category = '$category', description = '$description', price = $price WHERE id = $id";
        
        if ($conn->query($query) === TRUE) {
            $message = "Menu item updated successfully!";
            $message_type = "success";
            $item = $conn->query("SELECT * FROM menu_items WHERE id = $id")->fetch_assoc();
        } else {
            $message = "Error updating menu item. Please try again.";
            $message_type = "error";
        }
    }
}

include '../includes/header.php';
?>

<section class="admin-form">
    <h2>Edit Menu Item</h2>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" class="form">
        <div class="form-group">
            <label for="name">Item Name *</label>
            <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required>
        </div>
        
        <div class="form-group">
            <label for="category">Category *</label>
            <select id="category" name="category" required>
                <option value="">Select Category</option>
                <option value="Appetizers" <?php echo $item['category'] == 'Appetizers' ? 'selected' : ''; ?>>Appetizers</option>
                <option value="Main Course" <?php echo $item['category'] == 'Main Course' ? 'selected' : ''; ?>>Main Course</option>
                <option value="Desserts" <?php echo $item['category'] == 'Desserts' ? 'selected' : ''; ?>>Desserts</option>
                <option value="Beverages" <?php echo $item['category'] == 'Beverages' ? 'selected' : ''; ?>>Beverages</option>
                <option value="Wine" <?php echo $item['category'] == 'Wine' ? 'selected' : ''; ?>>Wine</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"><?php echo htmlspecialchars($item['description']); ?></textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Price ($) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" value="<?php echo $item['price']; ?>" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Update Item</button>
        <a href="menu_management.php" class="btn btn-secondary">Back to Menu</a>
    </form>
</section>

<?php include '../includes/footer.php'; ?>
