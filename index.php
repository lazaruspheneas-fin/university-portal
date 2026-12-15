<?php
require_once 'config/db.php';
$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['sender_name'] ?? '');
    $email   = trim($_POST['sender_email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && $subject && $message) {
        $stmt = $pdo->prepare("INSERT INTO enquiries (sender_name, sender_email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        $msg = '<div class="alert alert-success">Your enquiry has been submitted to the department.</div>';
    } else {
        $msg = '<div class="alert alert-error">Please complete all fields with a valid email address.</div>';
    }
}

include 'includes/header.php';
?>

<section class="hero">
    <h1>Welcome to the Department of Computer Science</h1>
    <p>Centralized portal for student registration, academic programme details, student record management, and departmental enquiries.</p>
</section>

<div class="grid-2">
    <div class="card">
        <h2>About the Department</h2>
        <p>The Department of Computer Science equips students with practical skills in software development, database engineering, computer networks, and cybersecurity.</p>
        <br>
        <h3>Department Office Hours</h3>
        <p><strong>Monday – Friday:</strong> 8:00 AM – 5:00 PM</p>
        <p><strong>Location:</strong> Science & Engineering Complex, Block B</p>
        <p><strong>Email:</strong> cs-dept@university.ac.ke</p>
        <br>
        <a href="programmes.php" class="btn">Explore Academic Programmes</a>
    </div>

    <div class="card">
        <h2>Submit a Student Enquiry</h2>
        <?php echo $msg; ?>
        <form method="POST" action="index.php">
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="sender_name" required>
            </div>
            <div class="form-group">
                <label>Email Address</label>
                <input type="email" name="sender_email" required>
            </div>
            <div class="form-group">
                <label>Subject</label>
                <input type="text" name="subject" required>
            </div>
            <div class="form-group">
                <label>Enquiry Details</label>
                <textarea name="message" rows="3" required></textarea>
            </div>
            <button type="submit" class="btn">Send Enquiry</button>
        </form>
    </div>
</div>

<?php include 'includes/footer.php'; ?>