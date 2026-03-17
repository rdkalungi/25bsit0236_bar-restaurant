<?php
session_start();
$page_title = "Menu";
include 'includes/db.php';
include 'includes/header.php';

// Fetch menu items from database
$query = "SELECT * FROM menu_items ORDER BY category, name";
$result = $conn->query($query);

$menu_items = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $menu_items[$row['category']][] = $row;
    }
} else {
    $no_items = true;
}
?>

<section class="menu">
    <h2>Our Menu</h2>
    
    <?php if (isset($no_items)): ?>
        <p>Menu items will be added soon!</p>
    <?php else: ?>
        <?php foreach ($menu_items as $category => $items): ?>
            <div class="menu-category">
                <h3><?php echo htmlspecialchars($category); ?></h3>
                <div class="menu-items">
                    <?php foreach ($items as $item): ?>
                        <div class="menu-item">
                            <div class="item-header">
                                <h4><?php echo htmlspecialchars($item['name']); ?></h4>
                                <span class="price">$<?php echo number_format($item['price'], 2); ?></span>
                            </div>
                            <p class="description"><?php echo htmlspecialchars($item['description']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</section>

<?php include 'includes/footer.php'; ?>
