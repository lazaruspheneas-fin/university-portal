<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$msg = '';

// Handle Delete Request (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    $delete_id = (int)$_POST['delete_id'];
    $del = $pdo->prepare("DELETE FROM students WHERE student_id = ?");
    $del->execute([$delete_id]);

    // If the user deleted their own active account, log them out cleanly
    if ($delete_id === (int)$_SESSION['student_id']) {
        header('Location: logout.php');
        exit;
    }
    $msg = '<div class="alert alert-success">Student record deleted successfully.</div>';
}

// Handle Search & Retrieve (GET)
$search = trim($_GET['search'] ?? '');
if ($search !== '') {
    $like = '%' . $search . '%';
    $stmt = $pdo->prepare(
        "SELECT s.*, p.programme_code, p.programme_name 
         FROM students s 
         JOIN programmes p ON s.programme_id = p.programme_id 
         WHERE s.reg_no LIKE ? OR s.full_name LIKE ? OR s.email LIKE ? OR p.programme_code LIKE ?
         ORDER BY s.student_id DESC"
    );
    $stmt->execute([$like, $like, $like, $like]);
} else {
    $stmt = $pdo->query(
        "SELECT s.*, p.programme_code, p.programme_name 
         FROM students s 
         JOIN programmes p ON s.programme_id = p.programme_id 
         ORDER BY s.student_id DESC"
    );
}
$students = $stmt->fetchAll();

include 'includes/header.php';
?>

<div class="card">
    <h2>Student Records Management</h2>
    <?php echo $msg; ?>

    <form method="GET" action="records.php" style="display: flex; gap: 0.75rem; flex-wrap: wrap; margin-bottom: 1rem;">
        <input type="text" name="search" placeholder="Search by Reg No, Name, Email, or Programme..." 
               value="<?php echo htmlspecialchars($search); ?>" style="flex: 1; padding: 0.65rem; border: 1px solid #cbd5e1; border-radius: 6px;">
        <button type="submit" class="btn">Search</button>
        <?php if ($search !== ''): ?>
            <a href="records.php" class="btn" style="background: #64748b;">Reset</a>
        <?php endif; ?>
    </form>

    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Reg. No</th>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Programme</th>
                    <th>Year</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($students)): ?>
                    <tr><td colspan="8">No matching student records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($students as $stu): ?>
                    <tr>
                        <td><?php echo (int)$stu['student_id']; ?></td>
                        <td><strong><?php echo htmlspecialchars($stu['reg_no']); ?></strong></td>
                        <td><?php echo htmlspecialchars($stu['full_name']); ?></td>
                        <td><?php echo htmlspecialchars($stu['email']); ?></td>
                        <td><?php echo htmlspecialchars($stu['phone']); ?></td>
                        <td><?php echo htmlspecialchars($stu['programme_code']); ?></td>
                        <td>Year <?php echo (int)$stu['year_of_study']; ?></td>
                        <td style="white-space: nowrap;">
                            <a href="edit_student.php?id=<?php echo (int)$stu['student_id']; ?>" class="btn btn-sm">Edit</a>
                            <form method="POST" action="records.php" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this student record?');">
                                <input type="hidden" name="delete_id" value="<?php echo (int)$stu['student_id']; ?>">
                                <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                            </form>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php include 'includes/footer.php'; ?>