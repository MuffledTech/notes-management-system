<?php
// register.php
require_once 'includes/db.php';
require_once 'includes/auth.php';

redirectIfLoggedIn();

$error = '';
$success = '';

// Get classes for registration drop down
$stmt = $pdo->query("SELECT * FROM classes ORDER BY name ASC");
$classes = $stmt->fetchAll();

if (isset($_GET['status']) && $_GET['status'] === 'pending') {
    $error = "Your account is still pending admin approval.";
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $class_id = $_POST['class_id'] ?? '';
    $pin = trim($_POST['pin'] ?? '');

    if ($username && $class_id && $pin) {
        if (!preg_match('/^\d{4}$/', $pin)) {
            $error = "PIN must be exactly 4 digits.";
        } else {
            // check username unique
            $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->execute([$username]);
            if ($stmt->fetch()) {
                $error = "Username is already taken.";
            } else {
                $hashedPin = password_hash($pin, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, class_id, pin_hash, role, status) VALUES (?, ?, ?, 'user', 'pending')");
                if ($stmt->execute([$username, $class_id, $hashedPin])) {
                    $success = "Registration successful! Please wait for an admin to approve your account.";
                } else {
                    $error = "Registration failed. Try again.";
                }
            }
        }
    } else {
        $error = "Please fill in all fields.";
    }
}

require_once 'includes/header.php';
?>

<div class="glass-card-sm animate-fade-in">
    <div class="text-center mb-4">
        <h2>Create Account</h2>
        <p style="color: var(--text-muted);">Join the Notes Management System</p>
    </div>

    <?php if ($error): ?>
        <div class="alert alert-error"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="alert alert-success"><?php echo htmlspecialchars($success); ?></div>
    <?php else: ?>
        <form method="POST" action="register.php">
            <div class="form-group">
                <label for="username">Choose Username</label>
                <input type="text" id="username" name="username" required autocomplete="off">
            </div>
            <div class="form-group">
                <label for="class_id">Select Class</label>
                <select name="class_id" id="class_id" required>
                    <option value="">-- Choose Class --</option>
                    <?php foreach ($classes as $c): ?>
                        <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                    <?php endforeach; ?>
                </select>
                <?php if (empty($classes)): ?>
                    <small style="color: var(--warning); display: block; margin-top: 0.5rem;">No classes available yet. Admin needs to create them.</small>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label for="pin">Set 4-Digit PIN</label>
                <input type="password" id="pin" name="pin" required maxlength="4" pattern="\d{4}" title="Please enter a 4-digit PIN">
            </div>
            <button type="submit" class="btn btn-primary btn-block" <?php echo empty($classes) ? 'disabled' : ''; ?>>Register</button>
        </form>
    <?php endif; ?>

    <div class="text-center mt-2" style="margin-top: 1.5rem;">
        <p style="color: var(--text-muted); font-size: 0.9rem;">
            Already have an account? <a href="login.php">Sign In</a>
        </p>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>
