<?php
// user/my_notes.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

$msg = '';
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $note_id = $_POST['note_id'] ?? '';
    if ($note_id) {
        $stmt = $pdo->prepare("SELECT file_path FROM notes WHERE id = ? AND uploaded_by = ?");
        $stmt->execute([$note_id, $user_id]);
        $note = $stmt->fetch();
        
        if ($note) {
            // Delete physical file
            $absolutePath = $_SERVER['DOCUMENT_ROOT'] . $note['file_path'];
            if (file_exists($absolutePath)) {
                unlink($absolutePath);
            }
            
            // Delete record
            $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ? AND uploaded_by = ?");
            $stmt->execute([$note_id, $user_id]);
            $msg = "<div class='alert alert-success'>Note deleted successfully!</div>";
        } else {
            $msg = "<div class='alert alert-error'>Note not found or you don't have permission to delete it.</div>";
        }
    }
}

// Handle Rename / Edit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'rename') {
    $note_id = $_POST['note_id'] ?? '';
    $new_name = trim($_POST['new_name'] ?? '');
    
    if ($note_id && !empty($new_name)) {
        // Ensure extension stays the same
        $stmt = $pdo->prepare("SELECT file_name, file_path FROM notes WHERE id = ? AND uploaded_by = ?");
        $stmt->execute([$note_id, $user_id]);
        $note = $stmt->fetch();
        
        if ($note) {
            $oldInfo = pathinfo($note['file_name']);
            $ext = isset($oldInfo['extension']) ? '.' . $oldInfo['extension'] : '';
            
            // if user didn't write extension, we append it
            if (!str_ends_with(strtolower($new_name), strtolower($ext))) {
                $new_name .= $ext;
            }
            
            // Rename file physically
            $oldPath = $_SERVER['DOCUMENT_ROOT'] . $note['file_path'];
            $newPathRel = str_replace($note['file_name'], $new_name, $note['file_path']);
            $newPathAbs = $_SERVER['DOCUMENT_ROOT'] . $newPathRel;
            
            if (file_exists($oldPath) && !file_exists($newPathAbs)) {
                rename($oldPath, $newPathAbs);
                $update = $pdo->prepare("UPDATE notes SET file_name = ?, file_path = ? WHERE id = ? AND uploaded_by = ?");
                $update->execute([$new_name, $newPathRel, $note_id, $user_id]);
                $msg = "<div class='alert alert-success'>Note renamed successfully!</div>";
            } else if (file_exists($newPathAbs)) {
                $msg = "<div class='alert alert-error'>A file with that name already exists in this lesson.</div>";
            } else {
                $msg = "<div class='alert alert-error'>Original file missing from server.</div>";
            }
        }
    }
}

// Fetch user's notes
$stmt = $pdo->prepare("
    SELECT n.*, l.name as lesson_name, s.name as subject_name 
    FROM notes n
    JOIN lessons l ON n.lesson_id = l.id
    JOIN subjects s ON l.subject_id = s.id
    WHERE n.uploaded_by = ?
    ORDER BY n.uploaded_at DESC
");
$stmt->execute([$user_id]);
$notes = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <h2>My Uploaded Notes</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Manage the files you have uploaded. You can rename or delete them here.</p>
    
    <?php echo $msg; ?>

    <div class="glass-card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>File Name</th>
                    <th>Subject & Lesson</th>
                    <th>Date Uploaded</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($notes as $n): ?>
                    <tr>
                        <td>
                            <form method="POST" style="display:flex; gap:0.5rem; align-items:center;">
                                <input type="hidden" name="action" value="rename">
                                <input type="hidden" name="note_id" value="<?php echo $n['id']; ?>">
                                <input type="text" name="new_name" value="<?php echo htmlspecialchars($n['file_name']); ?>" required style="padding: 0.3rem 0.5rem; background: rgba(0,0,0,0.2); border: 1px solid var(--border-color); color: #fff; border-radius: 4px; width: 250px;">
                                <button type="submit" class="btn btn-secondary" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; background: rgba(255,255,255,0.1); color: #fff;">Rename</button>
                            </form>
                        </td>
                        <td style="font-size: 0.9rem;">
                            <?php echo htmlspecialchars($n['subject_name'] . ' > ' . $n['lesson_name']); ?>
                        </td>
                        <td style="font-size: 0.9rem; color: var(--text-muted);">
                            <?php echo date('M j, Y', strtotime($n['uploaded_at'])); ?>
                        </td>
                        <td>
                            <div style="display: flex; gap: 0.5rem;">
                                <a href="<?php echo htmlspecialchars($n['file_path']); ?>" target="_blank" class="btn" style="padding: 0.3rem 0.6rem; font-size: 0.8rem; background: var(--primary); color: #fff;">View</a>
                                <form method="POST" onsubmit="return confirm('Delete this note completely?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="note_id" value="<?php echo $n['id']; ?>">
                                    <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($notes)): ?>
                    <tr><td colspan="4" class="text-center" style="color: var(--text-muted);">You haven't uploaded any notes yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
