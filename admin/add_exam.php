<?php include "../config.php"; ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Exam</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
<style>
  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  :root {
    --ink: #0d0d0d;
    --paper: #f5f2eb;
    --accent: #c84b31;
    --accent2: #e8a838;
    --muted: #7a7670;
    --border: #d9d5cc;
    --card: #ffffff;
  }

  body {
    font-family: 'DM Sans', sans-serif;
    background: var(--paper);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 2rem;
    position: relative;
    overflow: hidden;
  }

  body::before {
    content: '';
    position: fixed;
    inset: 0;
    background-image: radial-gradient(circle at 20% 80%, rgba(200,75,49,0.08) 0%, transparent 50%),
                      radial-gradient(circle at 80% 20%, rgba(232,168,56,0.10) 0%, transparent 50%);
    pointer-events: none;
  }

  /* Decorative background text */
  body::after {
    content: 'EXAM';
    position: fixed;
    bottom: -2rem;
    right: -1rem;
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 18vw;
    color: rgba(13,13,13,0.04);
    pointer-events: none;
    line-height: 1;
    user-select: none;
  }

  .card {
    background: var(--card);
    border-radius: 2px;
    box-shadow: 8px 8px 0 var(--ink);
    border: 1.5px solid var(--ink);
    width: 100%;
    max-width: 460px;
    overflow: hidden;
    animation: slideUp 0.5s cubic-bezier(0.16, 1, 0.3, 1) both;
  }

  @keyframes slideUp {
    from { opacity: 0; transform: translateY(30px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  .card-header {
    background: var(--ink);
    padding: 2rem 2.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
  }

  .header-icon {
    width: 42px;
    height: 42px;
    background: var(--accent);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    flex-shrink: 0;
  }

  .header-icon svg { width: 20px; height: 20px; fill: white; }

  .card-header h2 {
    font-family: 'Syne', sans-serif;
    font-weight: 800;
    font-size: 1.5rem;
    color: white;
    letter-spacing: -0.02em;
    line-height: 1.1;
  }

  .card-header p {
    color: rgba(255,255,255,0.5);
    font-size: 0.8rem;
    font-weight: 300;
    margin-top: 0.2rem;
  }

  .card-body {
    padding: 2.5rem;
  }

  .field {
    margin-bottom: 1.5rem;
    animation: fadeIn 0.4s ease both;
  }

  .field:nth-child(1) { animation-delay: 0.1s; }
  .field:nth-child(2) { animation-delay: 0.18s; }

  @keyframes fadeIn {
    from { opacity: 0; transform: translateY(12px); }
    to   { opacity: 1; transform: translateY(0); }
  }

  label {
    display: block;
    font-size: 0.72rem;
    font-weight: 500;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: var(--muted);
    margin-bottom: 0.5rem;
  }

  input[type="text"],
  input[type="date"] {
    width: 100%;
    padding: 0.85rem 1rem;
    border: 1.5px solid var(--border);
    border-radius: 2px;
    background: var(--paper);
    font-family: 'DM Sans', sans-serif;
    font-size: 0.95rem;
    color: var(--ink);
    transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    outline: none;
    -webkit-appearance: none;
  }

  input[type="text"]:focus,
  input[type="date"]:focus {
    border-color: var(--ink);
    background: white;
    box-shadow: 3px 3px 0 var(--ink);
  }

  input::placeholder { color: #bbb9b4; }

  .btn {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 0.6rem;
    width: 100%;
    padding: 1rem;
    background: var(--accent);
    color: white;
    font-family: 'Syne', sans-serif;
    font-weight: 700;
    font-size: 1rem;
    letter-spacing: 0.04em;
    text-transform: uppercase;
    border: 1.5px solid var(--ink);
    border-radius: 2px;
    cursor: pointer;
    transition: transform 0.15s, box-shadow 0.15s, background 0.15s;
    box-shadow: 4px 4px 0 var(--ink);
    margin-top: 0.5rem;
    animation: fadeIn 0.4s 0.26s ease both;
  }

  .btn:hover {
    transform: translate(-2px, -2px);
    box-shadow: 6px 6px 0 var(--ink);
    background: #b53e27;
  }

  .btn:active {
    transform: translate(2px, 2px);
    box-shadow: 2px 2px 0 var(--ink);
  }

  .btn svg { width: 18px; height: 18px; fill: white; }

  .alert {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    background: #edf7ed;
    border: 1.5px solid #4caf50;
    border-left: 4px solid #4caf50;
    border-radius: 2px;
    padding: 0.9rem 1rem;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    color: #2e7d32;
    font-weight: 500;
    animation: fadeIn 0.3s ease both;
  }

  .alert svg { width: 18px; height: 18px; fill: #4caf50; flex-shrink: 0; }

  .divider {
    height: 1px;
    background: var(--border);
    margin: 1.5rem 0;
  }
</style>
</head>
<body>

<div class="card">
  <div class="card-header">
    <div class="header-icon">
      <svg viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zm-1 7V3.5L18.5 9H13zM8 13h8v1.5H8V13zm0 3h8v1.5H8V16zm0-6h5v1.5H8V10z"/></svg>
    </div>
    <div>
      <h2>Add Exam</h2>
      <p>Schedule a new examination</p>
    </div>
  </div>

  <div class="card-body">
    <?php if(isset($_POST['save'])): ?>
      <?php
        $exam_name = mysqli_real_escape_string($conn, $_POST['exam_name']);
        $exam_date = mysqli_real_escape_string($conn, $_POST['exam_date']);
        mysqli_query($conn,"INSERT INTO exams(exam_name,exam_date) VALUES('$exam_name','$exam_date')");
      ?>
      <div class="alert">
        <svg viewBox="0 0 24 24"><path d="M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm-2 14.5l-4-4 1.41-1.41L10 13.67l6.59-6.59L18 8.5l-8 8z"/></svg>
        Exam added successfully!
      </div>
      <div class="divider"></div>
    <?php endif; ?>

    <form method="POST">
      <div class="field">
        <label for="exam_name">Exam Name</label>
        <input type="text" id="exam_name" name="exam_name" placeholder="e.g. Mathematics — Final Term" required>
      </div>

      <div class="field">
        <label for="exam_date">Exam Date</label>
        <input type="date" id="exam_date" name="exam_date" required>
      </div>

      <button type="submit" name="save" class="btn">
        <svg viewBox="0 0 24 24"><path d="M17 3H5a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14c1.1 0 2-.9 2-2V7l-4-4zm2 16H5V5h11.17L19 7.83V19zm-7-7c-1.66 0-3 1.34-3 3s1.34 3 3 3 3-1.34 3-3-1.34-3-3-3zM6 6h9v4H6z"/></svg>
        Save Exam
      </button>
    </form>
  </div>
</div>

</body>
</html>