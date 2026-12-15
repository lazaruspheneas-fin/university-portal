<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

// Fetch logged-in student's full profile with programme name
$stmt = $pdo->prepare(
    "SELECT s.*, p.programme_code, p.programme_name 
     FROM students s 
     JOIN programmes p ON s.programme_id = p.programme_id 
     WHERE s.student_id = ?"
);
$stmt->execute([$_SESSION['student_id']]);
$me = $stmt->fetch();

// Summary statistics
$total_students   = $pdo->query("SELECT COUNT(*) FROM students")->fetchColumn();
$total_programmes = $pdo->query("SELECT COUNT(*) FROM programmes")->fetchColumn();
$total_enquiries  = $pdo->query("SELECT COUNT(*) FROM enquiries")->fetchColumn();

// Recent enquiries
$enquiries = $pdo->query("SELECT * FROM enquiries ORDER BY submitted_at DESC LIMIT 5")->fetchAll();

include 'includes/header.php';
?>

<div class="hero">
    <h1>Welcome, <?php echo htmlspecialchars($me['full_name']); ?></h1>
    <p>Registration No: <strong><?php echo htmlspecialchars($me['reg_no']); ?></strong> | Programme: <strong><?php echo htmlspecialchars($me['programme_code'] . ' - ' . $me['programme_name']); ?></strong></p>
</div>

<div class="grid-2">
    <div class="card">
        <h2>My Student Profile</h2>
        <table>
            <tr><th>Full Name</th><td><?php echo htmlspecialchars($me['full_name']); ?></td></tr>
            <tr><th>Reg. Number</th><td><?php echo htmlspecialchars($me['reg_no']); ?></td></tr>
            <tr><th>Email</th><td><?php echo htmlspecialchars($me['email']); ?></td></tr>
            <tr><th>Phone</th><td><?php echo htmlspecialchars($me['phone']); ?></td></tr>
            <tr><th>Year of Study</th><td>Year <?php echo (int)$me['year_of_study']; ?></td></tr>
        </table>
        <br>
        <a href="edit_student.php?id=<?php echo (int)$me['student_id']; ?>" class="btn">Edit My Details</a>
    </div>

    <div class="card">
        <h2>Department Portal Overview</h2>
        <p><strong>Registered Students:</strong> <?php echo (int)$total_students; ?></p>
        <p><strong>Active Programmes:</strong> <?php echo (int)$total_programmes; ?></p>
        <p><strong>Student Enquiries:</strong> <?php echo (int)$total_enquiries; ?></p>
        <br>
        <a href="records.php" class="btn">Manage All Student Records</a>
    </div>
</div>

<div class="card">
    <h2>Recent Student Enquiries</h2>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>Sender</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($enquiries)): ?>
                    <tr><td colspan="5">No enquiries submitted yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($enquiries as $enq): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($enq['sender_name']); ?></td>
                        <td><?php echo htmlspecialchars($enq['sender_email']); ?></td>
                        <td><?php echo htmlspecialchars($enq['subject']); ?></td>
                        <td><?php echo htmlspecialchars($enq['message']); ?></td>
                        <td><?php echo htmlspecialchars($enq['submitted_at']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>