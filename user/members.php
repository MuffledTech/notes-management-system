<?php
// user/members.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

$class_id = $_SESSION['class_id'];

// Get Search query if any
$search = trim($_GET['search'] ?? '');

$query = "
    SELECT u.username, c.name as class_name, u.role
    FROM users u 
    JOIN classes c ON u.class_id = c.id 
    WHERE u.status = 'active' 
";
$params = [];

if ($search) {
    $query .= " AND u.username LIKE ?";
    $params[] = "%$search%";
}

$query .= " ORDER BY c.name, u.role, u.username";

$stmt = $pdo->prepare($query);
$stmt->execute($params);
$members = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <h2>Members Directory</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">List of active users in the system.</p>
    
    <div class="glass-card" style="margin-bottom: 2rem; padding: 1rem 1.5rem;">
        <form method="GET" style="display: flex; gap: 1rem;">
            <input type="text" name="search" placeholder="Search by username..." value="<?php echo htmlspecialchars($search); ?>" style="flex: 1;">
            <button type="submit" class="btn btn-secondary" style="background: var(--secondary); color:#fff; border:none; padding: 0.75rem 1.5rem; border-radius:8px;">Search</button>
        </form>
    </div>

    <div class="glass-card" style="padding: 0;">
        <ul style="list-style: none; margin: 0; padding: 0;">
            <?php foreach($members as $m): ?>
                <li style="display: flex; justify-content: space-between; align-items: center; padding: 1.5rem; border-bottom: 1px solid var(--border-color);">
                    <div style="display: flex; align-items: center; gap: 1rem;">
                        <div style="width: 48px; height: 48px; border-radius: 50%; background: linear-gradient(135deg, var(--primary), var(--secondary)); display: flex; align-items: center; justify-content: center; font-size: 1.5rem; font-weight: bold; color: white;">
                            <?php echo strtoupper(substr($m['username'], 0, 1)); ?>
                        </div>
                        <div>
                            <h4 style="margin: 0; color: #fff; font-size: 1.1rem;">
                                <?php echo htmlspecialchars($m['username']); ?>
                                <?php if($m['role'] === 'admin'): ?>
                                    <span style="font-size: 0.7rem; background: var(--danger); color: white; padding: 0.1rem 0.3rem; border-radius: 4px; margin-left: 0.5rem; vertical-align: middle;">Admin</span>
                                <?php endif; ?>
                            </h4>
                            <div style="color: var(--text-muted); font-size: 0.9rem; margin-top: 0.2rem;">
                                Class: <?php echo htmlspecialchars($m['class_name']); ?>
                            </div>
                        </div>
                    </div>
                </li>
            <?php endforeach; ?>
            
            <?php if(empty($members)): ?>
                <li style="padding: 2rem; text-align: center; color: var(--text-muted);">No active members found.</li>
            <?php endif; ?>
        </ul>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
