<?php
// admin/manage_notes.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin(); 

$msg = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete') {
    $note_id = $_POST['note_id'] ?? '';
    if ($note_id) {
        $stmt = $pdo->prepare("SELECT file_path FROM notes WHERE id = ?");
        $stmt->execute([$note_id]);
        $note = $stmt->fetch();
        
        if ($note) {
            // Delete physical file
            $absolutePath = $_SERVER['DOCUMENT_ROOT'] . $note['file_path'];
            if (file_exists($absolutePath)) {
                unlink($absolutePath);
            }
            
            // Delete record
            $stmt = $pdo->prepare("DELETE FROM notes WHERE id = ?");
            $stmt->execute([$note_id]);
            $msg = "<div class='alert alert-success'>Note deleted successfully!</div>";
        }
    }
}

// Fetch all notes with hierarchy info
$query = "
    SELECT n.*, u.username, l.name as lesson_name, s.name as subject_name, c.name as class_name
    FROM notes n
    JOIN users u ON n.uploaded_by = u.id
    JOIN lessons l ON n.lesson_id = l.id
    JOIN subjects s ON l.subject_id = s.id
    JOIN classes c ON s.class_id = c.id
    ORDER BY n.uploaded_at DESC
";
$stmt = $pdo->query($query);
$notes = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <h2>Manage All Notes</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Global view of all notes uploaded by any user across all classes.</p>
    
    <?php echo $msg; ?>

    <div class="glass-card" style="overflow-x: auto;">
        <table>
            <thead>
                <tr>
                    <th>File Name</th>
                    <th>Class -> Subject -> Lesson</th>
                    <th>Uploaded By</th>
                    <th>Date</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($notes as $n): ?>
                    <tr>
                        <td>
                            <a href="<?php echo htmlspecialchars($n['file_path']); ?>" target="_blank" style="font-weight: 500;">
                                <?php echo htmlspecialchars($n['file_name']); ?>
                            </a>
                        </td>
                        <td style="font-size: 0.9rem;">
                            <?php echo htmlspecialchars($n['class_name'] . ' > ' . $n['subject_name'] . ' > ' . $n['lesson_name']); ?>
                        </td>
                        <td><?php echo htmlspecialchars($n['username']); ?></td>
                        <td style="font-size: 0.9rem; color: var(--text-muted);">
                            <?php echo date('M j, Y g:i A', strtotime($n['uploaded_at'])); ?>
                        </td>
                        <td>
                            <form method="POST" onsubmit="return confirm('Delete this note completely from the server?');">
                                <input type="hidden" name="action" value="delete">
                                <input type="hidden" name="note_id" value="<?php echo $n['id']; ?>">
                                <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">Delete</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                <?php if(empty($notes)): ?>
                    <tr><td colspan="5" class="text-center" style="color: var(--text-muted);">No notes have been uploaded yet.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
