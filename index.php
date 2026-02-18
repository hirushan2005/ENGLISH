<?php
include "config.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>English Class | S. Athuraliya</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,700;1,400&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --navy:    #0d1b2e;
            --navy-mid:#122340;
            --navy-lt: #1a3355;
            --gold:    #c9a84c;
            --gold-lt: #e4c87a;
            --cream:   #f5f0e8;
            --white:   #ffffff;
            --success: #34c97a;
            --danger:  #e85858;
            --text:    #e8e0d0;
            --muted:   #8a9bb5;
            --border:  rgba(201,168,76,0.18);
            --card-bg: rgba(18,35,64,0.9);
            --glow:    0 0 60px rgba(201,168,76,0.08);
        }

        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--navy);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        /* ─── Background mesh ─────────────────────────── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 80% 50% at 15% 10%, rgba(201,168,76,0.07) 0%, transparent 60%),
                radial-gradient(ellipse 60% 40% at 85% 90%, rgba(26,51,85,0.8) 0%, transparent 60%),
                radial-gradient(ellipse 100% 80% at 50% 50%, #0d1b2e 0%, #091525 100%);
            z-index: -2;
            pointer-events: none;
        }

        /* subtle grid overlay */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(rgba(201,168,76,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(201,168,76,0.03) 1px, transparent 1px);
            background-size: 60px 60px;
            z-index: -1;
            pointer-events: none;
        }

        /* ─── Layout ──────────────────────────────────── */
        .page-wrap {
            max-width: 960px;
            margin: 0 auto;
            padding: 40px 24px 80px;
        }

        /* ─── Header ──────────────────────────────────── */
        .site-header {
            text-align: center;
            padding: 60px 20px 50px;
            position: relative;
            animation: fadeDown 0.8s ease both;
        }

        .site-header .label {
            display: inline-block;
            font-size: 0.72rem;
            font-weight: 600;
            letter-spacing: 0.22em;
            text-transform: uppercase;
            color: var(--gold);
            border: 1px solid var(--border);
            padding: 5px 16px;
            border-radius: 30px;
            margin-bottom: 18px;
            background: rgba(201,168,76,0.06);
        }

        .site-header h1 {
            font-family: 'Playfair Display', serif;
            font-size: clamp(2.4rem, 6vw, 3.8rem);
            font-weight: 700;
            color: var(--white);
            line-height: 1.1;
            letter-spacing: -0.02em;
        }

        .site-header h1 em {
            font-style: italic;
            color: var(--gold);
        }

        .site-header .sub {
            margin-top: 14px;
            color: var(--muted);
            font-size: 1rem;
            font-weight: 300;
            letter-spacing: 0.03em;
        }

        .divider {
            width: 60px;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            margin: 20px auto 0;
        }

        /* ─── Search ──────────────────────────────────── */
        .search-section {
            animation: fadeUp 0.8s 0.15s ease both;
            margin-bottom: 40px;
        }

        .search-inner {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px 28px;
            box-shadow: var(--glow), 0 20px 40px rgba(0,0,0,0.35);
            display: flex;
            gap: 12px;
            align-items: center;
        }

        .search-icon-wrap {
            color: var(--gold);
            font-size: 1.1rem;
            flex-shrink: 0;
        }

        .search-inner input[type="text"] {
            flex: 1;
            background: transparent;
            border: none;
            outline: none;
            color: var(--white);
            font-family: 'DM Sans', sans-serif;
            font-size: 1rem;
            font-weight: 400;
        }

        .search-inner input::placeholder { color: var(--muted); }

        .search-sep {
            width: 1px;
            height: 28px;
            background: var(--border);
            flex-shrink: 0;
        }

        .btn-search {
            background: linear-gradient(135deg, var(--gold) 0%, #a8852a 100%);
            color: var(--navy);
            border: none;
            padding: 10px 24px;
            border-radius: 10px;
            cursor: pointer;
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            font-size: 0.9rem;
            letter-spacing: 0.03em;
            transition: transform 0.2s, box-shadow 0.2s;
            display: flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .btn-search:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(201,168,76,0.35);
        }

        .btn-search:active { transform: translateY(0); }

        /* ─── Student Card ────────────────────────────── */
        .student-card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--glow), 0 24px 50px rgba(0,0,0,0.4);
            margin-bottom: 32px;
            animation: fadeUp 0.6s ease both;
        }

        /* top accent bar */
        .card-accent {
            height: 4px;
            background: linear-gradient(90deg, var(--gold), var(--gold-lt), var(--gold));
        }

        .card-body { padding: 32px 36px; }

        /* profile row */
        .profile-row {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding-bottom: 28px;
            border-bottom: 1px solid var(--border);
            margin-bottom: 28px;
        }

        .avatar {
            width: 64px;
            height: 64px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--gold) 0%, #7a5a15 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            color: var(--navy);
            font-weight: 700;
            flex-shrink: 0;
            border: 2px solid rgba(201,168,76,0.3);
        }

        .profile-info h2 {
            font-family: 'Playfair Display', serif;
            font-size: 1.6rem;
            font-weight: 700;
            color: var(--white);
            letter-spacing: -0.01em;
        }

        .profile-index {
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--gold);
            margin-top: 4px;
        }

        .profile-meta {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 10px;
        }

        .meta-chip {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-size: 0.82rem;
            color: var(--muted);
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.08);
            padding: 4px 12px;
            border-radius: 20px;
        }

        .meta-chip i { color: var(--gold); font-size: 0.75rem; }

        /* stats row */
        .stats-row {
            display: flex;
            gap: 16px;
            margin-bottom: 32px;
            flex-wrap: wrap;
        }

        .stat-card {
            flex: 1;
            min-width: 140px;
            background: rgba(255,255,255,0.03);
            border: 1px solid rgba(255,255,255,0.07);
            border-radius: 12px;
            padding: 18px 20px;
            position: relative;
            overflow: hidden;
            transition: transform 0.25s, border-color 0.25s;
        }

        .stat-card:hover { transform: translateY(-2px); }

        .stat-card.present { border-left: 3px solid var(--success); }
        .stat-card.absent  { border-left: 3px solid var(--danger); }
        .stat-card.total   { border-left: 3px solid var(--gold); }

        .stat-card .st-label {
            font-size: 0.73rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.12em;
            color: var(--muted);
        }

        .stat-card .st-value {
            font-size: 2rem;
            font-weight: 700;
            line-height: 1.1;
            margin-top: 6px;
        }

        .stat-card.present .st-value { color: var(--success); }
        .stat-card.absent  .st-value { color: var(--danger); }
        .stat-card.total   .st-value { color: var(--gold); }

        /* attendance rate bar */
        .rate-bar-wrap { margin-top: 8px; }
        .rate-bar-bg {
            width: 100%;
            height: 5px;
            background: rgba(255,255,255,0.08);
            border-radius: 4px;
            overflow: hidden;
        }
        .rate-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, var(--success), #1f9e5a);
            border-radius: 4px;
            transition: width 1s cubic-bezier(.22,.68,0,1.2);
        }
        .rate-text {
            font-size: 0.72rem;
            color: var(--muted);
            margin-top: 4px;
        }

        /* grid tables */
        .data-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 24px;
        }

        .data-panel {}

        .panel-title {
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            color: var(--white);
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .panel-title i {
            font-size: 0.85rem;
            color: var(--gold);
        }

        /* Table */
        .styled-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        .styled-table thead th {
            text-align: left;
            padding: 10px 14px;
            color: var(--muted);
            font-weight: 600;
            font-size: 0.72rem;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            background: rgba(255,255,255,0.03);
            border-bottom: 1px solid var(--border);
        }

        .styled-table tbody td {
            padding: 11px 14px;
            border-bottom: 1px solid rgba(255,255,255,0.04);
            color: var(--text);
        }

        .styled-table tbody tr:last-child td { border-bottom: none; }

        .styled-table tbody tr {
            transition: background 0.2s;
        }

        .styled-table tbody tr:hover {
            background: rgba(201,168,76,0.05);
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 0.78rem;
            font-weight: 600;
        }

        .badge-present {
            background: rgba(52,201,122,0.12);
            color: var(--success);
            border: 1px solid rgba(52,201,122,0.25);
        }

        .badge-absent {
            background: rgba(232,88,88,0.12);
            color: var(--danger);
            border: 1px solid rgba(232,88,88,0.25);
        }

        .marks-value {
            font-weight: 700;
            color: var(--gold-lt);
            font-size: 1rem;
        }

        /* No records */
        .no-records {
            text-align: center;
            color: var(--muted);
            padding: 20px;
            font-size: 0.85rem;
            font-style: italic;
        }

        /* ─── Not found ───────────────────────────────── */
        .not-found {
            background: var(--card-bg);
            border: 1px solid rgba(232,88,88,0.25);
            border-radius: 16px;
            padding: 50px 30px;
            text-align: center;
            animation: fadeUp 0.5s ease both;
        }

        .not-found i {
            font-size: 3rem;
            color: var(--danger);
            margin-bottom: 16px;
            display: block;
            opacity: 0.7;
        }

        .not-found h3 {
            font-family: 'Playfair Display', serif;
            font-size: 1.3rem;
            color: var(--white);
            margin-bottom: 8px;
        }

        .not-found p { color: var(--muted); font-size: 0.9rem; }

        /* ─── Footer ──────────────────────────────────── */
        .site-footer {
            text-align: center;
            margin-top: 60px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            color: var(--muted);
            font-size: 0.8rem;
            letter-spacing: 0.04em;
        }

        .site-footer span { color: var(--gold); }

        .footer-top { margin-bottom: 10px; }

        .footer-credit {
            display: inline-flex;
            flex-wrap: wrap;
            justify-content: center;
            align-items: center;
            gap: 6px;
            background: rgba(201,168,76,0.06);
            border: 1px solid var(--border);
            border-radius: 30px;
            padding: 8px 22px;
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 6px;
        }

        .footer-credit i {
            color: var(--gold);
            font-size: 0.75rem;
            margin-right: 4px;
        }

        .footer-credit span {
            color: var(--gold);
            font-weight: 600;
        }

        .footer-credit em {
            font-style: italic;
            color: #a0b0c5;
        }

        /* ─── Animations ──────────────────────────────── */
        @keyframes fadeDown {
            from { opacity: 0; transform: translateY(-20px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── Responsive ──────────────────────────────── */
        @media (max-width: 620px) {
            .card-body { padding: 24px 20px; }
            .data-grid { grid-template-columns: 1fr; }
            .profile-row { flex-direction: column; }
            .search-inner { flex-wrap: wrap; }
            .btn-search { width: 100%; justify-content: center; }
            .stats-row { gap: 10px; }
        }
    </style>
</head>
<body>

<div class="page-wrap">

    <!-- ── Header ── -->
    <header class="site-header">
        <div class="label"><i class="fas fa-graduation-cap"></i> &nbsp;Student Portal</div>
        <h1>English Class<br><em>S. Athuraliya</em></h1>
        <p class="sub">Performance &amp; Attendance Tracking System</p>
        <div class="divider"></div>
    </header>

    <!-- ── Search ── -->
    <section class="search-section">
        <form method="GET">
            <div class="search-inner">
                <div class="search-icon-wrap"><i class="fas fa-search"></i></div>
                <input
                    type="text"
                    name="search"
                    placeholder="Search by index number or student name…"
                    value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
                    required
                    autocomplete="off"
                >
                <div class="search-sep"></div>
                <button type="submit" class="btn-search">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </form>
    </section>

    <!-- ── Results ── -->
    <?php
    if(isset($_GET['search'])):
        $search = mysqli_real_escape_string($conn, $_GET['search']);
        $sql = "SELECT students.*, classes.class_name
                FROM students
                JOIN classes ON students.class_id = classes.id
                WHERE student_index = '$search' OR name LIKE '%$search%'";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) > 0):
            while($row = mysqli_fetch_assoc($result)):
                $student_id = $row['id'];
                $initial    = strtoupper(substr($row['name'], 0, 1));

                // Attendance summary
                $att_res = mysqli_query($conn, "SELECT status, COUNT(*) as total FROM attendance WHERE student_id = $student_id GROUP BY status");
                $present = 0; $absent = 0;
                while($a = mysqli_fetch_assoc($att_res)){
                    if($a['status']=="Present") $present = (int)$a['total'];
                    if($a['status']=="Absent")  $absent  = (int)$a['total'];
                }
                $total = $present + $absent;
                $rate  = $total > 0 ? round(($present / $total) * 100) : 0;
    ?>
        <div class="student-card">
            <div class="card-accent"></div>
            <div class="card-body">

                <!-- Profile row -->
                <div class="profile-row">
                    <div class="avatar"><?php echo $initial; ?></div>
                    <div class="profile-info">
                        <h2><?php echo htmlspecialchars($row['name']); ?></h2>
                        <div class="profile-index">Index &nbsp;#<?php echo htmlspecialchars($row['student_index']); ?></div>
                        <div class="profile-meta">
                            <span class="meta-chip"><i class="fas fa-chalkboard-teacher"></i> <?php echo htmlspecialchars($row['class_name']); ?></span>
                            <span class="meta-chip"><i class="fas fa-school"></i> <?php echo htmlspecialchars($row['school']); ?></span>
                        </div>
                    </div>
                </div>

                <!-- Stat cards -->
                <div class="stats-row">
                    <div class="stat-card present">
                        <div class="st-label">Days Present</div>
                        <div class="st-value"><?php echo $present; ?></div>
                    </div>
                    <div class="stat-card absent">
                        <div class="st-label">Days Absent</div>
                        <div class="st-value"><?php echo $absent; ?></div>
                    </div>
                    <div class="stat-card total">
                        <div class="st-label">Attendance Rate</div>
                        <div class="st-value"><?php echo $rate; ?>%</div>
                        <div class="rate-bar-wrap">
                            <div class="rate-bar-bg">
                                <div class="rate-bar-fill" id="bar-<?php echo $student_id; ?>" style="width:0%"></div>
                            </div>
                            <div class="rate-text"><?php echo $present; ?> of <?php echo $total; ?> sessions</div>
                        </div>
                    </div>
                </div>

                <!-- Data grid -->
                <div class="data-grid">

                    <!-- Attendance -->
                    <div class="data-panel">
                        <h3 class="panel-title">
                            <i class="fas fa-calendar-check"></i> Recent Attendance
                        </h3>
                        <table class="styled-table">
                            <thead>
                                <tr><th>Date</th><th>Status</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $att_q = mysqli_query($conn, "SELECT date, status FROM attendance WHERE student_id = $student_id ORDER BY date DESC LIMIT 8");
                                if(mysqli_num_rows($att_q) > 0){
                                    while($att = mysqli_fetch_assoc($att_q)){
                                        $cls = ($att['status']=="Present") ? "badge-present" : "badge-absent";
                                        $ico = ($att['status']=="Present") ? "fa-check" : "fa-times";
                                        $d   = date("d M Y", strtotime($att['date']));
                                        echo "<tr><td>{$d}</td><td><span class='badge {$cls}'><i class='fas {$ico}'></i> {$att['status']}</span></td></tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='2' class='no-records'>No attendance records found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                    <!-- Marks -->
                    <div class="data-panel">
                        <h3 class="panel-title">
                            <i class="fas fa-star"></i> Exam Results
                        </h3>
                        <table class="styled-table">
                            <thead>
                                <tr><th>Examination</th><th>Marks</th></tr>
                            </thead>
                            <tbody>
                                <?php
                                $marks_q = mysqli_query($conn, "SELECT exams.exam_name, exam_marks.marks FROM exam_marks JOIN exams ON exam_marks.exam_id = exams.id WHERE exam_marks.student_id = $student_id ORDER BY exams.exam_date DESC");
                                if(mysqli_num_rows($marks_q) > 0){
                                    while($m = mysqli_fetch_assoc($marks_q)){
                                        echo "<tr><td>" . htmlspecialchars($m['exam_name']) . "</td><td><span class='marks-value'>" . htmlspecialchars($m['marks']) . "</span></td></tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='2' class='no-records'>No exam records found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>

                </div><!-- /.data-grid -->
            </div><!-- /.card-body -->
        </div><!-- /.student-card -->

        <script>
            // Animate the attendance rate bar after page load
            window.addEventListener('load', function(){
                setTimeout(function(){
                    var bar = document.getElementById('bar-<?php echo $student_id; ?>');
                    if(bar) bar.style.width = '<?php echo $rate; ?>%';
                }, 300);
            });
        </script>

    <?php
            endwhile;
        else:
    ?>
        <div class="not-found">
            <i class="fas fa-user-slash"></i>
            <h3>No Student Found</h3>
            <p>No record matched <strong>"<?php echo htmlspecialchars($_GET['search']); ?>"</strong>. Try a different index number or name.</p>
        </div>
    <?php
        endif;
    endif;
    ?>

    <!-- ── Footer ── -->
    <footer class="site-footer">
        <div class="footer-top">
            &copy; <?php echo date('Y'); ?> &nbsp;<span>English Class — S. Athuraliya</span>&nbsp; · All rights reserved
        </div>
        <div class="footer-credit">
            <i class="fas fa-code"></i>
            Created by <span>Hirushan Alahakoon</span>
            &nbsp;·&nbsp; BET (Hons)
            &nbsp;·&nbsp; <em>University of Sri Jayewardenepura (UG)</em>
            &nbsp;·&nbsp; Engineering Technology
        </div>
    </footer>

</div><!-- /.page-wrap -->

</body>
</html>