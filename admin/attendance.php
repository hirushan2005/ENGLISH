<?php
session_start();
include "../config.php";

// CSRF token generation
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

function validateCsrf($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

$success = false;
$error = '';
$students = [];
$selected_class_id = null;
$selected_class_name = '';

// Fetch classes
$classes = [];
$c = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name");
while ($row = mysqli_fetch_assoc($c)) {
    $classes[] = $row;
}

// View students
if (isset($_POST['view']) && !empty($_POST['class_id'])) {
    $selected_class_id = (int)$_POST['class_id'];
    foreach ($classes as $cls) {
        if ($cls['id'] == $selected_class_id) {
            $selected_class_name = htmlspecialchars($cls['class_name']);
        }
    }
    $stmt = mysqli_prepare($conn, "SELECT * FROM students WHERE class_id = ? ORDER BY name");
    mysqli_stmt_bind_param($stmt, "i", $selected_class_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while ($s = mysqli_fetch_assoc($result)) {
        $students[] = $s;
    }
}

// Save attendance
if (isset($_POST['save'])) {
    if (!validateCsrf($_POST['csrf_token'] ?? '')) {
        $error = 'Invalid request. Please try again.';
    } elseif (!empty($_POST['status']) && is_array($_POST['status'])) {
        $date = date("Y-m-d");
        $stmt = mysqli_prepare($conn, "INSERT INTO attendance (student_id, date, status) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status=VALUES(status)");
        $saved = 0;
        foreach ($_POST['status'] as $student_id => $status) {
            $student_id = (int)$student_id;
            $status = in_array($status, ['Present', 'Absent', 'Late']) ? $status : 'Absent';
            mysqli_stmt_bind_param($stmt, "iss", $student_id, $date, $status);
            mysqli_stmt_execute($stmt);
            $saved++;
        }
        $success = true;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Mark Attendance</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --bg: #0d0f14;
    --surface: #13161e;
    --surface2: #1a1e2a;
    --border: #252a38;
    --accent: #5dfdcb;
    --accent2: #7b6ef6;
    --danger: #ff5f6d;
    --warn: #ffb86c;
    --text: #e8eaf0;
    --muted: #5c6480;
    --present: #5dfdcb;
    --absent: #ff5f6d;
    --late: #ffb86c;
  }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: 'DM Mono', monospace;
    min-height: 100vh;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: 2rem 1rem 4rem;
  }

  /* Background grid */
  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image:
      linear-gradient(rgba(93,253,203,.04) 1px, transparent 1px),
      linear-gradient(90deg, rgba(93,253,203,.04) 1px, transparent 1px);
    background-size: 40px 40px;
    pointer-events: none;
    z-index: 0;
  }

  .wrapper {
    position: relative;
    z-index: 1;
    width: 100%;
    max-width: 720px;
    animation: fadeUp .5s ease both;
  }

  @keyframes fadeUp {
    from { opacity: 0; transform: translateY(24px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  /* Header */
  .header {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 2.5rem;
  }

  .header-icon {
    width: 48px; height: 48px;
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    border-radius: 12px;
    display: flex; align-items: center; justify-content: center;
    font-size: 1.4rem;
    flex-shrink: 0;
  }

  .header h1 {
    font-family: 'Syne', sans-serif;
    font-size: 1.8rem;
    font-weight: 800;
    letter-spacing: -0.02em;
    line-height: 1.1;
  }

  .header p {
    color: var(--muted);
    font-size: .78rem;
    margin-top: 2px;
  }

  /* Card */
  .card {
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 1.75rem;
    margin-bottom: 1.25rem;
  }

  .card-label {
    font-family: 'Syne', sans-serif;
    font-size: .7rem;
    font-weight: 700;
    letter-spacing: .12em;
    text-transform: uppercase;
    color: var(--accent);
    margin-bottom: 1rem;
  }

  /* Select class row */
  .select-row {
    display: flex;
    gap: .75rem;
    align-items: center;
  }

  select {
    flex: 1;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 10px;
    color: var(--text);
    font-family: 'DM Mono', monospace;
    font-size: .88rem;
    padding: .7rem 1rem;
    cursor: pointer;
    transition: border-color .2s;
    appearance: none;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none'%3E%3Cpath d='M1 1l5 5 5-5' stroke='%235c6480' stroke-width='1.5' stroke-linecap='round'/%3E%3C/svg%3E");
    background-repeat: no-repeat;
    background-position: right 1rem center;
    padding-right: 2.5rem;
  }

  select:focus { outline: none; border-color: var(--accent); }
  select option { background: var(--surface2); }

  /* Buttons */
  .btn {
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: .82rem;
    letter-spacing: .04em;
    border: none;
    border-radius: 10px;
    padding: .7rem 1.4rem;
    cursor: pointer;
    transition: all .2s;
    white-space: nowrap;
  }

  .btn-primary {
    background: var(--accent);
    color: #0d0f14;
  }

  .btn-primary:hover {
    background: #4de8b8;
    transform: translateY(-1px);
    box-shadow: 0 6px 20px rgba(93,253,203,.25);
  }

  .btn-save {
    background: linear-gradient(135deg, var(--accent), var(--accent2));
    color: #0d0f14;
    width: 100%;
    padding: .9rem;
    font-size: .9rem;
    margin-top: 1.5rem;
    border-radius: 12px;
  }

  .btn-save:hover {
    opacity: .9;
    transform: translateY(-1px);
    box-shadow: 0 8px 24px rgba(93,253,203,.2);
  }

  /* Date pill */
  .date-pill {
    display: inline-flex;
    align-items: center;
    gap: .4rem;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: .3rem .9rem;
    font-size: .76rem;
    color: var(--muted);
    margin-bottom: 1.25rem;
  }

  /* Class heading */
  .class-heading {
    font-family: 'Syne', sans-serif;
    font-size: 1.3rem;
    font-weight: 800;
    margin-bottom: 1.25rem;
  }

  .class-heading span {
    color: var(--accent);
  }

  /* Student list */
  .student-list {
    display: flex;
    flex-direction: column;
    gap: .6rem;
  }

  .student-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: .9rem 1.1rem;
    transition: border-color .2s;
    animation: fadeUp .4s ease both;
  }

  .student-row:hover { border-color: #333a52; }

  .student-info {
    display: flex;
    align-items: center;
    gap: .85rem;
  }

  .avatar {
    width: 36px; height: 36px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent2), var(--accent));
    display: flex; align-items: center; justify-content: center;
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: .82rem;
    color: #0d0f14;
    flex-shrink: 0;
  }

  .student-name {
    font-size: .9rem;
    font-weight: 500;
    color: var(--text);
  }

  /* Status toggle */
  .status-group {
    display: flex;
    gap: .4rem;
  }

  .status-label {
    position: relative;
    cursor: pointer;
  }

  .status-label input[type="radio"] {
    position: absolute;
    opacity: 0;
    width: 0; height: 0;
  }

  .status-btn {
    display: block;
    padding: .3rem .8rem;
    border-radius: 7px;
    font-family: 'Syne', sans-serif;
    font-size: .72rem;
    font-weight: 700;
    letter-spacing: .06em;
    border: 1.5px solid var(--border);
    background: transparent;
    color: var(--muted);
    transition: all .15s;
    user-select: none;
  }

  .status-label input[value="Present"]:checked ~ .status-btn {
    border-color: var(--present);
    color: var(--present);
    background: rgba(93,253,203,.1);
  }

  .status-label input[value="Absent"]:checked ~ .status-btn {
    border-color: var(--absent);
    color: var(--absent);
    background: rgba(255,95,109,.1);
  }

  .status-label input[value="Late"]:checked ~ .status-btn {
    border-color: var(--warn);
    color: var(--warn);
    background: rgba(255,184,108,.1);
  }

  .status-btn:hover { border-color: #3a4060; color: var(--text); }

  /* Stats bar */
  .stats-bar {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
    padding: .9rem 1.1rem;
    background: var(--surface2);
    border-radius: 12px;
    border: 1px solid var(--border);
  }

  .stat { flex: 1; text-align: center; }

  .stat-num {
    font-family: 'Syne', sans-serif;
    font-size: 1.3rem;
    font-weight: 800;
  }

  .stat-num.p { color: var(--present); }
  .stat-num.a { color: var(--absent); }
  .stat-num.l { color: var(--warn); }

  .stat-label {
    font-size: .68rem;
    color: var(--muted);
    letter-spacing: .08em;
    text-transform: uppercase;
    margin-top: 2px;
  }

  /* Alert */
  .alert {
    border-radius: 12px;
    padding: 1rem 1.25rem;
    margin-bottom: 1.25rem;
    font-size: .85rem;
    display: flex;
    align-items: center;
    gap: .6rem;
    animation: fadeUp .3s ease both;
  }

  .alert-success {
    background: rgba(93,253,203,.08);
    border: 1px solid rgba(93,253,203,.3);
    color: var(--accent);
  }

  .alert-error {
    background: rgba(255,95,109,.08);
    border: 1px solid rgba(255,95,109,.3);
    color: var(--absent);
  }

  /* Counter badge */
  .count-badge {
    background: var(--surface2);
    border: 1px solid var(--border);
    border-radius: 999px;
    padding: .15rem .6rem;
    font-size: .75rem;
    color: var(--muted);
    margin-left: .5rem;
  }

  @media (max-width: 500px) {
    .select-row { flex-direction: column; }
    .btn { width: 100%; }
    .status-btn { padding: .3rem .55rem; font-size: .65rem; }
  }
</style>
</head>
<body>
<div class="wrapper">

  <div class="header">
    <div class="header-icon">📋</div>
    <div>
      <h1>Attendance</h1>
      <p>Mark & track daily student attendance</p>
    </div>
  </div>

  <?php if ($success): ?>
  <div class="alert alert-success">
    <span>✓</span> Attendance saved successfully for <?= date("F j, Y") ?>!
  </div>
  <?php elseif ($error): ?>
  <div class="alert alert-error">
    <span>✕</span> <?= htmlspecialchars($error) ?>
  </div>
  <?php endif; ?>

  <!-- Class Selector -->
  <div class="card">
    <div class="card-label">Select Class</div>
    <form method="POST">
      <div class="select-row">
        <select name="class_id" required>
          <option value="" disabled <?= !$selected_class_id ? 'selected' : '' ?>>Choose a class…</option>
          <?php foreach ($classes as $cls): ?>
            <option value="<?= (int)$cls['id'] ?>" <?= $selected_class_id == $cls['id'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($cls['class_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        <button type="submit" name="view" class="btn btn-primary">View →</button>
      </div>
    </form>
  </div>

  <!-- Student List -->
  <?php if (!empty($students)): ?>
  <div class="card">
    <div class="date-pill">
      📅 <?= date("l, F j Y") ?>
    </div>
    <div class="class-heading">
      Class: <span><?= $selected_class_name ?></span>
      <span class="count-badge"><?= count($students) ?> students</span>
    </div>

    <form method="POST" id="attendanceForm">
      <input type="hidden" name="class_id" value="<?= $selected_class_id ?>">
      <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

      <div class="student-list">
        <?php foreach ($students as $i => $s): ?>
        <?php $initials = strtoupper(implode('', array_map(fn($w) => $w[0], explode(' ', $s['name'])))); ?>
        <div class="student-row" style="animation-delay:<?= $i * 0.04 ?>s">
          <div class="student-info">
            <div class="avatar"><?= htmlspecialchars(substr($initials, 0, 2)) ?></div>
            <div class="student-name"><?= htmlspecialchars($s['name']) ?></div>
          </div>
          <div class="status-group">
            <label class="status-label">
              <input type="radio" name="status[<?= (int)$s['id'] ?>]" value="Present" checked>
              <span class="status-btn">P</span>
            </label>
            <label class="status-label">
              <input type="radio" name="status[<?= (int)$s['id'] ?>]" value="Late">
              <span class="status-btn">L</span>
            </label>
            <label class="status-label">
              <input type="radio" name="status[<?= (int)$s['id'] ?>]" value="Absent">
              <span class="status-btn">A</span>
            </label>
          </div>
        </div>
        <?php endforeach; ?>
      </div>

      <!-- Live stats -->
      <div class="stats-bar" id="statsBar">
        <div class="stat"><div class="stat-num p" id="cntP">—</div><div class="stat-label">Present</div></div>
        <div class="stat"><div class="stat-num l" id="cntL">—</div><div class="stat-label">Late</div></div>
        <div class="stat"><div class="stat-num a" id="cntA">—</div><div class="stat-label">Absent</div></div>
      </div>

      <button type="submit" name="save" class="btn btn-save">Save Attendance</button>
    </form>
  </div>
  <?php endif; ?>

</div>

<script>
(function(){
  const form = document.getElementById('attendanceForm');
  if (!form) return;

  function updateStats() {
    const radios = form.querySelectorAll('input[type="radio"]:checked');
    let p = 0, a = 0, l = 0;
    radios.forEach(r => {
      if (r.value === 'Present') p++;
      else if (r.value === 'Absent') a++;
      else if (r.value === 'Late') l++;
    });
    document.getElementById('cntP').textContent = p;
    document.getElementById('cntA').textContent = a;
    document.getElementById('cntL').textContent = l;
  }

  form.addEventListener('change', updateStats);
  updateStats();
})();
</script>
</body>
</html>