<?php
require_once 'config/db.php';
$error = '';
$success = '';

// Fetch programmes for the dropdown
$programmes = $pdo->query("SELECT programme_id, programme_code, programme_name FROM programmes ORDER BY programme_name ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $reg_no       = strtoupper(trim($_POST['reg_no'] ?? ''));
    $full_name    = trim($_POST['full_name'] ?? '');
    $email        = trim($_POST['email'] ?? '');
    $phone        = trim($_POST['phone'] ?? '');
    $programme_id = (int)($_POST['programme_id'] ?? 0);
    $year         = (int)($_POST['year_of_study'] ?? 1);
    $password     = $_POST['password'] ?? '';
    $confirm      = $_POST['confirm_password'] ?? '';

    if (!$reg_no || !$full_name || !filter_var($email, FILTER_VALIDATE_EMAIL) || !$phone || !$programme_id || !$password) {
        $error = 'All fields are required and email must be valid.';
    } elseif (strlen($password) < 6) {
        $error = 'Password must be at least 6 characters long.';
    } elseif ($password !== $confirm) {
        $error = 'Passwords do not match.';
    } else {
        // Check if reg_no or email already exists
        $check = $pdo->prepare("SELECT student_id FROM students WHERE reg_no = ? OR email = ?");
        $check->execute([$reg_no, $email]);

        if ($check->fetch()) {
            $error = 'A student with that Registration Number or Email already exists.';
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare(
                "INSERT INTO students (reg_no, full_name, email, phone, programme_id, year_of_study, password_hash)
                 VALUES (?, ?, ?, ?, ?, ?, ?)"
            );
            $stmt->execute([$reg_no, $full_name, $email, $phone, $programme_id, $year, $hash]);
            $success = 'Registration successful! You can now <a href="login.php">login here</a>.';
        }
    }
}

include 'includes/header.php';
?>

<div class="card" style="max-width: 600px; margin: 0 auto;">
    <h2>Student Registration</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo $success; ?></div>
    <?php endif; ?>

    <form method="POST" action="register.php">
        <div class="form-group">
            <label>Registration Number (e.g., C026-01-0986/2025)</label>
            <input type="text" name="reg_no" required>
        </div>
        <div class="form-group">
            <label>Full Name</label>
            <input type="text" name="full_name" required>
        </div>
        <div class="form-group">
            <label>Email Address</label>
            <input type="email" name="email" required>
        </div>
        <div class="form-group">
            <label>Phone Number</label>
            <input type="text" name="phone" required>
        </div>
        <div class="form-group">
            <label>Academic Programme</label>
            <select name="programme_id" required>
                <option value="">-- Select Programme --</option>
                <?php foreach ($programmes as $p): ?>
                    <option value="<?php echo (int)$p['programme_id']; ?>">
                        <?php echo htmlspecialchars($p['programme_code'] . ' - ' . $p['programme_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
        <div class="form-group">
            <label>Year of Study</label>
            <select name="year_of_study" required>
                <option value="1">Year 1</option>
                <option value="2">Year 2</option>
                <option value="3">Year 3</option>
                <option value="4">Year 4</option>
            </select>
        </div>
        <div class="form-group">
            <label>Password (min 6 characters)</label>
            <input type="password" name="password" required>
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="confirm_password" required>
        </div>
        <button type="submit" class="btn">Register Account</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>