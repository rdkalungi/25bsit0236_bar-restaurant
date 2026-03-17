<?php
session_start();
$page_title = "Contact";
include 'includes/db.php';

$message = '';
$message_type = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $subject = $conn->real_escape_string($_POST['subject']);
    $message_body = $conn->real_escape_string($_POST['message']);

    if (empty($name) || empty($email) || empty($subject) || empty($message_body)) {
        $message = "Please fill in all fields.";
        $message_type = "error";
    } else {
        $query = "INSERT INTO contact_messages (name, email, subject, message, created_at) 
                  VALUES ('$name', '$email', '$subject', '$message_body', NOW())";
        
        if ($conn->query($query) === TRUE) {
            $message = "Thank you! We've received your message and will contact you soon.";
            $message_type = "success";
        } else {
            $message = "Error sending message. Please try again.";
            $message_type = "error";
        }
    }
}

include 'includes/header.php';
?>

<section class="contact-section">
    <h2>Contact Us</h2>
    
    <div class="contact-container">
        <div class="contact-form">
            <h3>Send us a Message</h3>
            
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
                    <label for="subject">Subject *</label>
                    <input type="text" id="subject" name="subject" required>
                </div>
                
                <div class="form-group">
                    <label for="message">Message *</label>
                    <textarea id="message" name="message" rows="6" required></textarea>
                </div>
                
                <button type="submit" class="btn btn-primary">Send Message</button>
            </form>
        </div>
        
        <div class="contact-info">
            <h3>Get in Touch</h3>
            <div class="info-item">
                <h4>📍 Address</h4>
                <p>123 Restaurant Street<br>Your City, ST 12345</p>
            </div>
            <div class="info-item">
                <h4>📞 Phone</h4>
                <p>(555) 123-4567</p>
            </div>
            <div class="info-item">
                <h4>📧 Email</h4>
                <p>info@restaurant.com</p>
            </div>
            <div class="info-item">
                <h4>🕐 Hours</h4>
                <p>Mon - Thu: 11am - 10pm<br>
                   Fri - Sat: 11am - 11pm<br>
                   Sun: 12pm - 9pm</p>
            </div>
        </div>
    </div>
</section>

<?php include 'includes/footer.php'; ?>
