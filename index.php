<?php
session_start();
$page_title = "Home";
include 'includes/db.php';
include 'includes/header.php';
?>

<section class="hero">
    <div class="hero-content">
        <h1>Welcome to Our Restaurant</h1>
        <p>Experience exceptional dining with our finest cuisine</p>
        <a href="menu.php" class="btn btn-primary">View Menu</a>
        <a href="reservation.php" class="btn btn-secondary">Make a Reservation</a>
    </div>
</section>

<section class="about">
    <h2>About Us</h2>
    <p>
        Welcome to our restaurant, where culinary excellence meets warm hospitality. 
        Our team of experienced chefs crafts every dish with passion, using the finest 
        ingredients sourced locally whenever possible. Whether you're celebrating a special 
        occasion or simply looking for a memorable dining experience, we're here to serve you.
    </p>
</section>

<section class="features">
    <div class="feature">
        <h3>🍴 Premium Cuisine</h3>
        <p>Exquisite dishes prepared with passion and precision</p>
    </div>
    <div class="feature">
        <h3>🍷 Wine Selection</h3>
        <p>Carefully curated wines from around the world</p>
    </div>
    <div class="feature">
        <h3>🎉 Events</h3>
        <p>Perfect venue for private events and celebrations</p>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
