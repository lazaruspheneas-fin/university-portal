<?php
session_start();
require_once 'config/db.php';

if (isset($_SESSION['student_id'])) {
    header('Location: dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $login_id = trim($_POST['login_id'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($login_id && $password) {
        $stmt = $pdo->prepare("SELECT student_id, reg_no, full_name, password_hash FROM students WHERE email = ? OR reg_no = ?");
        $stmt->execute([$login_id, strtoupper($login_id)]);
        $student = $stmt->fetch();

        if ($student && password_verify($password, $student['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['student_id'] = $student['student_id'];
            $_SESSION['reg_no']     = $student['reg_no'];
            $_SESSION['full_name']  = $student['full_name'];
            header('Location: dashboard.php');
            exit;
        } else {
            $error = 'Invalid Registration Number/Email or Password.';
        }
    } else {
        $error = 'Please enter both your login ID and password.';
    }
}

include 'includes/header.php';
?>

<div class="card" style="max-width: 450px; margin: 0 auto;">
    <h2>Student Login</h2>
    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label>Registration Number or Email</label>
            <input type="text" name="login_id" required>
        </div>
        <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" required>
        </div>
        <button type="submit" class="btn">Login</button>
    </form>
</div>

<?php include 'includes/footer.php'; ?>