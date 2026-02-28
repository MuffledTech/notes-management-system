<?php
// login.php
require_once 'includes/db.php';
require_once 'includes/auth.php';

redirectIfLoggedIn();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $pin = trim($_POST['pin'] ?? '');

    if ($username && $pin) {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$username]);
        $user = $stmt->fetch();

        if ($user && password_verify($pin, $user['pin_hash'])) {
            if ($user['status'] === 'pending') {
                $error = "Your account is pending admin approval.";
            } else {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];
                $_SESSION['status'] = $user['status'];
                $_SESSION['class_id'] = $user['class_id'];

                if ($user['role'] === 'admin') {
                    header("Location: admin/index.php");
                } else {
                    header("Location: user/index.php");
                }
                exit();
            }
        } else {
            $error = "Invalid username or PIN.";
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

require_once 'includes/header.php';
?>

<div class="glass-card-sm animate-fade-in">
    <div class="text-center mb-4">
        <h2>Welcome Back</h2>
        <p style="color: var(--text-muted);">Sign in to your account</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form method="POST" action="login.php">
        <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" required autocomplete="off">
        </div>
        <div class="form-group">
            <label for="pin">4-Digit PIN</label>
            <input type="password" id="pin" name="pin" required maxlength="4" pattern="\d{4}" title="Please enter a 4-digit PIN">
        </div>
        <button type="submit" class="btn btn-primary btn-block">Sign In</button>
    </form>

    <div class="text-center mt-2" style="margin-top: 1.5rem;">
        <p style="color: var(--text-muted); font-size: 0.9rem;">
            Don't have an account? <a href="register.php">Register</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
