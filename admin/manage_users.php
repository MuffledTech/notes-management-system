<?php
// admin/manage_users.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin(); 

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    $user_id = $_POST['user_id'] ?? '';
    
    if ($user_id && $user_id != $_SESSION['user_id']) { // prevent self modifications
        if ($action === 'approve') {
            $stmt = $pdo->prepare("UPDATE users SET status = 'active' WHERE id = ?");
            $stmt->execute([$user_id]);
            $msg = "<div class='alert alert-success'>User approved!</div>";
        } elseif ($action === 'block') {
            $stmt = $pdo->prepare("UPDATE users SET status = 'pending' WHERE id = ?");
            $stmt->execute([$user_id]);
            $msg = "<div class='alert alert-warning'>User blocked (set to pending).</div>";
        } elseif ($action === 'remove') {
            $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
            $stmt->execute([$user_id]);
            $msg = "<div class='alert alert-success'>User removed!</div>";
        }
    }
}

$stmt = $pdo->query("
    SELECT u.*, c.name as class_name 
    FROM users u 
    LEFT JOIN classes c ON u.class_id = c.id 
    ORDER BY u.status DESC, u.created_at DESC
");
$users = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <h2>Manage Users</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Approve, block, or remove users from the system.</p>
    
    <?php echo $msg; ?>

    <div class="glass-card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>Username</th>
                    <th>Class</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                    <tr>
                        <td style="font-weight: 500; font-size: 1.1rem;"><?php echo htmlspecialchars($u['username']); ?></td>
                        <td><?php echo htmlspecialchars($u['class_name'] ?? 'N/A'); ?></td>
                        <td><?php echo ucfirst($u['role']); ?></td>
                        <td>
                            <?php if($u['status'] === 'active'): ?>
                                <span style="background: rgba(16, 185, 129, 0.2); color: #6ee7b7; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Active</span>
                            <?php else: ?>
                                <span style="background: rgba(245, 158, 11, 0.2); color: #fcd34d; padding: 0.2rem 0.5rem; border-radius: 4px; font-size: 0.8rem;">Pending</span>
                            <?php endif; ?>
                        </td>
                        <td style="font-size: 0.9rem; color: var(--text-muted);"><?php echo date('M j, Y', strtotime($u['created_at'])); ?></td>
                        <td>
                            <?php if($u['id'] !== $_SESSION['user_id']): ?>
                                <div style="display: flex; gap: 0.5rem;">
                                    <?php if($u['status'] === 'pending'): ?>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="approve">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <button type="submit" class="btn" style="background: var(--success); color: white; padding: 0.4rem 0.8rem; font-size: 0.8rem;">Approve</button>
                                        </form>
                                    <?php else: ?>
                                        <form method="POST">
                                            <input type="hidden" name="action" value="block">
                                            <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                            <button type="submit" class="btn" style="background: var(--warning); color: white; padding: 0.4rem 0.8rem; font-size: 0.8rem;">Block</button>
                                        </form>
                                    <?php endif; ?>
                                    
                                    <form method="POST" onsubmit="return confirm('Are you sure you want to completely remove this user?');">
                                        <input type="hidden" name="action" value="remove">
                                        <input type="hidden" name="user_id" value="<?php echo $u['id']; ?>">
                                        <button type="submit" class="btn btn-danger" style="padding: 0.4rem 0.8rem; font-size: 0.8rem;">Remove</button>
                                    </form>
                                </div>
                            <?php else: ?>
                                <span style="color: var(--text-muted); font-size: 0.8rem;">(You)</span>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($users)): ?>
                    <tr><td colspan="6" class="text-center" style="color: var(--text-muted);">No users found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
