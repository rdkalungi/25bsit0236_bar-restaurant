<?php
session_start();
$page_title = "Add Menu Item";
include '../includes/db.php';

// Check admin access
if (!isset($_SESSION['admin'])) {
    header("Location: dashboard.php");
    exit();
}

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $category = $conn->real_escape_string($_POST['category']);
    $description = $conn->real_escape_string($_POST['description']);
    $price = (float)$_POST['price'];

    if (empty($name) || empty($category) || empty($price)) {
        $message = "Please fill in all required fields.";
        $message_type = "error";
    } else {
        $query = "INSERT INTO menu_items (name, category, description, price, created_at) 
                  VALUES ('$name', '$category', '$description', $price, NOW())";
        
        if ($conn->query($query) === TRUE) {
            $message = "Menu item added successfully!";
            $message_type = "success";
        } else {
            $message = "Error adding menu item. Please try again.";
            $message_type = "error";
        }
    }
}

include '../includes/header.php';
?>

<section class="admin-form">
    <h2>Add Menu Item</h2>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" class="form">
        <div class="form-group">
            <label for="name">Item Name *</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="category">Category *</label>
            <select id="category" name="category" required>
                <option value="">Select Category</option>
                <option value="Appetizers">Appetizers</option>
                <option value="Main Course">Main Course</option>
                <option value="Desserts">Desserts</option>
                <option value="Beverages">Beverages</option>
                <option value="Wine">Wine</option>
            </select>
        </div>
        
        <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4"></textarea>
        </div>
        
        <div class="form-group">
            <label for="price">Price ($) *</label>
            <input type="number" id="price" name="price" step="0.01" min="0" required>
        </div>
        
        <button type="submit" class="btn btn-primary">Add Item</button>
        <a href="dashboard.php" class="btn btn-secondary">Back to Dashboard</a>
    </form>
</section>

<?php include '../includes/footer.php'; ?>
