<?php
session_start();
require_once 'config/db.php';

if (!isset($_SESSION['student_id'])) {
    header('Location: login.php');
    exit;
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
    header('Location: records.php');
    exit;
}

$error = '';
$success = '';

$programmes = $pdo->query("SELECT programme_id, programme_code, programme_name FROM programmes ORDER BY programme_name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_no       = strtoupper(trim($_POST['reg_no'] ?? ''));
    $full_name    = trim($_POST['full_name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $programme_id = (int)($_POST['programme_id'] ?? 0);
    $year         = (int)($_POST['year_of_study'] ?? 1);

    if (!$reg_no || !$full_name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || !$programme_id) {
        $error = 'All fields are required and email must be valid.';
    } else {
        // Ensure reg_no/email does not belong to another student
        $check = $pdo->prepare("SELECT student_id FROM students WHERE (reg_no = ? OR email = ?) AND student_id != ?");
        $check->execute([$reg_no, $email, $id]);

        if ($check->fetch()) {
            $error = 'Another student is already using that Registration Number or Email.';
        } else {
            $upd = $pdo->prepare(
                "UPDATE students 
                 SET reg_no = ?, full_name = ?, email = ?, phone = ?, programme_id = ?, year_of_study = ? 
                 WHERE student_id = ?"
            );
            $upd->execute([$reg_no, $full_name, $email, $phone, $programme_id, $year, $id]);

            if ($id === (int)$_SESSION['student_id']) {
                $_SESSION['full_name'] = $full_name;
                $_SESSION['reg_no']    = $reg_no;
            }
            $success = 'Student record updated successfully.';
        }
    }
}

$stmt = $pdo->prepare("SELECT * FROM students WHERE student_id = ?");
$stmt->execute([$id]);
$student = $stmt->fetch();

if (!$student) {
    header('Location: records.php');
    exit;
}

include 'includes/header.php';
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2>Update Student Information</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php endif; ?>

    <form method="POST" action="edit_student.php?id=<?php echo (int)$student['student_id']; ?>">
        <div class="form-group">
            <label>Registration Number</label>
            <input type="text" name="reg_no" value="<?php echo htmlspecialchars($student['reg_no']); ?>" required>
        </div>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" value="<?php echo htmlspecialchars($student['full_name']); ?>" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" value="<?php echo htmlspecialchars($student['email']); ?>" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" value="<?php echo htmlspecialchars($student['phone']); ?>" required>
        </div>
        <div class="form-group">
            <label>Academic Programme</label>
            <select name="programme_id" required>
                <?php foreach ($programmes as $p): ?>
                    <option value="<?php echo (int)$p['programme_id']; ?>" <?php echo ($p['programme_id'] == $student['programme_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($p['programme_code'] . ' - ' . $p['programme_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Year of Study</label>
            <select name="year_of_study" required>
                <?php for ($y = 1; $y <= 4; $y++): ?>
                    <option value="<?php echo $y; ?>" <?php echo ($y == $student['year_of_study']) ? 'selected' : ''; ?>>
                        Year <?php echo $y; ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
        <button type="submit" class="btn">Save Changes</button>
        <a href="records.php" class="btn" style="background: #64748b;">Back to Records</a>
    </form>
</div>

<?php include 'includes/footer.php'; ?>