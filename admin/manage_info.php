<?php
// admin/manage_info.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin(); 

$msg = '';

// Get current info
$stmt = $pdo->query("SELECT * FROM information_page LIMIT 1");
$info = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $content = trim($_POST['content'] ?? '');
    $image_path = $info['image_path'] ?? '';

    // Handle file upload
    if (isset($_FILES['banner']) && $_FILES['banner']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/system/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $fileInfo = pathinfo($_FILES['banner']['name']);
        $ext = strtolower($fileInfo['extension']);
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];
        
        if (in_array($ext, $allowed)) {
            $fileName = 'banner_' . time() . '.' . $ext;
            $destination = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['banner']['tmp_name'], $destination)) {
                $image_path = '/project/uploads/system/' . $fileName;
            } else {
                $msg = "<div class='alert alert-error'>Failed to upload image.</div>";
            }
        } else {
            $msg = "<div class='alert alert-error'>Invalid image format. Use JPG, PNG, or GIF.</div>";
        }
    }

    if (empty($msg)) {
        if ($info) {
            $stmt = $pdo->prepare("UPDATE information_page SET title = ?, content = ?, image_path = ? WHERE id = ?");
            $stmt->execute([$title, $content, $image_path, $info['id']]);
        } else {
            $stmt = $pdo->prepare("INSERT INTO information_page (title, content, image_path) VALUES (?, ?, ?)");
            $stmt->execute([$title, $content, $image_path]);
        }
        $msg = "<div class='alert alert-success'>Information page updated successfully!</div>";
        // refresh data
        $stmt = $pdo->query("SELECT * FROM information_page LIMIT 1");
        $info = $stmt->fetch();
    }
}

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <h2>Manage Information Page</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Update the homepage content and banner image visible to all users.</p>
    
    <?php echo $msg; ?>

    <div class="glass-card" style="max-width: 800px;">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label>Current Banner</label>
                <?php if(!empty($info['image_path'])): ?>
                    <div style="margin-bottom: 1rem; border-radius: 8px; overflow: hidden; border: 1px solid var(--border-color);">
                        <img src="<?php echo htmlspecialchars($info['image_path']); ?>" alt="Banner" style="width: 100%; max-height: 250px; object-fit: cover;">
                    </div>
                <?php else: ?>
                    <p style="color: var(--text-muted); margin-bottom: 1rem;">No banner uploaded yet.</p>
                <?php endif; ?>
                
                <label for="banner">Upload New Banner (JPG, PNG)</label>
                <input type="file" id="banner" name="banner" accept="image/*">
            </div>
            
            <div class="form-group">
                <label for="title">Page Title</label>
                <input type="text" id="title" name="title" value="<?php echo htmlspecialchars($info['title'] ?? ''); ?>" required>
            </div>
            
            <div class="form-group">
                <label for="content">Page Content (Text / HTML)</label>
                <textarea id="content" name="content" rows="10" required><?php echo htmlspecialchars($info['content'] ?? ''); ?></textarea>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Update Information Page</button>
        </form>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
