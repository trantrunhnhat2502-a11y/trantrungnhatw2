<?php
$active_page = basename($_SERVER['PHP_SELF'] ?? 'dashboard.php');
$page_title = $page_title ?? 'Trang trại xanh';
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= e($page_title) ?> | FarmCare</title><link rel="stylesheet" href="assets/style.css"></head><body>
<div class="app-shell">
<aside class="sidebar"><a class="brand" href="dashboard.php"><span class="brand-mark">🌿</span><span><b>FarmCare</b><small>QUẢN LÝ TRANG TRẠI</small></span></a>
<div class="nav-label">TỔNG QUAN</div><a class="nav-link <?= $active_page==='dashboard.php'?'active':'' ?>" href="dashboard.php">▦ <span>Tổng quan</span></a>
<div class="nav-label">QUẢN LÝ</div>
<a class="nav-link <?= $active_page==='animals.php'?'active':'' ?>" href="animals.php">🐄 <span>Đàn vật nuôi</span></a>
<a class="nav-link <?= $active_page==='feed.php'?'active':'' ?>" href="feed.php">🌾 <span>Thức ăn & kho</span></a>
<a class="nav-link <?= $active_page==='health.php'?'active':'' ?>" href="health.php">🩺 <span>Hồ sơ thú y</span></a>
<a class="nav-link <?= $active_page==='production.php'?'active':'' ?>" href="production.php">🥚 <span>Sản lượng</span></a>
<a class="nav-link <?= $active_page==='sales.php'?'active':'' ?>" href="sales.php">🧾 <span>Bán hàng</span></a>
<a class="nav-link <?= $active_page==='reports.php'?'active':'' ?>" href="reports.php">▤ <span>Báo cáo</span></a>
<a class="nav-link <?= $active_page==='account.php'?'active':'' ?>" href="account.php">🔐 <span>Tài khoản của tôi</span></a>
<?php if (($_SESSION['user']['role'] ?? '')==='admin'): ?><div class="nav-label">HỆ THỐNG</div><a class="nav-link <?= $active_page==='users.php'?'active':'' ?>" href="users.php">⚙ <span>Tài khoản</span></a><?php endif; ?>
<div class="sidebar-bottom"><div class="avatar"><?= e(mb_substr(current_user()['full_name'] ?? 'U',0,1)) ?></div><div class="user-mini"><b><?= e(current_user()['full_name'] ?? '') ?></b><small><?= e(($_SESSION['user']['role'] ?? '')==='admin'?'Quản trị viên':'Nhân viên') ?></small></div><a class="logout-mini" title="Đăng xuất" href="logout.php">↗</a></div>
</aside>
<main class="main-content"><header class="topbar"><div><div class="eyebrow">HỆ THỐNG QUẢN LÝ NÔNG TRẠI</div><h1><?= e($page_title) ?></h1></div><div class="topbar-date">📅 <?= date('d/m/Y') ?></div></header><section class="content">
<?php show_flashes(); ?>
