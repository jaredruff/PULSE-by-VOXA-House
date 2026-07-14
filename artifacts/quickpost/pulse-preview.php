<?php
/**
 * pulse-preview.php — Standalone dashboard preview for screenshot capture.
 *
 * Serves a self-contained, auth-free static HTML page that faithfully mimics
 * the PULSE admin dashboard (light theme, deep-navy sidebar, Paces-blue accent).
 * No Laravel bootstrap, no DB, no session. Load it directly:
 *
 *   http://127.0.0.1:<PORT>/pulse-preview.php
 *
 * Used by capture-dashboard-screenshot.sh to regenerate:
 *   assets/images/frontend/dashboard-screenshot.jpg      (1440×900)
 *   assets/images/frontend/dashboard-screenshot@2x.jpg  (2880×1800)
 *
 * Update the mock data below whenever the real dashboard layout changes,
 * then re-run capture-dashboard-screenshot.sh to commit fresh images.
 */

// Asset base path — empty when app runs at root (/), otherwise set BASE_PATH.
$base = rtrim(getenv('BASE_PATH') ?: '', '/');

header('Content-Type: text/html; charset=utf-8');
header('Cache-Control: no-store');
?>
<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PULSE – Dashboard Preview</title>

  <!-- Vendor CSS (same load order as master.blade.php) -->
  <link rel="stylesheet" href="<?= $base ?>/assets/common/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= $base ?>/assets/common/css/all.min.css">
  <link rel="stylesheet" href="<?= $base ?>/assets/common/css/line-awesome.min.css">
  <link rel="stylesheet" href="<?= $base ?>/assets/admin/css/admin.css">
  <link rel="stylesheet" href="<?= $base ?>/assets/admin/css/custom-style.css">

  <style>
    /* ── Snapshot overrides: guarantee sizes and hide interactive chrome ── */
    html, body { width: 1440px; min-height: 900px; overflow: hidden; }

    /* Hide the real scroll-bar so the shot is clean */
    ::-webkit-scrollbar { display: none; }

    /* Freeze sidebar at real width without needing JS */
    .sidebar { width: 240px; min-height: 900px; }

    /* Body grid */
    .preview-shell {
      display: flex;
      width: 1440px;
      height: 900px;
      overflow: hidden;
      background: #f4f7fc;
    }
    .preview-sidebar {
      width: 240px;
      min-width: 240px;
      background: #1e2234;
      display: flex;
      flex-direction: column;
      padding: 0;
      height: 900px;
      overflow: hidden;
    }
    .preview-main {
      flex: 1;
      display: flex;
      flex-direction: column;
      overflow: hidden;
      height: 900px;
    }

    /* ── Sidebar ── */
    .ps-logo {
      padding: 20px 24px 16px;
      border-bottom: 1px solid rgba(255,255,255,0.07);
    }
    .ps-logo img { height: 32px; }
    .ps-logo-text {
      color: #fff;
      font-size: 1.25rem;
      font-weight: 700;
      letter-spacing: .04em;
    }

    .ps-nav { padding: 8px 0; flex: 1; }
    .ps-nav-item {
      display: flex;
      align-items: center;
      gap: 12px;
      padding: 9px 20px;
      color: rgba(255,255,255,0.65);
      font-size: .84rem;
      font-weight: 500;
      text-decoration: none;
      border-radius: 0;
      cursor: default;
      transition: background 0.15s;
    }
    .ps-nav-item i { width: 18px; text-align: center; font-size: .88rem; }
    .ps-nav-item.active {
      background: rgba(67,142,255,0.18);
      color: #438eff;
      border-right: 2px solid #438eff;
    }
    .ps-nav-item.active i { color: #438eff; }
    .ps-nav-section {
      padding: 14px 20px 4px;
      font-size: .68rem;
      font-weight: 700;
      letter-spacing: .12em;
      text-transform: uppercase;
      color: rgba(255,255,255,0.28);
    }

    /* ── Topnav ── */
    .ps-topnav {
      height: 62px;
      min-height: 62px;
      background: #fff;
      border-bottom: 1px solid #e5eaf0;
      display: flex;
      align-items: center;
      justify-content: space-between;
      padding: 0 28px;
      box-shadow: 0 1px 4px rgba(30,34,52,0.04);
    }
    .ps-topnav-title {
      font-size: 1.05rem;
      font-weight: 700;
      color: hsl(222 37% 15%);
    }
    .ps-topnav-right { display: flex; align-items: center; gap: 14px; }
    .ps-topnav-icon {
      width: 36px; height: 36px;
      border-radius: 50%;
      background: #f4f7fc;
      display: flex; align-items: center; justify-content: center;
      color: #6b7280;
      font-size: .85rem;
      cursor: default;
    }
    .ps-avatar {
      width: 36px; height: 36px; border-radius: 50%;
      background: linear-gradient(135deg, #438eff 0%, #6db3ff 100%);
      display: flex; align-items: center; justify-content: center;
      color: #fff; font-size: .78rem; font-weight: 700;
    }

    /* ── Content area ── */
    .ps-content {
      flex: 1;
      overflow: hidden;
      padding: 22px 24px;
    }

    /* ── Stat cards ── */
    .stat-card {
      background: #fff;
      border-radius: 10px;
      padding: 18px 20px;
      display: flex;
      align-items: center;
      gap: 16px;
      box-shadow: 0 2px 14px rgba(30,34,52,0.07);
      position: relative;
      overflow: hidden;
    }
    .stat-icon {
      width: 48px; height: 48px; border-radius: 10px;
      display: flex; align-items: center; justify-content: center;
      font-size: 1.2rem;
      flex-shrink: 0;
    }
    .stat-icon.blue { background: rgba(67,142,255,0.12); color: #438eff; }
    .stat-icon.green { background: rgba(34,197,94,0.12); color: #22c55e; }
    .stat-icon.purple { background: rgba(168,85,247,0.12); color: #a855f7; }
    .stat-icon.orange { background: rgba(249,115,22,0.12); color: #f97316; }
    .stat-label { font-size: .78rem; color: #8b95a4; font-weight: 500; margin-bottom: 2px; }
    .stat-value { font-size: 1.55rem; font-weight: 700; color: hsl(222 37% 15%); line-height: 1; }
    .stat-badge {
      position: absolute; top: 12px; right: 14px;
      font-size: .7rem; font-weight: 600; padding: 2px 8px;
      border-radius: 20px;
    }
    .badge-success { background: rgba(34,197,94,0.12); color: #16a34a; }
    .badge-danger  { background: rgba(239,68,68,0.12);  color: #dc2626; }

    /* ── Chart placeholder ── */
    .chart-card {
      background: #fff;
      border-radius: 10px;
      padding: 18px 20px;
      box-shadow: 0 2px 14px rgba(30,34,52,0.07);
      height: 100%;
    }
    .chart-card-title {
      font-size: .88rem; font-weight: 600;
      color: hsl(222 37% 15%);
      margin-bottom: 14px;
      display: flex; align-items: center; justify-content: space-between;
    }
    .chart-badge {
      font-size: .7rem; background: rgba(67,142,255,0.1);
      color: #438eff; border-radius: 6px; padding: 2px 8px;
    }

    /* Fake bar chart */
    .bar-chart { display: flex; align-items: flex-end; gap: 6px; height: 110px; padding-top: 8px; }
    .bar-col { flex: 1; display: flex; flex-direction: column; align-items: center; gap: 4px; }
    .bar { width: 100%; border-radius: 4px 4px 0 0; background: rgba(67,142,255,0.18); transition: background 0.2s; }
    .bar.accent { background: #438eff; }
    .bar-label { font-size: .6rem; color: #8b95a4; }

    /* Fake donut */
    .donut-wrap { display: flex; align-items: center; gap: 20px; margin-top: 8px; }
    .donut-svg { flex-shrink: 0; }
    .donut-legend { display: flex; flex-direction: column; gap: 8px; }
    .donut-legend-item { display: flex; align-items: center; gap: 8px; font-size: .75rem; color: #6b7280; }
    .donut-dot { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

    /* ── Posts table ── */
    .table-card {
      background: #fff;
      border-radius: 10px;
      box-shadow: 0 2px 14px rgba(30,34,52,0.07);
      overflow: hidden;
    }
    .table-card-header {
      padding: 14px 18px;
      border-bottom: 1px solid #e5eaf0;
      font-size: .88rem; font-weight: 600;
      color: hsl(222 37% 15%);
      display: flex; align-items: center; justify-content: space-between;
    }
    .table-card-header a {
      font-size: .75rem; color: #438eff; font-weight: 500; text-decoration: none;
    }
    .preview-table { width: 100%; border-collapse: collapse; }
    .preview-table th {
      font-size: .72rem; font-weight: 600;
      color: #8b95a4; text-transform: uppercase; letter-spacing: .07em;
      padding: 8px 18px; background: #f8fafc; border-bottom: 1px solid #e5eaf0;
    }
    .preview-table td {
      padding: 9px 18px; font-size: .8rem; color: #3d4558;
      border-bottom: 1px solid #f0f3f7;
    }
    .preview-table tr:last-child td { border-bottom: none; }
    .plat-pill {
      display: inline-flex; align-items: center; gap: 5px;
      background: #f4f7fc; border-radius: 20px;
      padding: 2px 10px; font-size: .72rem; font-weight: 500;
      color: #3d4558;
    }
    .plat-pill i { font-size: .72rem; }
    .plat-pill.instagram i { color: #e1306c; }
    .plat-pill.facebook  i { color: #1877f2; }
    .plat-pill.linkedin  i { color: #0077b5; }
    .plat-pill.twitter   i { color: #1da1f2; }
    .status-pill {
      display: inline-block; padding: 2px 10px; border-radius: 20px;
      font-size: .7rem; font-weight: 600;
    }
    .status-published { background: rgba(34,197,94,0.1); color: #16a34a; }
    .status-scheduled  { background: rgba(67,142,255,0.1); color: #438eff; }
    .status-failed     { background: rgba(239,68,68,0.1);  color: #dc2626; }
  </style>
</head>
<body>

<div class="preview-shell">

  <!-- ══ Sidebar ══════════════════════════════════════════════════════ -->
  <aside class="preview-sidebar">
    <div class="ps-logo">
      <img src="<?= $base ?>/assets/images/general/logo_white.png" alt="PULSE">
    </div>

    <nav class="ps-nav">
      <a class="ps-nav-item active" href="#">
        <i class="fa-solid fa-gauge-high"></i> Dashboard
      </a>

      <div class="ps-nav-section">Content</div>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-calendar-days"></i> Posts
      </a>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-clock"></i> Scheduled
      </a>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-chart-bar"></i> Analytics
      </a>

      <div class="ps-nav-section">Management</div>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-users"></i> Users
      </a>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-credit-card"></i> Subscriptions
      </a>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-plug"></i> Platforms
      </a>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-ticket"></i> Support
      </a>

      <div class="ps-nav-section">Settings</div>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-gear"></i> General
      </a>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-paint-brush"></i> Appearance
      </a>
      <a class="ps-nav-item" href="#">
        <i class="fa-solid fa-envelope"></i> Email
      </a>
    </nav>
  </aside>

  <!-- ══ Main area ════════════════════════════════════════════════════ -->
  <div class="preview-main">

    <!-- Topnav -->
    <header class="ps-topnav">
      <div class="ps-topnav-title">Dashboard</div>
      <div class="ps-topnav-right">
        <div class="ps-topnav-icon"><i class="fa-solid fa-bell"></i></div>
        <div class="ps-topnav-icon"><i class="fa-solid fa-moon"></i></div>
        <div class="ps-avatar">AD</div>
      </div>
    </header>

    <!-- Content -->
    <div class="ps-content">

      <!-- Row 1: stat cards -->
      <div class="row g-3 mb-3">
        <div class="col-3">
          <div class="stat-card">
            <div class="stat-icon blue"><i class="fa-solid fa-newspaper"></i></div>
            <div>
              <div class="stat-label">Total Posts</div>
              <div class="stat-value">4,821</div>
            </div>
          </div>
        </div>
        <div class="col-3">
          <div class="stat-card">
            <div class="stat-icon purple"><i class="fa-solid fa-clock"></i></div>
            <div>
              <div class="stat-label">Scheduled</div>
              <div class="stat-value">317</div>
            </div>
          </div>
        </div>
        <div class="col-3">
          <div class="stat-card">
            <div class="stat-icon green"><i class="fa-solid fa-user-check"></i></div>
            <div>
              <div class="stat-label">Verified Users</div>
              <div class="stat-value">1,248</div>
            </div>
            <span class="stat-badge badge-success">↑ 12%</span>
          </div>
        </div>
        <div class="col-3">
          <div class="stat-card">
            <div class="stat-icon orange"><i class="fa-solid fa-dollar-sign"></i></div>
            <div>
              <div class="stat-label">Revenue (MTD)</div>
              <div class="stat-value">$9,430</div>
            </div>
            <span class="stat-badge badge-success">↑ 7%</span>
          </div>
        </div>
      </div>

      <!-- Row 2: charts -->
      <div class="row g-3 mb-3">
        <!-- Bar chart: posts per day -->
        <div class="col-8">
          <div class="chart-card">
            <div class="chart-card-title">
              Posts Published This Month
              <span class="chart-badge">Jul 2026</span>
            </div>
            <div class="bar-chart">
              <?php
              $vals = [55,72,48,91,63,80,44,95,70,58,82,66,73,50,88,76,61,93,54,87,69,78,46,84,60,96,52,74,85,67,90];
              $max  = max($vals);
              foreach ($vals as $i => $v):
                $h   = max(6, (int)round(($v / $max) * 100));
                $cls = ($i === 13 || $i === 14) ? 'accent' : '';
              ?>
                <div class="bar-col">
                  <div class="bar <?= $cls ?>" style="height:<?= $h ?>px;" title="<?= $v ?> posts"></div>
                  <?php if ($i % 5 === 0): ?><div class="bar-label"><?= $i + 1 ?></div><?php else: ?><div class="bar-label"></div><?php endif; ?>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        </div>

        <!-- Donut: platform split -->
        <div class="col-4">
          <div class="chart-card">
            <div class="chart-card-title">Platform Split</div>
            <div class="donut-wrap">
              <svg class="donut-svg" width="100" height="100" viewBox="0 0 36 36">
                <!-- Instagram 38% -->
                <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#e1306c" stroke-width="4"
                  stroke-dasharray="38 62" stroke-dashoffset="25" />
                <!-- Facebook 27% -->
                <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#1877f2" stroke-width="4"
                  stroke-dasharray="27 73" stroke-dashoffset="-13" />
                <!-- LinkedIn 20% -->
                <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#0077b5" stroke-width="4"
                  stroke-dasharray="20 80" stroke-dashoffset="-40" />
                <!-- Twitter 15% -->
                <circle cx="18" cy="18" r="15.9155" fill="none" stroke="#1da1f2" stroke-width="4"
                  stroke-dasharray="15 85" stroke-dashoffset="-60" />
                <text x="18" y="20.5" text-anchor="middle" font-size="5" fill="#3d4558" font-weight="700">Posts</text>
              </svg>
              <div class="donut-legend">
                <div class="donut-legend-item"><div class="donut-dot" style="background:#e1306c"></div>Instagram 38%</div>
                <div class="donut-legend-item"><div class="donut-dot" style="background:#1877f2"></div>Facebook 27%</div>
                <div class="donut-legend-item"><div class="donut-dot" style="background:#0077b5"></div>LinkedIn 20%</div>
                <div class="donut-legend-item"><div class="donut-dot" style="background:#1da1f2"></div>Twitter/X 15%</div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Row 3: recent posts table -->
      <div class="table-card">
        <div class="table-card-header">
          Recent Posts
          <a href="#">View all →</a>
        </div>
        <table class="preview-table">
          <thead>
            <tr>
              <th>Caption</th>
              <th>Platform</th>
              <th>Scheduled</th>
              <th>Status</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Summer collection drop — swipe to see all 6 looks…</td>
              <td><span class="plat-pill instagram"><i class="fab fa-instagram"></i> Instagram</span></td>
              <td>14 Jul 2026, 09:00</td>
              <td><span class="status-pill status-published">Published</span></td>
            </tr>
            <tr>
              <td>🚀 We just hit 10k followers — thank you for the support!</td>
              <td><span class="plat-pill twitter"><i class="fab fa-x-twitter"></i> Twitter/X</span></td>
              <td>14 Jul 2026, 11:30</td>
              <td><span class="status-pill status-published">Published</span></td>
            </tr>
            <tr>
              <td>How we grew organic reach by 340% in 90 days (thread)…</td>
              <td><span class="plat-pill linkedin"><i class="fab fa-linkedin-in"></i> LinkedIn</span></td>
              <td>14 Jul 2026, 14:00</td>
              <td><span class="status-pill status-scheduled">Scheduled</span></td>
            </tr>
            <tr>
              <td>Behind the scenes: our new studio setup 🎬</td>
              <td><span class="plat-pill facebook"><i class="fab fa-facebook-f"></i> Facebook</span></td>
              <td>15 Jul 2026, 08:00</td>
              <td><span class="status-pill status-scheduled">Scheduled</span></td>
            </tr>
            <tr>
              <td>Content tips from our top creators this week…</td>
              <td><span class="plat-pill instagram"><i class="fab fa-instagram"></i> Instagram</span></td>
              <td>15 Jul 2026, 12:00</td>
              <td><span class="status-pill status-scheduled">Scheduled</span></td>
            </tr>
          </tbody>
        </table>
      </div>

    </div><!-- /ps-content -->
  </div><!-- /preview-main -->

</div><!-- /preview-shell -->

</body>
</html>
