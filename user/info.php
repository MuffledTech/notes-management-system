<?php
// user/info.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

$stmt = $pdo->query("SELECT * FROM information_page LIMIT 1");
$info = $stmt->fetch();

require_once '../includes/header.php';
?>

<div class="animate-fade-in" style="max-width: 900px; margin: 0 auto;">
    <?php if ($info): ?>
        
        <?php if (!empty($info['image_path'])): ?>
            <div style="width: 100%; height: 350px; border-radius: 16px; overflow: hidden; margin-bottom: 2rem; box-shadow: 0 10px 25px -5px rgba(0,0,0,0.5);">
                <img src="<?php echo htmlspecialchars($info['image_path']); ?>" alt="Banner" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
        <?php endif; ?>
        
        <div class="glass-card">
            <h1 style="font-size: 2.5rem; color: var(--primary); margin-bottom: 1.5rem; border-bottom: 2px solid rgba(255,255,255,0.05); padding-bottom: 1rem;">
                <?php echo htmlspecialchars($info['title'] ?? 'Information Page'); ?>
            </h1>
            
            <div style="line-height: 1.8; color: #e2e8f0; font-size: 1.1rem; white-space: pre-wrap;">
                <?php echo htmlspecialchars($info['content'] ?? 'No content added yet.'); ?>
            </div>
            
            <div style="margin-top: 3rem; text-align: right; color: var(--text-muted); font-size: 0.85rem;">
                Last updated: <?php echo date('F j, Y, g:i a', strtotime($info['updated_at'] ?? 'now')); ?>
            </div>
        </div>

    <?php else: ?>
        <div class="glass-card text-center text-muted">
            <h2>No Information Available</h2>
            <p>The administrator has not updated the information page yet.</p>
        </div>
    <?php endif; ?>
</div>

<?php require_once '../includes/footer.php'; ?>
