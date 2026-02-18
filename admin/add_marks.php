<?php 
include "../config.php"; 
session_start();

// Generate CSRF token if not exists
if (empty($_SESSION['token'])) {
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['save'])) {
    // CSRF Validation
    if (!hash_equals($_SESSION['token'], $_POST['token'])) {
        die("CSRF token validation failed.");
    }

    $index    = trim($_POST['index']);
    $exam_id  = (int) $_POST['exam_id'];
    $marks    = filter_var($_POST['marks'], FILTER_VALIDATE_FLOAT);

    // 1. Validation Logic
    if ($marks === false || $marks < 0 || $marks > 100) {
        $message = "Please enter valid marks between 0 and 100.";
        $messageType = 'error';
    } else {
        // 2. Check student exists using Prepared Statement
        $stmt = $conn->prepare("SELECT id FROM students WHERE student_index = ?");
        $stmt->bind_param("s", $index);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 0) {
            $message = "Student index <strong>$index</strong> not found.";
            $messageType = 'error';
        } else {
            $student_id = $result->fetch_assoc()['id'];

            // 3. Check for duplicate using Prepared Statement
            $stmt = $conn->prepare("SELECT id FROM exam_marks WHERE student_id = ? AND exam_id = ?");
            $stmt->bind_param("ii", $student_id, $exam_id);
            $stmt->execute();
            
            if ($stmt->get_result()->num_rows > 0) {
                $message = "Marks already exist for this student in this exam.";
                $messageType = 'error';
            } else {
                // 4. Final Insert
                $stmt = $conn->prepare("INSERT INTO exam_marks (student_id, exam_id, marks) VALUES (?, ?, ?)");
                $stmt->bind_param("iid", $student_id, $exam_id, $marks);
                
                if ($stmt->execute()) {
                    $message = "✅ Marks saved successfully for <strong>" . htmlspecialchars($index) . "</strong>!";
                    $messageType = 'success';
                    // Clear inputs on success
                    $_POST = array(); 
                } else {
                    $message = "Error: " . $conn->error;
                    $messageType = 'error';
                }
            }
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../style.css">
    <title>Add Exam Marks</title>
</head>
<body>

<div class="card">
    <div class="card-header">
        <h2>Add Exam Marks</h2>
        <p>Assign student results to specific examination periods.</p>
    </div>

    <?php if ($message): ?>
        <div class="alert alert-<?= $messageType ?> animate-fade">
            <?= $message ?>
        </div>
    <?php endif; ?>

    <form method="POST" action="" onsubmit="return validateForm()">
        <input type="hidden" name="token" value="<?= $_SESSION['token'] ?>">

        <div class="form-grid">
            <div class="form-group">
                <label for="index">Student Index</label>
                <input 
                    type="text" 
                    id="index" 
                    name="index" 
                    placeholder="STU/XX/XXXX"
                    value="<?= htmlspecialchars($_POST['index'] ?? '') ?>" 
                    required
                >
            </div>

            <div class="form-group">
                <label for="exam_id">Target Exam</label>
                <select id="exam_id" name="exam_id" required>
                    <option value="" disabled selected>Choose exam...</option>
                    <?php
                    $ex = mysqli_query($conn, "SELECT id, exam_name FROM exams ORDER BY id DESC");
                    while ($e = mysqli_fetch_assoc($ex)):
                        $sel = (isset($_POST['exam_id']) && $_POST['exam_id'] == $e['id']) ? 'selected' : '';
                    ?>
                        <option value="<?= $e['id'] ?>" <?= $sel ?>><?= htmlspecialchars($e['exam_name']) ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="form-group">
                <label for="marks">Marks Achieved (0-100)</label>
                <div class="input-wrapper">
                    <input 
                        type="number" 
                        id="marks" 
                        name="marks" 
                        step="0.01" 
                        min="0" 
                        max="100"
                        value="<?= htmlspecialchars($_POST['marks'] ?? '') ?>"
                        required
                    >
                    <span class="suffix">%</span>
                </div>
            </div>
        </div>

        <div class="form-actions">
            <button type="submit" name="save" class="btn-primary">
                <span>Save Record</span>
            </button>
            <button type="reset" class="btn-secondary">Clear</button>
        </div>
    </form>
</div>

<style>
:root {
    --primary: #4f46e5;
    --primary-hover: #4338ca;
    --bg-body: #f9fafb;
    --text-main: #1f2937;
    --success: #10b981;
    --error: #ef4444;
}

body { background: var(--bg-body); font-family: 'Inter', sans-serif; color: var(--text-main); }

.card {
    max-width: 600px;
    margin: 40px auto;
    background: white;
    padding: 32px;
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1), 0 2px 4px -1px rgba(0,0,0,0.06);
}

.card-header { margin-bottom: 24px; border-bottom: 1px solid #f3f4f6; padding-bottom: 16px; }
.card-header h2 { margin: 0; font-size: 1.5rem; color: #111827; }
.card-header p { color: #6b7280; margin: 4px 0 0; font-size: 0.9rem; }

.form-grid { display: flex; flex-direction: column; gap: 20px; }

.form-group label { display: block; font-weight: 500; margin-bottom: 6px; font-size: 0.875rem; }

input, select {
    width: 100%;
    padding: 10px 12px;
    border: 1px solid #d1d5db;
    border-radius: 8px;
    font-size: 1rem;
    box-sizing: border-box;
}

input:focus { outline: 2px solid #e0e7ff; border-color: var(--primary); }

.input-wrapper { position: relative; }
.suffix { position: absolute; right: 12px; top: 50%; transform: translateY(-50%); color: #9ca3af; }

.alert { 
    padding: 1rem; 
    border-radius: 8px; 
    margin-bottom: 20px; 
    font-size: 0.9rem; 
    border-left: 4px solid transparent;
}
.alert-success { background: #ecfdf5; color: #065f46; border-left-color: var(--success); }
.alert-error { background: #fef2f2; color: #991b1b; border-left-color: var(--error); }

.form-actions { margin-top: 32px; display: flex; gap: 12px; }

.btn-primary { 
    background: var(--primary); color: white; border: none; 
    padding: 12px 24px; border-radius: 8px; cursor: pointer; 
    font-weight: 600; flex: 2; transition: 0.2s;
}
.btn-primary:hover { background: var(--primary-hover); }

.btn-secondary { 
    background: #f3f4f6; color: #4b5563; border: none;
    padding: 12px 24px; border-radius: 8px; cursor: pointer; flex: 1;
}

.animate-fade { animation: fadeIn 0.4s ease-in; }
@keyframes fadeIn { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
</style>

<script>
function validateForm() {
    const marks = document.getElementById('marks').value;
    if (marks < 0 || marks > 100) {
        alert("Wait! Marks must be between 0 and 100.");
        return false;
    }
    return true;
}
</script>

</body>
</html>