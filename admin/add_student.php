<?php
// ─── Database connection ──────────────────────────────────────────────────────
include "../config.php";

// ─── Handle form submission ───────────────────────────────────────────────────
$success_msg = '';
$error_msg   = '';

if (isset($_POST['save'])) {

    // Sanitize inputs
    $name     = trim(mysqli_real_escape_string($conn, $_POST['name']));
    $address  = trim(mysqli_real_escape_string($conn, $_POST['address']));
    $school   = trim(mysqli_real_escape_string($conn, $_POST['school']));
    $mobile   = trim(mysqli_real_escape_string($conn, $_POST['mobile']));
    $class_id = (int) $_POST['class_id'];

    // Validate mobile (digits only, 7–15 chars)
    if (!preg_match('/^\d{7,15}$/', $mobile)) {
        $error_msg = 'Please enter a valid mobile number (7–15 digits).';
    } elseif ($class_id <= 0) {
        $error_msg = 'Please select a valid class.';
    } else {
        // Generate unique index
        $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM students");
        $data   = mysqli_fetch_assoc($result);
        $next   = $data['total'] + 400;
        $index  = 'E' . $next;

        $insert = mysqli_query($conn,
            "INSERT INTO students (student_index, name, address, school, mobile, class_id)
             VALUES ('$index', '$name', '$address', '$school', '$mobile', '$class_id')"
        );

        if ($insert) {
            $success_msg = $index;   // pass index to JS for the toast
        } else {
            $error_msg = 'Database error: ' . mysqli_error($conn);
        }
    }
}

