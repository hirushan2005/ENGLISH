<?php
session_start();
if(!isset($_SESSION['admin'])){
    header("Location: login.php");
}
// Mock data - replace with real DB queries
$totalStudents = 48;
$todayAttendance = 42;
$upcomingExams = 3;
$recentActivity = [
    ['icon' => '✅', 'text' => 'Attendance marked for Morning Class', 'time' => '2 hours ago'],
    ['icon' => '📝', 'text' => 'Exam marks added for Unit Test 3', 'time' => '1 day ago'],
    ['icon' => '👤', 'text' => 'New student: Kavindu Perera added', 'time' => '2 days ago'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard — S. Athuraliya English</title>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --ink: #0f1117;
            --paper: #f5f0e8;
            --cream: #ede8dc;
            --gold: #c9a84c;
            --gold-light: #e8c97a;
            --rust: #b85c38;
            --sage: #3d6b5e;
            --muted: #7a7569;
            --white: #ffffff;
            --shadow: 0 4px 24px rgba(15,17,23,0.10);
            --shadow-hover: 0 8px 40px rgba(15,17,23,0.18);
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--paper);
            color: var(--ink);
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse at 80% 10%, rgba(201,168,76,0.10) 0%, transparent 55%),
                radial-gradient(ellipse at 10% 90%, rgba(61,107,94,0.08) 0%, transparent 50%);
        }

        /* ── Main Content ── */
        .main {
            min-height: 100vh;
            display: flex; flex-direction: column;
        }

        .topbar {
            padding: 0 32px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(15,17,23,0.08);
            background: var(--ink);
            position: sticky;
            top: 0;
            z-index: 10;
            gap: 24px;
        }

        /* Brand section */
        .topbar-brand {
            display: flex;
            align-items: center;
            gap: 11px;
            flex-shrink: 0;
        }

        .topbar-brand-icon {
            width: 36px; height: 36px;
            background: rgba(201,168,76,0.15);
            border: 1px solid rgba(201,168,76,0.25);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 18px;
        }

        .topbar-brand-name {
            font-family: 'Playfair Display', serif;
            color: var(--gold);
            font-size: 16px;
            line-height: 1.1;
        }

        .topbar-brand-sub {
            font-size: 10.5px;
            color: rgba(255,255,255,0.35);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            font-weight: 300;
        }

        /* Right section */
        .topbar-right {
            display: flex; align-items: center; gap: 12px;
            flex-shrink: 0;
        }

        .topbar-date-badge {
            font-size: 11.5px;
            color: rgba(255,255,255,0.35);
            font-weight: 300;
            white-space: nowrap;
        }

        .topbar-logout {
            display: flex; align-items: center; gap: 7px;
            padding: 7px 14px;
            border-radius: 9px;
            background: rgba(184,92,56,0.15);
            border: 1px solid rgba(184,92,56,0.22);
            color: #e07a58;
            text-decoration: none;
            font-size: 13px; font-weight: 500;
            transition: all 0.2s ease;
            white-space: nowrap;
        }

        .topbar-logout:hover {
            background: rgba(184,92,56,0.28);
            color: #f09070;
            border-color: rgba(184,92,56,0.4);
        }

        .topbar-avatar {
            width: 34px; height: 34px;
            border-radius: 50%;
            background: rgba(201,168,76,0.2);
            border: 1.5px solid rgba(201,168,76,0.35);
            color: var(--gold);
            font-family: 'Playfair Display', serif;
            font-size: 13px; font-weight: 700;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer;
            transition: transform 0.2s, border-color 0.2s;
        }

        .topbar-avatar:hover {
            transform: scale(1.08);
            border-color: var(--gold);
        }

        .content {
            padding: 36px 40px;
            flex: 1;
        }

        /* ── Welcome Banner ── */
        .welcome-banner {
            background: var(--ink);
            border-radius: 20px;
            padding: 32px 36px;
            margin-bottom: 28px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: relative;
            overflow: hidden;
            animation: fadeUp 0.4s ease both 0.05s;
        }

        .welcome-banner::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 220px; height: 220px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(201,168,76,0.18) 0%, transparent 70%);
        }

        .welcome-banner::after {
            content: '';
            position: absolute;
            bottom: -40px; left: 30%;
            width: 160px; height: 160px;
            border-radius: 50%;
            background: radial-gradient(circle, rgba(61,107,94,0.15) 0%, transparent 70%);
        }

        .welcome-text h2 {
            font-family: 'Playfair Display', serif;
            font-size: 26px;
            color: var(--white);
            margin-bottom: 6px;
        }

        .welcome-text p {
            color: rgba(255,255,255,0.45);
            font-size: 14px;
            font-weight: 300;
        }

        .welcome-text .highlight {
            color: var(--gold);
            font-weight: 600;
        }

        .banner-quote {
            text-align: right;
            max-width: 280px;
            position: relative;
            z-index: 1;
        }

        .banner-quote blockquote {
            font-family: 'Playfair Display', serif;
            font-size: 15px;
            font-style: italic;
            color: rgba(255,255,255,0.6);
            line-height: 1.6;
        }

        .banner-quote cite {
            display: block;
            font-size: 11px;
            font-style: normal;
            color: var(--gold);
            letter-spacing: 0.1em;
            text-transform: uppercase;
            margin-top: 8px;
        }

        /* ── Progress Ring Cards ── */
        .rings-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 28px;
        }

        .ring-card {
            background: var(--white);
            border-radius: 18px;
            padding: 28px 24px;
            box-shadow: var(--shadow);
            display: flex;
            align-items: center;
            gap: 20px;
            transition: transform 0.25s ease, box-shadow 0.25s ease;
            animation: fadeUp 0.4s ease both;
        }

        .ring-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-hover);
        }

        .ring-wrap {
            position: relative;
            width: 72px; height: 72px;
            flex-shrink: 0;
        }

        .ring-wrap svg {
            width: 72px; height: 72px;
            transform: rotate(-90deg);
        }

        .ring-track {
            fill: none;
            stroke: var(--cream);
            stroke-width: 6;
        }

        .ring-fill {
            fill: none;
            stroke-width: 6;
            stroke-linecap: round;
            transition: stroke-dashoffset 1.2s cubic-bezier(0.4,0,0.2,1);
        }

        .ring-fill.gold  { stroke: var(--gold); }
        .ring-fill.sage  { stroke: var(--sage); }
        .ring-fill.rust  { stroke: var(--rust); }

        .ring-center {
            position: absolute;
            top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            font-family: 'Playfair Display', serif;
            font-size: 16px;
            font-weight: 700;
            color: var(--ink);
        }

        .ring-info-label {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 5px;
        }

        .ring-info-value {
            font-family: 'Playfair Display', serif;
            font-size: 28px;
            color: var(--ink);
            line-height: 1;
            margin-bottom: 4px;
        }

        .ring-info-sub {
            font-size: 12px;
            color: var(--muted);
        }

        /* ── Top Students Mini Leaderboard ── */
        .leaderboard {
            background: var(--white);
            border-radius: 18px;
            padding: 26px;
            box-shadow: var(--shadow);
            animation: fadeUp 0.4s ease both 0.25s;
        }

        .lb-row {
            display: flex;
            align-items: center;
            gap: 14px;
            padding: 10px 0;
            border-bottom: 1px solid var(--cream);
            transition: background 0.15s;
        }

        .lb-row:last-child { border-bottom: none; }

        .lb-rank {
            width: 26px; height: 26px;
            border-radius: 8px;
            display: flex; align-items: center; justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .lb-rank.first  { background: rgba(201,168,76,0.2);  color: #a07c20; }
        .lb-rank.second { background: rgba(150,150,170,0.18); color: #7a7a90; }
        .lb-rank.third  { background: rgba(184,92,56,0.15);  color: #b85c38; }
        .lb-rank.other  { background: var(--cream); color: var(--muted); }

        .lb-avatar {
            width: 36px; height: 36px;
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-size: 15px;
            flex-shrink: 0;
        }

        .lb-name { flex: 1; font-size: 13px; font-weight: 500; }
        .lb-score-wrap { text-align: right; }

        .lb-score {
            font-family: 'Playfair Display', serif;
            font-size: 17px;
            color: var(--ink);
        }

        .lb-bar-wrap {
            width: 80px;
            height: 5px;
            background: var(--cream);
            border-radius: 99px;
            overflow: hidden;
            margin-top: 3px;
        }

        .lb-bar {
            height: 100%;
            border-radius: 99px;
            background: var(--gold);
            transition: width 1.2s cubic-bezier(0.4,0,0.2,1);
        }

        /* ── Quick Actions ── */
        .section-heading {
            font-family: 'Playfair Display', serif;
            font-size: 20px;
            color: var(--ink);
            margin-bottom: 18px;
        }

        .actions-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 16px;
            margin-bottom: 36px;
        }

        .action-card {
            background: var(--white);
            border-radius: 14px;
            padding: 22px 24px;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 16px;
            box-shadow: var(--shadow);
            transition: all 0.25s ease;
            border: 1.5px solid transparent;
            color: var(--ink);
        }

        .action-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-hover);
            border-color: var(--gold);
        }

        .action-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }

        .action-icon.gold { background: rgba(201,168,76,0.15); }
        .action-icon.sage { background: rgba(61,107,94,0.12); }
        .action-icon.rust { background: rgba(184,92,56,0.12); }
        .action-icon.blue { background: rgba(67,97,178,0.12); }
        .action-icon.purple { background: rgba(120,80,160,0.12); }

        .action-title {
            font-weight: 600;
            font-size: 14px;
            margin-bottom: 2px;
        }

        .action-desc {
            font-size: 12px;
            color: var(--muted);
        }

        /* ── Recent Activity ── */
        .two-col {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }

        .panel {
            background: var(--white);
            border-radius: 16px;
            padding: 26px;
            box-shadow: var(--shadow);
        }

        .panel-heading {
            font-weight: 600;
            font-size: 15px;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--ink);
        }

        .activity-item {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 10px 0;
            border-bottom: 1px solid var(--cream);
        }

        .activity-item:last-child { border-bottom: none; }

        .activity-icon {
            width: 34px; height: 34px;
            border-radius: 8px;
            background: var(--cream);
            display: flex; align-items: center; justify-content: center;
            font-size: 16px; flex-shrink: 0;
        }

        .activity-text { font-size: 13px; line-height: 1.4; flex: 1; }
        .activity-time { font-size: 11px; color: var(--muted); margin-top: 2px; }

        /* ── Animations ── */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(18px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .action-card, .panel {
            animation: fadeUp 0.4s ease both;
        }

        .rings-grid .ring-card:nth-child(1) { animation-delay: 0.08s; }
        .rings-grid .ring-card:nth-child(2) { animation-delay: 0.13s; }
        .rings-grid .ring-card:nth-child(3) { animation-delay: 0.18s; }
        .actions-grid .action-card:nth-child(1) { animation-delay: 0.22s; }
        .actions-grid .action-card:nth-child(2) { animation-delay: 0.26s; }
        .actions-grid .action-card:nth-child(3) { animation-delay: 0.30s; }
        .actions-grid .action-card:nth-child(4) { animation-delay: 0.34s; }
        .actions-grid .action-card:nth-child(5) { animation-delay: 0.38s; }

        /* ══════════════════════════════
           RESPONSIVE — TABLET (≤1024px)
        ══════════════════════════════ */
        @media (max-width: 1024px) {
            .content { padding: 28px 24px; }
            .rings-grid { grid-template-columns: 1fr 1fr; }
            .actions-grid { grid-template-columns: 1fr 1fr; }
            .welcome-text h2 { font-size: 22px; }
            .banner-quote { display: none; }
            .welcome-banner { padding: 26px 28px; }
        }

        /* ══════════════════════════════
           RESPONSIVE — MOBILE (≤768px)
        ══════════════════════════════ */
        @media (max-width: 768px) {
            /* Topbar */
            .topbar { padding: 0 16px; height: 56px; gap: 12px; }
            .topbar-brand-sub { display: none; }
            .topbar-brand-name { font-size: 14px; }
            .topbar-brand-icon { width: 30px; height: 30px; font-size: 15px; }
            .topbar-date-badge { display: none; }
            .topbar-avatar { width: 30px; height: 30px; font-size: 11px; }
            .topbar-logout { padding: 6px 10px; font-size: 12px; }

            /* Content */
            .content { padding: 16px; }

            /* Welcome Banner */
            .welcome-banner {
                padding: 20px 20px;
                flex-direction: column;
                align-items: flex-start;
                gap: 10px;
            }
            .welcome-text h2 { font-size: 18px; }
            .welcome-text p  { font-size: 12px; }
            .banner-quote    { display: none; }

            /* Ring cards — stack to 1 col */
            .rings-grid { grid-template-columns: 1fr; gap: 12px; }
            .ring-card  { padding: 18px 16px; gap: 14px; }
            .ring-wrap, .ring-wrap svg { width: 60px; height: 60px; }
            .ring-center { font-size: 13px; }
            .ring-info-value { font-size: 22px; }

            /* Quick Actions — 2 cols on mobile */
            .section-heading { font-size: 17px; }
            .actions-grid { grid-template-columns: 1fr 1fr; gap: 10px; }
            .action-card  { padding: 14px 12px; gap: 10px; flex-direction: column; align-items: flex-start; }
            .action-icon  { width: 38px; height: 38px; font-size: 18px; }
            .action-title { font-size: 12px; }
            .action-desc  { font-size: 11px; }

            /* Bottom panels — stack */
            .two-col { grid-template-columns: 1fr; gap: 14px; }
            .panel, .leaderboard { padding: 18px 16px; }

            /* Leaderboard */
            .lb-bar-wrap { width: 55px; }
            .lb-name { font-size: 12px; }
            .lb-score { font-size: 15px; }
        }

        /* ══════════════════════════════
           RESPONSIVE — SMALL (≤480px)
        ══════════════════════════════ */
        @media (max-width: 480px) {
            .topbar-logout span { display: none; }
            .topbar-logout { padding: 6px 8px; }
            .actions-grid { grid-template-columns: 1fr; }
            .action-card  { flex-direction: row; align-items: center; }
            .rings-grid   { gap: 10px; }
        }
    </style>
</head>
<body>

<div class="main">
    <header class="topbar">
        <!-- Brand -->
        <div class="topbar-brand">
            <div class="topbar-brand-icon">📚</div>
            <div>
                <div class="topbar-brand-name">English Class</div>
                <div class="topbar-brand-sub">S. Athuraliya · Admin</div>
            </div>
        </div>

        <!-- Right -->
        <div class="topbar-right">
            <div class="topbar-date-badge"><?= date('d M Y') ?></div>
            <a href="logout.php" class="topbar-logout">🚪 Logout</a>
            <div class="topbar-avatar" title="Admin">SA</div>
        </div>
    </header>

    <div class="content">

        <!-- Welcome Banner -->
        <div class="welcome-banner">
            <div class="welcome-text">
                <h2>Good <?= (date('H') < 12) ? 'Morning' : ((date('H') < 17) ? 'Afternoon' : 'Evening') ?>, <span class="highlight">S. Athuraliya</span> 👋</h2>
                <p>Today is <?= date('l, d F Y') ?> · Here's your class at a glance</p>
            </div>
            <div class="banner-quote">
                <blockquote>"The art of teaching is the art of assisting discovery."</blockquote>
                <cite>— Mark Van Doren</cite>
            </div>
        </div>

        <!-- Progress Ring Cards -->
        <div class="rings-grid">
            <!-- Attendance Ring -->
            <div class="ring-card">
                <div class="ring-wrap">
                    <svg viewBox="0 0 72 72">
                        <circle class="ring-track" cx="36" cy="36" r="30"/>
                        <circle class="ring-fill gold" cx="36" cy="36" r="30"
                            stroke-dasharray="188.5"
                            stroke-dashoffset="37.7"
                            id="ring-attendance"/>
                    </svg>
                    <div class="ring-center">80%</div>
                </div>
                <div>
                    <div class="ring-info-label">Attendance</div>
                    <div class="ring-info-value">42 / 48</div>
                    <div class="ring-info-sub">present today</div>
                </div>
            </div>

            <!-- Exam Pass Rate Ring -->
            <div class="ring-card">
                <div class="ring-wrap">
                    <svg viewBox="0 0 72 72">
                        <circle class="ring-track" cx="36" cy="36" r="30"/>
                        <circle class="ring-fill sage" cx="36" cy="36" r="30"
                            stroke-dasharray="188.5"
                            stroke-dashoffset="47.1"
                            id="ring-pass"/>
                    </svg>
                    <div class="ring-center">75%</div>
                </div>
                <div>
                    <div class="ring-info-label">Pass Rate</div>
                    <div class="ring-info-value">36 / 48</div>
                    <div class="ring-info-sub">last exam</div>
                </div>
            </div>

            <!-- Term Progress Ring -->
            <div class="ring-card">
                <div class="ring-wrap">
                    <svg viewBox="0 0 72 72">
                        <circle class="ring-track" cx="36" cy="36" r="30"/>
                        <circle class="ring-fill rust" cx="36" cy="36" r="30"
                            stroke-dasharray="188.5"
                            stroke-dashoffset="94.3"
                            id="ring-term"/>
                    </svg>
                    <div class="ring-center">50%</div>
                </div>
                <div>
                    <div class="ring-info-label">Term Progress</div>
                    <div class="ring-info-value">12 / 24</div>
                    <div class="ring-info-sub">classes completed</div>
                </div>
            </div>
        </div>



        <!-- Quick Actions -->
        <h2 class="section-heading">Quick Actions</h2>
        <div class="actions-grid">
            <a href="add_class.php" class="action-card">
                <div class="action-icon gold">📅</div>
                <div>
                    <div class="action-title">Add Class</div>
                    <div class="action-desc">Schedule a new session</div>
                </div>
            </a>
            <a href="add_student.php" class="action-card">
                <div class="action-icon sage">👤</div>
                <div>
                    <div class="action-title">Add Student</div>
                    <div class="action-desc">Enrol a new student</div>
                </div>
            </a>
            <a href="attendance.php" class="action-card">
                <div class="action-icon rust">✅</div>
                <div>
                    <div class="action-title">Mark Attendance</div>
                    <div class="action-desc">Record today's presence</div>
                </div>
            </a>
            <a href="add_exam.php" class="action-card">
                <div class="action-icon blue">📝</div>
                <div>
                    <div class="action-title">Add Exam</div>
                    <div class="action-desc">Create an exam entry</div>
                </div>
            </a>
            <a href="add_marks.php" class="action-card">
                <div class="action-icon purple">✏️</div>
                <div>
                    <div class="action-title">Add Exam Marks</div>
                    <div class="action-desc">Enter student results</div>
                </div>
            </a>
        </div>

        <!-- Bottom Panels -->
        <div class="two-col">
            <div class="panel">
                <div class="panel-heading">🕐 Recent Activity</div>
                <?php foreach($recentActivity as $a): ?>
                <div class="activity-item">
                    <div class="activity-icon"><?= $a['icon'] ?></div>
                    <div>
                        <div class="activity-text"><?= htmlspecialchars($a['text']) ?></div>
                        <div class="activity-time"><?= $a['time'] ?></div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="leaderboard">
                <div class="panel-heading">🏆 Top Students — Last Exam</div>
                <?php
                $topStudents = [
                    ['name'=>'Kavindi Silva',   'score'=>98, 'avatar'=>'🌟'],
                    ['name'=>'Nimal Perera',    'score'=>94, 'avatar'=>'🎯'],
                    ['name'=>'Sachini Fernando','score'=>91, 'avatar'=>'📚'],
                    ['name'=>'Ruwan Jayasinghe','score'=>88, 'avatar'=>'✏️'],
                    ['name'=>'Dilani Herath',   'score'=>85, 'avatar'=>'🌿'],
                ];
                $rankClass = ['first','second','third','other','other'];
                foreach($topStudents as $i => $s):
                ?>
                <div class="lb-row">
                    <div class="lb-rank <?= $rankClass[$i] ?>"><?= $i+1 ?></div>
                    <div class="lb-avatar"><?= $s['avatar'] ?></div>
                    <div class="lb-name"><?= htmlspecialchars($s['name']) ?></div>
                    <div class="lb-score-wrap">
                        <div class="lb-score"><?= $s['score'] ?>%</div>
                        <div class="lb-bar-wrap">
                            <div class="lb-bar" style="width:<?= $s['score'] ?>%"></div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</div>

</body>
</html>