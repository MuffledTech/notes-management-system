<?php
// user/index.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

$class_id = $_SESSION['class_id'];

// Get Search query if any
$search = trim($_GET['search'] ?? '');

// Fetch Subjects for this user's class
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE class_id = ? AND name LIKE ? ORDER BY name");
    $stmt->execute([$class_id, "%$search%"]);
} else {
    $stmt = $pdo->prepare("SELECT * FROM subjects WHERE class_id = ? ORDER BY name");
    $stmt->execute([$class_id]);
}
$subjects = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <div class="flex-between" style="margin-bottom: 2rem;">
        <div>
            <h2>Notes Dashboard</h2>
            <p style="color: var(--text-muted);">Browse notes for your class.</p>
        </div>
        <a href="upload_notes.php" class="btn btn-primary">Upload Notes</a>
    </div>

    <div class="glass-card" style="margin-bottom: 2rem; padding: 1.5rem;">
        <form method="GET" style="display: flex; gap: 1rem;">
            <input type="text" name="search" placeholder="Search Subject..." value="<?php echo htmlspecialchars($search); ?>" style="flex: 1;">
            <button type="submit" class="btn btn-secondary" style="background: var(--secondary); color:#fff; border:none; padding: 0.75rem 1.5rem; border-radius:8px;">Search</button>
        </form>
    </div>

    <div style="display: flex; flex-direction: column; gap: 1.5rem;">
        <?php foreach($subjects as $subject): ?>
            <div class="glass-card" style="padding: 1.5rem;">
                <h3 style="color: var(--primary); border-bottom: 1px solid var(--border-color); padding-bottom: 0.5rem; margin-bottom: 1rem;">
                    <?php echo htmlspecialchars($subject['name']); ?>
                </h3>
                
                <?php 
                $lessons = $pdo->prepare("SELECT * FROM lessons WHERE subject_id = ? ORDER BY name");
                $lessons->execute([$subject['id']]);
                
                if ($lessons->rowCount() == 0) {
                    echo "<p style='color: var(--text-muted);'>No lessons in this subject yet.</p>";
                }
                
                foreach($lessons as $lesson):
                ?>
                    <div style="background: rgba(0,0,0,0.2); padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                        <h4 style="margin-bottom: 0.5rem; color: #fff;"><?php echo htmlspecialchars($lesson['name']); ?></h4>
                        
                        <?php
                        $notes = $pdo->prepare("
                            SELECT n.*, u.username 
                            FROM notes n 
                            JOIN users u ON n.uploaded_by = u.id 
                            WHERE n.lesson_id = ? 
                            ORDER BY n.uploaded_at DESC
                        ");
                        $notes->execute([$lesson['id']]);
                        
                        if ($notes->rowCount() == 0) {
                            echo "<p style='color: var(--text-muted); font-size: 0.9rem;'>No files uploaded for this lesson.</p>";
                        } else {
                            echo "<ul style='list-style: none; padding-left: 0; display:flex; flex-direction:column; gap:0.5rem;'>";
                            foreach($notes as $note) {
                                $filePath = htmlspecialchars($note['file_path']);
                                $fileName = htmlspecialchars($note['file_name']);
                                $uploader = htmlspecialchars($note['username']);
                                $date = date('M j, Y', strtotime($note['uploaded_at']));
                                
                                echo "<li style='display:flex; justify-content:space-between; align-items:center; background: rgba(255,255,255,0.03); padding: 0.5rem 1rem; border-radius: 4px;'>";
                                echo "<div>";
                                echo "<a href='$filePath' target='_blank' style='font-weight: 500; display:block;'>📄 $fileName</a>";
                                echo "<span style='font-size: 0.8rem; color: var(--text-muted);'>Uploaded by $uploader on $date</span>";
                                echo "</div>";
                                echo "<a href='$filePath' download class='btn' style='background:rgba(255,255,255,0.1); color:#fff; padding:0.3rem 0.6rem; font-size:0.8rem;'>Download</a>";
                                echo "</li>";
                            }
                            echo "</ul>";
                        }
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
        
        <?php if(empty($subjects)): ?>
            <div class="glass-card text-center">
                <p style="color: var(--text-muted);">No subjects found for your class.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
