<?php
// admin/index.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin(); 

// Get some stats
$stats = [];
$stats['users'] = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$stats['pending_users'] = $pdo->query("SELECT COUNT(*) FROM users WHERE status = 'pending'")->fetchColumn();
$stats['classes'] = $pdo->query("SELECT COUNT(*) FROM classes")->fetchColumn();
$stats['notes'] = $pdo->query("SELECT COUNT(*) FROM notes")->fetchColumn();

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <h2>Admin Dashboard</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Overview of the Notes Management System</p>
    
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 1.5rem;">
        <div class="glass-card text-center" style="padding: 1.5rem;">
            <h3 style="font-size: 2.5rem; color: var(--primary); margin-bottom: 0.5rem;"><?php echo $stats['users']; ?></h3>
            <p style="color: var(--text-muted);">Total Users</p>
        </div>
        
        <div class="glass-card text-center" style="padding: 1.5rem; border-color: <?php echo $stats['pending_users'] > 0 ? 'var(--warning)' : 'var(--border-color)'; ?>;">
            <h3 style="font-size: 2.5rem; color: var(--warning); margin-bottom: 0.5rem;"><?php echo $stats['pending_users']; ?></h3>
            <p style="color: var(--text-muted);">Pending Approvals</p>
            <?php if($stats['pending_users'] > 0): ?>
                <a href="manage_users.php" class="btn btn-primary" style="padding: 0.3rem 0.8rem; font-size: 0.8rem; margin-top: 1rem;">Review Now</a>
            <?php endif; ?>
        </div>
        
        <div class="glass-card text-center" style="padding: 1.5rem;">
            <h3 style="font-size: 2.5rem; color: var(--secondary); margin-bottom: 0.5rem;"><?php echo $stats['classes']; ?></h3>
            <p style="color: var(--text-muted);">Classes Managed</p>
        </div>
        
        <div class="glass-card text-center" style="padding: 1.5rem;">
            <h3 style="font-size: 2.5rem; color: var(--success); margin-bottom: 0.5rem;"><?php echo $stats['notes']; ?></h3>
            <p style="color: var(--text-muted);">Files Uploaded</p>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