// ─── Fetch classes for dropdown ───────────────────────────────────────────────
$classes = mysqli_query($conn, "SELECT * FROM classes ORDER BY class_name ASC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Add Student</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=DM+Serif+Display:ital@0;1&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">

<style>
/* ── Reset & tokens ─────────────────────────────────────────────────── */
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

:root {
  --ink:      #0f1117;
  --ink-2:    #3a3d4a;
  --muted:    #8b8f9e;
  --border:   #e2e4eb;
  --surface:  #f7f8fc;
  --card:     #ffffff;
  --accent:   #2563eb;
  --accent-h: #1d4ed8;
  --accent-l: #eff4ff;
  --success:  #16a34a;
  --danger:   #dc2626;
  --radius:   14px;
  --shadow:   0 4px 24px rgba(15,17,23,.08);
  --trans:    .22s cubic-bezier(.4,0,.2,1);
}

body {
  font-family: 'DM Sans', sans-serif;
  background: var(--surface);
  min-height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
  padding: 2rem 1rem;
  color: var(--ink);
}

/* decorative blobs */
body::before, body::after {
  content: '';
  position: fixed;
  border-radius: 50%;
  filter: blur(80px);
  opacity: .18;
  pointer-events: none;
  z-index: 0;
}
body::before {
  width: 500px; height: 500px;
  background: radial-gradient(circle, #6ea8fe, #2563eb);
  top: -120px; right: -100px;
}
body::after {
  width: 400px; height: 400px;
  background: radial-gradient(circle, #a5f3fc, #0891b2);
  bottom: -100px; left: -80px;
}

/* ── Card ───────────────────────────────────────────────────────────── */
.card {
  position: relative;
  z-index: 1;
  background: var(--card);
  border-radius: calc(var(--radius) * 1.5);
  box-shadow: var(--shadow);
  width: 100%;
  max-width: 560px;
  overflow: hidden;
  animation: slideUp .5s cubic-bezier(.22,1,.36,1) both;
}

@keyframes slideUp {
  from { opacity: 0; transform: translateY(28px); }
  to   { opacity: 1; transform: translateY(0);    }
}

/* ── Header stripe ──────────────────────────────────────────────────── */
.card-header {
  background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 60%, #3b82f6 100%);
  padding: 2rem 2.2rem 1.6rem;
  position: relative;
  overflow: hidden;
}
.card-header::after {
  content: '';
  position: absolute;
  width: 220px; height: 220px;
  border-radius: 50%;
  border: 48px solid rgba(255,255,255,.08);
  bottom: -80px; right: -60px;
}
.header-icon {
  width: 44px; height: 44px;
  background: rgba(255,255,255,.15);
  border-radius: 12px;
  display: flex; align-items: center; justify-content: center;
  margin-bottom: .85rem;
  backdrop-filter: blur(6px);
}
.header-icon svg { width: 22px; height: 22px; stroke: #fff; }
.card-header h2 {
  font-family: 'DM Serif Display', serif;
  font-size: 1.7rem;
  color: #fff;
  letter-spacing: -.02em;
  line-height: 1.2;
}
.card-header p {
  font-size: .85rem;
  color: rgba(255,255,255,.7);
  margin-top: .3rem;
}

/* ── Body ───────────────────────────────────────────────────────────── */
.card-body { padding: 2rem 2.2rem 2.2rem; }

/* ── Field groups ───────────────────────────────────────────────────── */
.field-grid {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 1rem;
}

.field { display: flex; flex-direction: column; gap: .45rem; }
.field.full { grid-column: 1 / -1; }

label {
  font-size: .78rem;
  font-weight: 600;
  letter-spacing: .06em;
  text-transform: uppercase;
  color: var(--ink-2);
}

.input-wrap { position: relative; }
.input-wrap svg {
  position: absolute;
  left: .9rem; top: 50%; transform: translateY(-50%);
  width: 16px; height: 16px;
  stroke: var(--muted);
  pointer-events: none;
  transition: stroke var(--trans);
}

input, select {
  width: 100%;
  padding: .7rem .9rem .7rem 2.5rem;
  border: 1.5px solid var(--border);
  border-radius: var(--radius);
  font-family: inherit;
  font-size: .92rem;
  color: var(--ink);
  background: var(--surface);
  transition: border-color var(--trans), box-shadow var(--trans), background var(--trans);
  outline: none;
  appearance: none;
}

input::placeholder { color: var(--muted); }

input:focus, select:focus {
  border-color: var(--accent);
  background: #fff;
  box-shadow: 0 0 0 3px rgba(37,99,235,.12);
}
input:focus + svg, select:focus + svg { stroke: var(--accent); }
.input-wrap:focus-within svg { stroke: var(--accent); }

/* custom select arrow */
.select-wrap::after {
  content: '';
  position: absolute;
  right: .9rem; top: 50%; transform: translateY(-50%);
  width: 0; height: 0;
  border-left: 5px solid transparent;
  border-right: 5px solid transparent;
  border-top: 6px solid var(--muted);
  pointer-events: none;
}

/* ── Divider ────────────────────────────────────────────────────────── */
.divider {
  height: 1px;
  background: var(--border);
  margin: 1.5rem 0;
}

/* ── Submit button ──────────────────────────────────────────────────── */
.btn-submit {
  width: 100%;
  padding: .85rem;
  background: var(--accent);
  color: #fff;
  border: none;
  border-radius: var(--radius);
  font-family: inherit;
  font-size: 1rem;
  font-weight: 600;
  letter-spacing: .02em;
  cursor: pointer;
  display: flex; align-items: center; justify-content: center; gap: .55rem;
  transition: background var(--trans), transform var(--trans), box-shadow var(--trans);
  box-shadow: 0 4px 14px rgba(37,99,235,.35);
}
.btn-submit:hover  { background: var(--accent-h); transform: translateY(-1px); box-shadow: 0 6px 20px rgba(37,99,235,.4); }
.btn-submit:active { transform: translateY(0); }
.btn-submit svg    { width: 18px; height: 18px; stroke: #fff; }

/* ── Alert inline ───────────────────────────────────────────────────── */
.alert {
  border-radius: var(--radius);
  padding: .8rem 1rem;
  font-size: .88rem;
  font-weight: 500;
  display: flex; align-items: flex-start; gap: .6rem;
  animation: fadeIn .3s ease both;
  margin-bottom: 1.2rem;
}
.alert svg { width: 18px; height: 18px; flex-shrink: 0; margin-top: 1px; }
.alert-error   { background: #fef2f2; color: var(--danger);  border: 1px solid #fecaca; }
.alert-error svg { stroke: var(--danger); }

/* ── Success index banner ───────────────────────────────────────────── */
.index-banner {
  background: linear-gradient(135deg, #f0fdf4, #dcfce7);
  border: 1.5px solid #86efac;
  border-radius: var(--radius);
  padding: 1.1rem 1.2rem;
  display: flex;
  align-items: center;
  gap: 1rem;
  margin-bottom: 1.4rem;
  animation: fadeIn .4s ease both;
}
.index-banner-icon {
  width: 42px; height: 42px;
  background: var(--success);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
  box-shadow: 0 4px 12px rgba(22,163,74,.3);
}
.index-banner-icon svg { width: 20px; height: 20px; stroke: #fff; stroke-width: 2.5; }
.index-banner-text { flex: 1; }
.index-banner-label {
  font-size: .75rem;
  font-weight: 700;
  letter-spacing: .07em;
  text-transform: uppercase;
  color: #15803d;
  margin-bottom: .25rem;
}
.index-banner-value {
  font-family: 'DM Serif Display', serif;
  font-size: 1.55rem;
  color: #14532d;
  letter-spacing: .04em;
  line-height: 1;
}
.index-banner-sub {
  font-size: .78rem;
  color: #16a34a;
  margin-top: .2rem;
}
.copy-btn {
  background: #fff;
  border: 1.5px solid #86efac;
  border-radius: 8px;
  padding: .4rem .75rem;
  font-family: inherit;
  font-size: .78rem;
  font-weight: 600;
  color: #15803d;
  cursor: pointer;
  display: flex; align-items: center; gap: .35rem;
  transition: background var(--trans), transform var(--trans);
  flex-shrink: 0;
}
.copy-btn:hover { background: #dcfce7; transform: translateY(-1px); }
.copy-btn svg   { width: 13px; height: 13px; stroke: #15803d; }

/* ── Toast ──────────────────────────────────────────────────────────── */
.toast {
  position: fixed;
  bottom: 2rem; right: 2rem;
  background: var(--ink);
  color: #fff;
  border-radius: var(--radius);
  padding: 1rem 1.4rem;
  display: flex; align-items: center; gap: .75rem;
  box-shadow: 0 8px 30px rgba(0,0,0,.22);
  z-index: 999;
  animation: toastIn .4s cubic-bezier(.22,1,.36,1) both;
  max-width: 320px;
}
.toast.hide { animation: toastOut .35s ease forwards; }

.toast-icon {
  width: 36px; height: 36px;
  background: var(--success);
  border-radius: 50%;
  display: flex; align-items: center; justify-content: center;
  flex-shrink: 0;
}
.toast-icon svg { width: 18px; height: 18px; stroke: #fff; }
.toast-title { font-weight: 700; font-size: .95rem; }
.toast-sub   { font-size: .8rem; color: rgba(255,255,255,.65); margin-top: .15rem; }

@keyframes toastIn  { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
@keyframes toastOut { to   { opacity:0; transform:translateY(20px); } }
@keyframes fadeIn   { from { opacity:0; } to { opacity:1; } }

/* ── Responsive ─────────────────────────────────────────────────────── */
@media (max-width: 480px) {
  .field-grid { grid-template-columns: 1fr; }
  .card-body, .card-header { padding-left: 1.4rem; padding-right: 1.4rem; }
}
</style>
</head>
<body>

<!-- ═══ Toast (PHP-driven) ════════════════════════════════════════════════ -->
<?php if ($success_msg): ?>
<div class="toast" id="toast">
  <div class="toast-icon">
    <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <polyline points="20 6 9 17 4 12"/>
    </svg>
  </div>
  <div>
    <div class="toast-title">Student Added!</div>
    <div class="toast-sub">Index: <strong><?= htmlspecialchars($success_msg) ?></strong></div>
  </div>
</div>
<?php endif; ?>

<!-- ═══ Card ══════════════════════════════════════════════════════════════ -->
<div class="card">

  <!-- Header -->
  <div class="card-header">
    <div class="header-icon">
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/>
        <path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/>
      </svg>
    </div>
    <h2>Add Student</h2>
    <p>Fill in the details below to register a new student.</p>
  </div>

  <!-- Body -->
  <div class="card-body">

    <?php if ($error_msg): ?>
    <div class="alert alert-error">
      <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
      </svg>
      <?= htmlspecialchars($error_msg) ?>
    </div>
    <?php endif; ?>

    <?php if ($success_msg): ?>
    <div class="index-banner">
      <div class="index-banner-icon">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
          <polyline points="20 6 9 17 4 12"/>
        </svg>
      </div>
      <div class="index-banner-text">
        <div class="index-banner-label">Student Registered Successfully</div>
        <div class="index-banner-value" id="indexVal"><?= htmlspecialchars($success_msg) ?></div>
        <div class="index-banner-sub">Keep this index number for future reference.</div>
      </div>
      <button type="button" class="copy-btn" onclick="copyIndex()">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
          <rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/>
        </svg>
        Copy
      </button>
    </div>
    <?php endif; ?>

    <form method="POST" novalidate>

      <div class="field-grid">

        <!-- Name -->
        <div class="field">
          <label for="name">Full Name</label>
          <div class="input-wrap">
            <input type="text" id="name" name="name" placeholder="e.g. John Silva" required
                   value="<?= $error_msg ? htmlspecialchars($_POST['name'] ?? '') : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
            </svg>
          </div>
        </div>

        <!-- Mobile -->
        <div class="field">
          <label for="mobile">Mobile</label>
          <div class="input-wrap">
            <input type="tel" id="mobile" name="mobile" placeholder="e.g. 0712345678" required
                   pattern="\d{7,15}" value="<?= $error_msg ? htmlspecialchars($_POST['mobile'] ?? '') : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <rect x="5" y="2" width="14" height="20" rx="2"/><line x1="12" y1="18" x2="12.01" y2="18"/>
            </svg>
          </div>
        </div>

        <!-- School -->
        <div class="field full">
          <label for="school">School</label>
          <div class="input-wrap">
            <input type="text" id="school" name="school" placeholder="e.g. Royal College" required
                   value="<?= $error_msg ? htmlspecialchars($_POST['school'] ?? '') : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 9l9-7 9 7v11a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/><polyline points="9 22 9 12 15 12 15 22"/>
            </svg>
          </div>
        </div>

        <!-- Address -->
        <div class="field full">
          <label for="address">Address</label>
          <div class="input-wrap">
            <input type="text" id="address" name="address" placeholder="e.g. 12 Main St, Colombo" required
                   value="<?= $error_msg ? htmlspecialchars($_POST['address'] ?? '') : '' ?>">
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M21 10c0 7-9 13-9 13S3 17 3 10a9 9 0 1 1 18 0z"/><circle cx="12" cy="10" r="3"/>
            </svg>
          </div>
        </div>

        <!-- Class -->
        <div class="field full">
          <label for="class_id">Class</label>
          <div class="input-wrap select-wrap">
            <select id="class_id" name="class_id" required>
              <option value="" disabled selected>Select a class…</option>
              <?php
              if ($classes && mysqli_num_rows($classes) > 0):
                while ($c = mysqli_fetch_assoc($classes)):
                  $sel = ($error_msg && isset($_POST['class_id']) && $_POST['class_id'] == $c['id']) ? 'selected' : '';
              ?>
              <option value="<?= (int)$c['id'] ?>" <?= $sel ?>><?= htmlspecialchars($c['class_name']) ?></option>
              <?php endwhile; else: ?>
              <option disabled>No classes found</option>
              <?php endif; ?>
            </select>
            <svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>
            </svg>
          </div>
        </div>

      </div><!-- /.field-grid -->

      <div class="divider"></div>

      <button type="submit" name="save" class="btn-submit">
        <svg viewBox="0 0 24 24" fill="none" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
          <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"/><polyline points="17 21 17 13 7 13 7 21"/><polyline points="7 3 7 8 15 8"/>
        </svg>
        Save Student
      </button>

    </form>
  </div>
</div>

<!-- ═══ JS: toast auto-dismiss & client-side validation ══════════════════ -->
<script>
// Auto-dismiss success toast
const toast = document.getElementById('toast');
if (toast) {
  setTimeout(() => {
    toast.classList.add('hide');
    setTimeout(() => toast.remove(), 400);
  }, 4000);
}

// Copy index to clipboard
function copyIndex() {
  const val = document.getElementById('indexVal')?.innerText;
  if (!val) return;
  navigator.clipboard.writeText(val).then(() => {
    const btn = document.querySelector('.copy-btn');
    btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Copied!`;
    setTimeout(() => {
      btn.innerHTML = `<svg viewBox="0 0 24 24" fill="none" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2h9a2 2 0 0 1 2 2v1"/></svg> Copy`;
    }, 2000);
  });
}

// Auto-clear form after successful save
<?php if ($success_msg): ?>
(function () {
  const form = document.querySelector('form');
  if (!form) return;

  // Clear all text/tel inputs
  form.querySelectorAll('input').forEach(el => {
    el.value = '';
    el.style.borderColor = '';
  });

  // Reset select to first disabled placeholder option
  form.querySelectorAll('select').forEach(sel => {
    sel.selectedIndex = 0;
    sel.style.borderColor = '';
  });
})();
<?php endif; ?>

// Lightweight client-side validation feedback
document.querySelector('form').addEventListener('submit', function (e) {
  let ok = true;
  this.querySelectorAll('[required]').forEach(el => {
    el.style.borderColor = '';
    if (!el.value.trim()) {
      el.style.borderColor = 'var(--danger)';
      el.focus();
      ok = false;
    }
  });
  if (!ok) e.preventDefault();
});
</script>

</body>
</html>