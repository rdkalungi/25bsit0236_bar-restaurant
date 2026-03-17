<?php
session_start();
$page_title = "Reservations";
include 'includes/db.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $phone = $conn->real_escape_string($_POST['phone']);
    $date = $conn->real_escape_string($_POST['date']);
    $time = $conn->real_escape_string($_POST['time']);
    $guests = (int)$_POST['guests'];
    $special_requests = $conn->real_escape_string($_POST['special_requests']);

    // Validate input
    if (empty($name) || empty($email) || empty($phone) || empty($date) || empty($time) || $guests < 1) {
        $message = "Please fill in all required fields.";
        $message_type = "error";
    } else if (strtotime($date) < strtotime('today')) {
        $message = "Please select a future date.";
        $message_type = "error";
    } else {
        $query = "INSERT INTO reservations (name, email, phone, date, time, guests, special_requests, created_at) 
                  VALUES ('$name', '$email', '$phone', '$date', '$time', $guests, '$special_requests', NOW())";
        
        if ($conn->query($query) === TRUE) {
            $message = "Reservation confirmed! We'll contact you shortly.";
            $message_type = "success";
        } else {
            $message = "Error creating reservation. Please try again.";
            $message_type = "error";
        }
    }
}

include 'includes/header.php';
?>

<section class="reservation-form">
    <h2>Make a Reservation</h2>
    
    <?php if ($message): ?>
        <div class="alert alert-<?php echo $message_type; ?>">
            <?php echo $message; ?>
        </div>
    <?php endif; ?>
    
    <form method="POST" class="form">
        <div class="form-group">
            <label for="name">Name *</label>
            <input type="text" id="name" name="name" required>
        </div>
        
        <div class="form-group">
            <label for="email">Email *</label>
            <input type="email" id="email" name="email" required>
        </div>
        
        <div class="form-group">
            <label for="phone">Phone *</label>
            <input type="tel" id="phone" name="phone" required>
        </div>
        
        <div class="form-group">
            <label for="date">Date *</label>
            <input type="date" id="date" name="date" required>
        </div>
        
        <div class="form-group">
            <label for="time">Time *</label>
            <input type="time" id="time" name="time" required>
        </div>
        
        <div class="form-group">
            <label for="guests">Number of Guests *</label>
            <input type="number" id="guests" name="guests" min="1" max="20" required>
        </div>
        
        <div class="form-group">
            <label for="special_requests">Special Requests</label>
            <textarea id="special_requests" name="special_requests" rows="4"></textarea>
        </div>
        
        <button type="submit" class="btn btn-primary">Reserve Table</button>
    </form>
</section>

<?php include 'includes/footer.php'; ?>
