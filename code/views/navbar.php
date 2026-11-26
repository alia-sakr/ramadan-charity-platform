<?php
// navbar.php — include at top of every protected page
// Usage: $page_title = "Dashboard"; include "navbar.php";
?>
<!DOCTYPE html>
<html>
<head>
    <title><?php echo $page_title ?? "Ramadan Charity"; ?></title>
    <meta charset="UTF-8">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: Arial, sans-serif; background: #f0f2f5; color: #333; }

        /* NAVBAR */
        .navbar {
            background: linear-gradient(135deg, #1b5e20, #2e7d32);
            padding: 0 30px; height: 60px;
            display: flex; justify-content: space-between; align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        .navbar-brand { font-size: 20px; font-weight: bold; color: #fff8e1; }
        .navbar a { color: white; text-decoration: none; margin-left: 10px;
                    padding: 7px 13px; border-radius: 4px; font-size: 14px; }
        .navbar a:hover { background: rgba(255,255,255,0.15); }
        .navbar .admin-btn { background: #f9a825; color: #1b1b1b; font-weight: bold; }
        .navbar .logout-btn { border: 1px solid rgba(255,255,255,0.4); }
        .navbar span { color: #c8e6c9; font-size: 14px; }

        /* PAGE */
        .page { padding: 30px; max-width: 1200px; margin: 0 auto; }
        .page-header { display: flex; justify-content: space-between;
                       align-items: center; margin-bottom: 24px; }
        .page-header h2 { font-size: 24px; color: #1b5e20; }

        /* CARDS */
        .cards { display: flex; gap: 20px; margin-bottom: 28px; flex-wrap: wrap; }
        .card { background: white; padding: 22px 28px; border-radius: 10px; flex: 1;
                min-width: 140px; text-align: center;
                box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-top: 4px solid #2e7d32; }
        .card p  { color: #777; font-size: 13px; margin-bottom: 8px; text-transform: uppercase; }
        .card h3 { font-size: 34px; color: #1b5e20; font-weight: bold; }
        .card.gold   { border-top-color: #f9a825; } .card.gold   h3 { color: #e65100; }
        .card.blue   { border-top-color: #1976d2; } .card.blue   h3 { color: #1565c0; }
        .card.purple { border-top-color: #7b1fa2; } .card.purple h3 { color: #6a1b9a; }

        /* TABLE */
        .section-header { display: flex; justify-content: space-between;
                          align-items: center; margin-bottom: 12px; }
        .section-header h3 { font-size: 18px; color: #2e7d32; }
        .table-wrap { background: white; border-radius: 10px; overflow: hidden;
                      box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 28px; }
        .table-wrap table { width: 100%; border-collapse: collapse; }
        .table-wrap th { background: #2e7d32; color: white; padding: 13px 16px;
                         text-align: left; font-size: 14px; }
        .table-wrap td { padding: 11px 16px; border-bottom: 1px solid #f0f0f0; font-size: 14px; }
        .table-wrap tr:last-child td { border-bottom: none; }
        .table-wrap tr:hover td { background: #f9fbe7; }
        .empty-row td { color: #aaa; font-style: italic; text-align: center; padding: 20px; }

        /* BUTTONS */
        .btn { display: inline-block; padding: 7px 14px; border-radius: 5px;
               font-size: 13px; font-weight: bold; cursor: pointer;
               border: none; text-decoration: none; transition: opacity 0.2s; }
        .btn:hover { opacity: 0.85; }
        .btn-green  { background: #4CAF50; color: white; }
        .btn-blue   { background: #1976d2; color: white; }
        .btn-orange { background: #FF9800; color: white; }
        .btn-red    { background: #e53935; color: white; }

        /* FORM */
        .form-box { background: white; padding: 30px; border-radius: 10px;
                    box-shadow: 0 2px 8px rgba(0,0,0,0.08); max-width: 560px; }
        label { display: block; margin-top: 16px; color: #555;
                font-size: 14px; font-weight: bold; }
        input[type="text"], input[type="email"], input[type="password"],
        input[type="number"], select, textarea {
            width: 100%; padding: 11px 13px; margin-top: 6px;
            border: 1px solid #ddd; border-radius: 6px;
            font-size: 15px; background: #fafafa; }
        input:focus, select:focus, textarea:focus {
            outline: none; border-color: #2e7d32;
            box-shadow: 0 0 0 3px rgba(46,125,50,0.1); background: white; }
        textarea { resize: vertical; min-height: 80px; }
        .submit-btn { margin-top: 22px; padding: 12px 32px;
                      background: #2e7d32; color: white; border: none;
                      border-radius: 6px; font-size: 16px; font-weight: bold; cursor: pointer; }
        .submit-btn:hover { background: #1b5e20; }
        .cancel-link { margin-left: 14px; color: #888; font-size: 14px; text-decoration: none; }

        /* MESSAGES */
        .msg-ok  { background: #e8f5e9; color: #2e7d32; border: 1px solid #a5d6a7;
                   border-radius: 6px; padding: 12px 16px; margin-bottom: 18px; font-size: 15px; }
        .msg-err { background: #ffebee; color: #c62828; border: 1px solid #ef9a9a;
                   border-radius: 6px; padding: 12px 16px; margin-bottom: 18px; font-size: 15px; }

        /* BADGES */
        .badge { display: inline-block; padding: 3px 10px; border-radius: 20px;
                 font-size: 12px; font-weight: bold; }
        .badge-pending    { background: #fff3e0; color: #e65100; }
        .badge-processing { background: #e3f2fd; color: #1565c0; }
        .badge-delivered  { background: #e8f5e9; color: #2e7d32; }
        .badge-cancelled  { background: #ffebee; color: #c62828; }
        .badge-active     { background: #e8f5e9; color: #2e7d32; }
        .badge-completed  { background: #ede7f6; color: #4527a0; }
        .badge-paused     { background: #fff8e1; color: #f57f17; }
        .badge-general    { background: #f3e5f5; color: #6a1b9a; }
        .badge-sadaqah    { background: #e8f5e9; color: #1b5e20; }
        .badge-zakat      { background: #fff8e1; color: #e65100; }
        .badge-admin      { background: #fce4ec; color: #880e4f; }
        .badge-donor      { background: #e3f2fd; color: #0d47a1; }

        /* DETAIL BOX */
        .detail-box { background: white; border-radius: 10px; padding: 30px;
                      box-shadow: 0 2px 8px rgba(0,0,0,0.08); max-width: 620px; }
        .detail-row { display: flex; padding: 11px 0; border-bottom: 1px solid #f0f0f0; font-size: 15px; }
        .detail-row:last-child { border-bottom: none; }
        .detail-label { font-weight: bold; color: #555; width: 160px; flex-shrink: 0; }
        .total-amount { font-size: 26px; font-weight: bold; color: #2e7d32; }

        /* PROGRESS BAR */
        .progress-bar { background: #e0e0e0; border-radius: 20px; height: 8px;
                        width: 100%; overflow: hidden; margin-top: 4px; }
        .progress-fill { background: linear-gradient(90deg, #4CAF50, #2e7d32);
                         height: 100%; border-radius: 20px; }

        h2 { color: #333; }
        h3 { color: #444; }
    </style>
</head>
<body>

<div class="navbar">
    <span class="navbar-brand">🌙 Ramadan Charity Platform</span>
    <div>
        <span>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></span>
        <a href="dashboard.php">Dashboard</a>
        <a href="donations.php">Donate</a>
        <a href="orders.php">Orders</a>
        <a href="receipts.php">Receipts</a>
        <a href="profile.php">Profile</a>
        <?php if ($_SESSION['role'] == 'admin'): ?>
            <a href="admin_dashboard.php" class="admin-btn">⚙ Admin</a>
        <?php endif; ?>
        <a href="../config/logout.php" class="logout-btn">Logout</a>
    </div>
</div>

<div class="page">
