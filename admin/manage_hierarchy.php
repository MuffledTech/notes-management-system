<?php
// admin/manage_hierarchy.php
require_once '../includes/db.php';
require_once '../includes/auth.php';

requireAdmin(); 

$msg = '';

// Handle forms
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    if ($action === 'add_class') {
        $name = trim($_POST['class_name'] ?? '');
        if ($name) {
            $stmt = $pdo->prepare("INSERT INTO classes (name) VALUES (?)");
            $stmt->execute([$name]);
            $msg = "<div class='alert alert-success'>Class added!</div>";
        }
    } elseif ($action === 'add_subject') {
        $name = trim($_POST['subject_name'] ?? '');
        $class_id = $_POST['class_id'] ?? '';
        if ($name && $class_id) {
            $stmt = $pdo->prepare("INSERT INTO subjects (class_id, name) VALUES (?, ?)");
            $stmt->execute([$class_id, $name]);
            $msg = "<div class='alert alert-success'>Subject added!</div>";
        }
    } elseif ($action === 'add_lesson') {
        $name = trim($_POST['lesson_name'] ?? '');
        $subject_id = $_POST['subject_id'] ?? '';
        if ($name && $subject_id) {
            $stmt = $pdo->prepare("INSERT INTO lessons (subject_id, name) VALUES (?, ?)");
            $stmt->execute([$subject_id, $name]);
            $msg = "<div class='alert alert-success'>Lesson added!</div>";
        }
    } elseif ($action === 'delete_class') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare("DELETE FROM classes WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "<div class='alert alert-success'>Class deleted!</div>";
    } elseif ($action === 'delete_subject') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare("DELETE FROM subjects WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "<div class='alert alert-success'>Subject deleted!</div>";
    } elseif ($action === 'delete_lesson') {
        $id = $_POST['id'] ?? '';
        $stmt = $pdo->prepare("DELETE FROM lessons WHERE id = ?");
        $stmt->execute([$id]);
        $msg = "<div class='alert alert-success'>Lesson deleted!</div>";
    }
}

// Fetch all classes
$classes = $pdo->query("SELECT * FROM classes ORDER BY name")->fetchAll();

require_once '../includes/header.php';
?>

<div class="animate-fade-in">
    <h2>Manage Structure</h2>
    <p style="color: var(--text-muted); margin-bottom: 2rem;">Setup Classes, Subjects, and Lessons.</p>
    
    <?php echo $msg; ?>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
        
        <!-- Add Class -->
        <div class="glass-card">
            <h3>Add Class</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add_class">
                <div class="form-group">
                    <input type="text" name="class_name" placeholder="Class Name (e.g., Grade 10)" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Class</button>
            </form>
        </div>

        <!-- Add Subject -->
        <div class="glass-card">
            <h3>Add Subject</h3>
            <form method="POST">
                <input type="hidden" name="action" value="add_subject">
                <div class="form-group">
                    <select name="class_id" required>
                        <option value="">-- Select Class --</option>
                        <?php foreach($classes as $c): ?>
                            <option value="<?php echo $c['id']; ?>"><?php echo htmlspecialchars($c['name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <input type="text" name="subject_name" placeholder="Subject Name (e.g., Math)" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Subject</button>
            </form>
        </div>

        <!-- Add Lesson -->
        <div class="glass-card">
            <h3>Add Lesson</h3>
            <?php 
                $subjects = $pdo->query("
                    SELECT s.*, c.name as class_name 
                    FROM subjects s 
                    JOIN classes c ON s.class_id = c.id 
                    ORDER BY c.name, s.name
                ")->fetchAll();
            ?>
            <form method="POST">
                <input type="hidden" name="action" value="add_lesson">
                <div class="form-group">
                    <select name="subject_id" required>
                        <option value="">-- Select Subject --</option>
                        <?php foreach($subjects as $s): ?>
                            <option value="<?php echo $s['id']; ?>">
                                <?php echo htmlspecialchars($s['class_name'] . ' - ' . $s['name']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <input type="text" name="lesson_name" placeholder="Lesson Name (e.g., Algebra Basics)" required>
                </div>
                <button type="submit" class="btn btn-primary">Add Lesson</button>
            </form>
        </div>
    </div>

    <!-- Display Existing Structure -->
    <div class="glass-card" style="margin-top: 2rem;">
        <h3>Current Structure</h3>
        <div style="margin-top: 1rem;">
            <?php foreach($classes as $class): ?>
                <div style="background: rgba(255,255,255,0.02); padding: 1rem; border-radius: 8px; margin-bottom: 1rem; border-left: 4px solid var(--primary);">
                    <div class="flex-between">
                        <h4 style="margin: 0; color: #fff;"><?php echo htmlspecialchars($class['name']); ?></h4>
                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this class and all its subjects/lessons?');">
                            <input type="hidden" name="action" value="delete_class">
                            <input type="hidden" name="id" value="<?php echo $class['id']; ?>">
                            <button type="submit" class="btn btn-danger" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">Delete</button>
                        </form>
                    </div>

                    <?php 
                    $classSubjects = $pdo->prepare("SELECT * FROM subjects WHERE class_id = ? ORDER BY name");
                    $classSubjects->execute([$class['id']]);
                    foreach($classSubjects as $subject): 
                    ?>
                        <div style="margin-top: 1rem; margin-left: 2rem; padding: 1rem; background: rgba(0,0,0,0.2); border-left: 3px solid var(--secondary); border-radius: 4px;">
                            <div class="flex-between">
                                <span style="font-weight: 500;"><?php echo htmlspecialchars($subject['name']); ?></span>
                                <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this subject and all its lessons?');">
                                    <input type="hidden" name="action" value="delete_subject">
                                    <input type="hidden" name="id" value="<?php echo $subject['id']; ?>">
                                    <button type="submit" class="btn btn-danger" style="padding: 0.2rem 0.5rem; font-size: 0.7rem;">Delete</button>
                                </form>
                            </div>
                            
                            <div style="margin-top: 0.5rem; margin-left: 1.5rem; font-size: 0.9rem; color: var(--text-muted);">
                                <?php 
                                $lessons = $pdo->prepare("SELECT * FROM lessons WHERE subject_id = ? ORDER BY name");
                                $lessons->execute([$subject['id']]);
                                if ($lessons->rowCount() == 0) echo "<em>No lessons</em>";
                                foreach($lessons as $lesson):
                                ?>
                                    <div class="flex-between" style="padding: 0.3rem 0; border-bottom: 1px solid rgba(255,255,255,0.05);">
                                        <span><?php echo htmlspecialchars($lesson['name']); ?></span>
                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this lesson?');">
                                            <input type="hidden" name="action" value="delete_lesson">
                                            <input type="hidden" name="id" value="<?php echo $lesson['id']; ?>">
                                            <button type="submit" class="btn btn-danger" style="padding: 0.1rem 0.4rem; font-size: 0.7rem; background: transparent; border: 1px solid var(--danger); color: var(--danger);">X</button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endforeach; ?>
            
            <?php if(empty($classes)): ?>
                <p style="color: var(--text-muted);">No classes have been added yet.</p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
