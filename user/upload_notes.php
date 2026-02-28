<?php
// user/upload_notes.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireLogin();

$msg = '';
$class_id = $_SESSION['class_id'];
$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $lesson_id = $_POST['lesson_id'] ?? '';
    
    if ($lesson_id && isset($_FILES['files'])) {
        // Validation: Verify this lesson belongs to the user's class
        $verify = $pdo->prepare("
            SELECT l.name as lesson_name, s.name as subject_name, c.name as class_name 
            FROM lessons l
            JOIN subjects s ON l.subject_id = s.id
            JOIN classes c ON s.class_id = c.id
            WHERE l.id = ? AND c.id = ?
        ");
        $verify->execute([$lesson_id, $class_id]);
        $folderInfo = $verify->fetch();
        
        if ($folderInfo) {
            $classNameSafe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $folderInfo['class_name']);
            $subjectNameSafe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $folderInfo['subject_name']);
            $lessonNameSafe = preg_replace('/[^a-zA-Z0-9_-]/', '_', $folderInfo['lesson_name']);
            
            $baseUploadPath = '../uploads/' . $classNameSafe . '/' . $subjectNameSafe . '/' . $lessonNameSafe . '/';
            if (!is_dir($baseUploadPath)) {
                mkdir($baseUploadPath, 0777, true);
            }
            
            $totalFiles = count($_FILES['files']['name']);
            $successCount = 0;
            $errorMsgs = [];
            
            for ($i = 0; $i < $totalFiles; $i++) {
                if ($_FILES['files']['error'][$i] === UPLOAD_ERR_OK) {
                    $originalName = $_FILES['files']['name'][$i];
                    $tmpName = $_FILES['files']['tmp_name'][$i];
                    $mimeType = mime_content_type($tmpName);
                    
                    $fileInfo = pathinfo($originalName);
                    $ext = strtolower($fileInfo['extension']);
                    
                    // Validation logic
                    $allowedExts = ['pdf', 'jpg', 'jpeg', 'png'];
                    $allowedMimes = ['application/pdf', 'image/jpeg', 'image/png'];
                    
                    if (in_array($ext, $allowedExts) && in_array($mimeType, $allowedMimes)) {
                        $destination = $baseUploadPath . $originalName; // overwrites by default
                        $dbFilePath = '/project/uploads/' . $classNameSafe . '/' . $subjectNameSafe . '/' . $lessonNameSafe . '/' . $originalName;
                        
                        if (move_uploaded_file($tmpName, $destination)) {
                            // Check if entry already exists
                            $check = $pdo->prepare("SELECT id FROM notes WHERE lesson_id = ? AND file_name = ?");
                            $check->execute([$lesson_id, $originalName]);
                            $existing = $check->fetch();
                            
                            if ($existing) {
                                // Update time and user who overwrote it
                                $update = $pdo->prepare("UPDATE notes SET uploaded_by = ?, uploaded_at = CURRENT_TIMESTAMP WHERE id = ?");
                                $update->execute([$user_id, $existing['id']]);
                            } else {
                                // Insert new
                                $insert = $pdo->prepare("INSERT INTO notes (lesson_id, uploaded_by, file_name, file_path) VALUES (?, ?, ?, ?)");
                                $insert->execute([$lesson_id, $user_id, $originalName, $dbFilePath]);
                            }
                            $successCount++;
                        } else {
                            $errorMsgs[] = "Failed to move file $originalName.";
                        }
                    } else {
                        $errorMsgs[] = "Invalid format for $originalName. Ony PDF, JPG, PNG allowed.";
                    }
                }
            }
            
            if ($successCount > 0) {
                $msg .= "<div class='alert alert-success'>Successfully uploaded $successCount file(s).</div>";
            }
            foreach ($errorMsgs as $err) {
                $msg .= "<div class='alert alert-error'>$err</div>";
            }
        } else {
            $msg = "<div class='alert alert-error'>Invalid Lesson Selected.</div>";
        }
    } else {
        $msg = "<div class='alert alert-error'>Please select files and a lesson.</div>";
    }
}

// Fetch available lessons for dropdown
$stmt = $pdo->prepare("
    SELECT l.id, l.name as lesson_name, s.name as subject_name 
    FROM lessons l 
    JOIN subjects s ON l.subject_id = s.id 
    WHERE s.class_id = ? 
    ORDER BY s.name, l.name
");
$stmt->execute([$class_id]);
$lessonOptions = $stmt->fetchAll();

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <h2>Upload Notes</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Upload multiple files (PDF, JPG, PNG). Same filename will overwrite existing ones.</p>
    
    <?php echo $msg; ?>

    <div class="glass-card" style="max-width: 600px;">
        <form method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="lesson">Target Lesson</label>
                <select name="lesson_id" id="lesson" required>
                    <option value="">-- Select Subject & Lesson --</option>
                    <?php 
                    $currentSubject = '';
                    foreach($lessonOptions as $opt): 
                        if ($currentSubject !== $opt['subject_name']) {
                            if ($currentSubject !== '') echo "</optgroup>";
                            $currentSubject = $opt['subject_name'];
                            echo "<optgroup label='" . htmlspecialchars($currentSubject) . "'>";
                        }
                    ?>
                        <option value="<?php echo $opt['id']; ?>"><?php echo htmlspecialchars($opt['lesson_name']); ?></option>
                    <?php endforeach; 
                    if ($currentSubject !== '') echo "</optgroup>";
                    ?>
                </select>
            </div>
            
            <div class="form-group">
                <label for="files" style="cursor: pointer; padding: 2rem; border: 2px dashed var(--border-color); border-radius: 8px; text-align: center; display: block; background: rgba(0,0,0,0.2);">
                    <div style="font-size: 2rem; color: var(--primary); margin-bottom: 1rem;">📁</div>
                    <div style="font-weight: 500;">Click to browse files</div>
                    <div style="font-size: 0.85rem; color: var(--text-muted); margin-top: 0.5rem;">Accepts .pdf, .jpg, .png (Multiple Allowed)</div>
                </label>
                <input type="file" id="files" name="files[]" multiple accept=".pdf,.jpg,.jpeg,.png" required style="display: none;">
                <div id="file-list" style="margin-top: 1rem; font-size: 0.9rem; color: var(--success);"></div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-block">Upload Files</button>
        </form>
    </div>
</div>

<script>
document.getElementById('files').addEventListener('change', function(e) {
    const list = document.getElementById('file-list');
    list.innerHTML = '';
    for(let i = 0; i < this.files.length; i++) {
        list.innerHTML += '<div>📄 ' + this.files[i].name + '</div>';
    }
});
</script>

<?php require_once '../includes/footer.php'; ?>
