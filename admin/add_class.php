<?php include "../config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Class</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=Fraunces:ital,wght@0,300;0,600;1,300&display=swap" rel="stylesheet">
  <style>
    *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

    :root {
      --bg:       #0f0e0c;
      --surface:  #1a1916;
      --border:   #2e2c28;
      --accent:   #e8c97a;
      --accent2:  #c47b3e;
      --text:     #f0ece3;
      --muted:    #7a776e;
      --success:  #6dbd8a;
      --error:    #e07070;
    }

    body {
      background: var(--bg);
      color: var(--text);
      font-family: 'DM Mono', monospace;
      min-height: 100vh;
      display: grid;
      place-items: center;
      padding: 2rem;
    }

    .card {
      background: var(--surface);
      border: 1px solid var(--border);
      border-radius: 2px;
      width: 100%;
      max-width: 480px;
      overflow: hidden;
      box-shadow: 0 0 0 1px #000, 0 24px 60px rgba(0,0,0,.6);
      animation: rise .4s cubic-bezier(.16,1,.3,1) both;
    }

    @keyframes rise {
      from { opacity: 0; transform: translateY(16px); }
      to   { opacity: 1; transform: translateY(0); }
    }

    .card-header {
      padding: 2rem 2rem 1.5rem;
      border-bottom: 1px solid var(--border);
      display: flex;
      align-items: baseline;
      gap: 1rem;
    }

    .card-header h2 {
      font-family: 'Fraunces', serif;
      font-weight: 300;
      font-size: 1.75rem;
      letter-spacing: -.01em;
      color: var(--accent);
    }

    .card-header span {
      font-size: .7rem;
      color: var(--muted);
      letter-spacing: .1em;
      text-transform: uppercase;
    }

    .card-body { padding: 2rem; }

    .field {
      margin-bottom: 1.25rem;
    }

    label {
      display: block;
      font-size: .7rem;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: var(--muted);
      margin-bottom: .5rem;
    }

    input[type="text"] {
      width: 100%;
      background: var(--bg);
      border: 1px solid var(--border);
      border-radius: 2px;
      color: var(--text);
      font-family: 'DM Mono', monospace;
      font-size: .9rem;
      padding: .75rem 1rem;
      outline: none;
      transition: border-color .2s, box-shadow .2s;
    }

    input[type="text"]:focus {
      border-color: var(--accent);
      box-shadow: 0 0 0 3px rgba(232,201,122,.1);
    }

    input[type="text"]::placeholder { color: var(--muted); }

    button[type="submit"] {
      width: 100%;
      margin-top: .5rem;
      padding: .85rem 1rem;
      background: var(--accent);
      color: #0f0e0c;
      font-family: 'DM Mono', monospace;
      font-size: .8rem;
      font-weight: 500;
      letter-spacing: .1em;
      text-transform: uppercase;
      border: none;
      border-radius: 2px;
      cursor: pointer;
      transition: background .2s, transform .1s;
    }

    button[type="submit"]:hover  { background: #f0d98a; }
    button[type="submit"]:active { transform: scale(.98); }

    .alert {
      margin-top: 1.25rem;
      padding: .85rem 1rem;
      border-radius: 2px;
      font-size: .8rem;
      letter-spacing: .04em;
      display: flex;
      align-items: center;
      gap: .6rem;
      animation: rise .3s cubic-bezier(.16,1,.3,1) both;
    }

    .alert.success {
      background: rgba(109,189,138,.1);
      border: 1px solid rgba(109,189,138,.3);
      color: var(--success);
    }

    .alert.error {
      background: rgba(224,112,112,.1);
      border: 1px solid rgba(224,112,112,.3);
      color: var(--error);
    }

    .dot {
      width: 6px; height: 6px;
      border-radius: 50%;
      flex-shrink: 0;
    }
    .success .dot { background: var(--success); }
    .error   .dot { background: var(--error); }
  </style>
</head>
<body>
<?php
$message     = '';
$messageType = '';
$class_name  = '';
$grade       = '';

if (isset($_POST['save'])) {
    $class_name = trim($_POST['class_name'] ?? '');
    $grade      = trim($_POST['grade'] ?? '');

    if ($class_name === '' || $grade === '') {
        $message     = 'Both fields are required.';
        $messageType = 'error';
    } else {
        $stmt = $conn->prepare("INSERT INTO classes (class_name, grade) VALUES (?, ?)");
        if ($stmt) {
            $stmt->bind_param("ss", $class_name, $grade);
            if ($stmt->execute()) {
                $message     = 'Class added successfully.';
                $messageType = 'success';
                $class_name  = '';
                $grade       = '';
            } else {
                $message     = 'Database error. Please try again.';
                $messageType = 'error';
            }
            $stmt->close();
        } else {
            $message     = 'Query preparation failed.';
            $messageType = 'error';
        }
    }
}
?>
  <div class="card">
    <div class="card-header">
      <h2>Add Class</h2>
      <span>New Record</span>
    </div>
    <div class="card-body">
      <form method="POST" novalidate>
        <div class="field">
          <label for="class_name">Class Name</label>
          <input
            type="text"
            id="class_name"
            name="class_name"
            placeholder="e.g. Mathematics"
            value="<?= htmlspecialchars($class_name) ?>"
            required
          >
        </div>
        <div class="field">
          <label for="grade">Grade</label>
          <input
            type="text"
            id="grade"
            name="grade"
            placeholder="e.g. Grade 10"
            value="<?= htmlspecialchars($grade) ?>"
            required
          >
        </div>
        <button type="submit" name="save">Save Class</button>

        <?php if ($message): ?>
          <div class="alert <?= $messageType ?>">
            <span class="dot"></span>
            <?= htmlspecialchars($message) ?>
          </div>
        <?php endif; ?>
      </form>
    </div>
  </div>
</body>
</html>