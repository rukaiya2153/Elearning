<?php
// header.php - include at top of admin pages (after auth & db)
// Determine current script (handles subfolders and query strings)
$currentScript = $_SERVER['REQUEST_URI'] ?? $_SERVER['PHP_SELF'];
// remove query string if present and get basename
$current = basename(parse_url($currentScript, PHP_URL_PATH));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Admin Panel | E-Learning</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Bootstrap Icons -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

  <style>
    :root{
      --sidebar-width: 280px;
      --bg: #f6f7fb;
      --card-shadow: 0 10px 30px rgba(106,17,203,0.08);
      --soft-shadow: 0 6px 20px rgba(106,11,144,0.06);
    }
    *{box-sizing:border-box;font-family:'Poppins',sans-serif}
    body{background:var(--bg); margin:0; color:#2e2e2e;}

    /* SIDEBAR */
    .app-sidebar{
      position:fixed; left:0; top:0; bottom:0; width:var(--sidebar-width);
      background: linear-gradient(180deg,#6a11cb 0%,#e14aaf 60%, #ff7eb3 100%);
      color:white; padding:34px 22px;
      display:flex; flex-direction:column; gap:18px;
    }
    .brand{
      display:flex; align-items:center; gap:12px; margin-bottom:6px;
    }
    .brand .logo {
      width:40px;height:40px;border-radius:8px;background:rgba(255,255,255,0.15); display:flex; align-items:center; justify-content:center;
      font-weight:700; font-size:18px;
    }
    .brand h3{margin:0; font-size:22px; font-weight:700; color:#fff}

    .nav-link-custom{
      display:flex; align-items:center; gap:14px; color:rgba(255,255,255,0.95);
      padding:12px 14px; border-radius:12px; text-decoration:none; margin:6px 0; font-weight:500;
    }
    .nav-link-custom:hover{ background: rgba(255,255,255,0.08); transform:translateX(4px); }
    .nav-link-custom.active{ background: rgba(255,255,255,0.18); box-shadow: var(--soft-shadow);}

    .logout-chip{
      margin-top:auto; background: rgba(255,255,255,0.12); padding:10px; border-radius:12px; text-align:center;
      color:#fff; font-weight:600; text-decoration:none; display:inline-block;
    }

    /* MAIN */
    .app-main{ margin-left:var(--sidebar-width); padding:28px 36px; }

    .topbar{
      display:flex; justify-content:space-between; align-items:center; gap:12px;
      margin-bottom:22px;
    }
    .topbar .title{
      background:#fff; padding:18px 24px; border-radius:14px; box-shadow: var(--card-shadow); font-weight:700;
      color:#6a11cb; font-size:22px;
    }
    .topbar .icons{ display:flex; gap:14px; align-items:center; }
    .icon-bubble{ background:#fff; padding:10px;border-radius:12px; box-shadow:var(--soft-shadow); cursor:pointer; color:#6a11cb; }

    /* CARDS ROW */
    .stats-row{ display:grid; grid-template-columns:repeat(4,1fr); gap:20px; margin-bottom:28px; }
    .stat-card{
      border-radius:18px; padding:22px; color:#fff; min-height:110px; box-shadow:var(--card-shadow);
      display:flex; flex-direction:column; justify-content:center;
    }
    .stat-card h6{ margin:0; font-weight:600; opacity:0.95; }
    .stat-card .value{ font-weight:700; font-size:28px; margin-top:12px; }
    .stat-blue{ background: linear-gradient(135deg,#98a3e6,#7e8fe3); color:#fff; }
    .stat-pink{ background: linear-gradient(135deg,#ffb3b3,#ffcfb3); color:#fff; }
    .stat-teal{ background: linear-gradient(135deg,#c9fff0,#bfe9ff); color:#111; }
    .stat-yellow{ background: linear-gradient(135deg,#fff1b8,#d7ffd7); color:#111; }

    /* TABLE CARD */
    .card-panel{
      background:#fff; padding:26px; border-radius:14px; box-shadow:var(--soft-shadow);
    }
    .card-panel h4{ color:#6a11cb; font-weight:700; margin-bottom:16px; }

    table thead th{ border-top:0; border-bottom:2px solid #f0f0f0; font-weight:700; }
    table tbody tr td{ vertical-align:middle; padding:16px 12px; border-bottom:1px solid #f3f3f5; }

    /* responsive adjustments */
    @media (max-width:1000px){
      .stats-row{ grid-template-columns:repeat(2,1fr); }
      .app-sidebar{ width:220px; }
      .app-main{ margin-left:220px; padding:18px; }
    }
    @media (max-width:700px){
      .app-sidebar{ position:relative; width:100%; height:auto; display:flex; flex-direction:row; overflow:auto; padding:10px; }
      .app-main{ margin-left:0; padding:12px; }
      .stats-row{ grid-template-columns:1fr; }
    }
  </style>
</head>
<body>
  <aside class="app-sidebar">
    <div class="brand">
      <div class="logo">🎓</div>
      <h3>E-Learning</h3>
    </div>

    <!-- Use the $current variable to set the active class -->
    <a href="dashboard.php" class="nav-link-custom <?php echo ($current === 'dashboard.php' ? 'active' : ''); ?>">
      <i class="bi bi-grid-fill"></i> Dashboard
    </a>

    <a href="courses.php" class="nav-link-custom <?php echo ($current === 'courses.php' ? 'active' : ''); ?>">
      <i class="bi bi-journal-bookmark-fill"></i> Manage Courses
    </a>

    <a href="qna.php" class="nav-link-custom <?php echo ($current === 'qna.php' ? 'active' : ''); ?>">
      <i class="bi bi-question-circle-fill"></i> Q&A
    </a>

    <a href="offers.php" class="nav-link-custom <?php echo ($current === 'offers.php' ? 'active' : ''); ?>">
      <i class="bi bi-percent"></i> Offers
    </a>

    <a href="users.php" class="nav-link-custom <?php echo ($current === 'users.php' ? 'active' : ''); ?>">
      <i class="bi bi-people-fill"></i> Users
    </a>

    <a href="logout.php" class="logout-chip">⏏ Logout</a>
  </aside>

  <main class="app-main">
    <div class="topbar">
      <div class="title">Admin Dashboard</div>
      <div class="icons">
        <div class="icon-bubble"><i class="bi bi-search"></i></div>
        <div class="icon-bubble"><i class="bi bi-bell"></i></div>
        <div class="icon-bubble"><i class="bi bi-person-circle"></i></div>
      </div>
    </div>