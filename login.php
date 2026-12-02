<?php
require_once __DIR__.'/includes/app.php';
if (logged_in()) go('dashboard.php');
$error='';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    verify_csrf(); $username=trim((string)($_POST['username']??'')); $password=(string)($_POST['password']??'');
    if ($username==='' || $password==='') $error='Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.';
    else {
        try { $stmt=db()->prepare('SELECT id,full_name,username,password_hash,role,is_active FROM users WHERE username = :username LIMIT 1'); $stmt->execute(['username'=>$username]); $u=$stmt->fetch();
            if ($u && (int)$u['is_active']===1 && password_verify($password,$u['password_hash'])) {
                session_regenerate_id(true); $_SESSION['user']=['id'=>(int)$u['id'],'full_name'=>$u['full_name'],'username'=>$u['username'],'role'=>$u['role']];
                db()->prepare('UPDATE users SET last_login_at=NOW() WHERE id=:id')->execute(['id'=>$u['id']]); flash('success','Đăng nhập thành công. Chào mừng bạn đến với FarmCare.'); go('dashboard.php');
            } else $error='Tên đăng nhập hoặc mật khẩu không đúng, hoặc tài khoản đã bị khóa.';
        } catch (Throwable $e) { $error='Không kết nối được cơ sở dữ liệu. Hãy import database/farm_manager.sql và kiểm tra config/database.php.'; }
    }
}
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Đăng nhập | FarmCare</title><link rel="stylesheet" href="assets/style.css"></head><body><div class="login-page"><section class="login-visual"><span class="login-pill">🌱 NÔNG NGHIỆP SỐ · QUẢN LÝ THÔNG MINH</span><h1>Chăm sóc tốt hơn.<br>Quản lý dễ dàng hơn.</h1><p>Hệ thống quản lý tập trung đàn vật nuôi, dinh dưỡng, sức khỏe, sản lượng và doanh thu trong một giao diện trực quan.</p><div class="login-features"><span>✓ Dữ liệu tập trung</span><span>✓ Theo dõi sức khỏe</span><span>✓ Báo cáo nhanh</span></div></section><section class="login-form-area"><div class="login-box"><a class="brand" href="login.php"><span class="brand-mark">🌿</span><span><b>FarmCare</b><small>QUẢN LÝ TRANG TRẠI</small></span></a><h2>Chào mừng trở lại</h2><p class="sub">Đăng nhập để tiếp tục quản lý trang trại của bạn.</p><?php if($error!==''): ?><div class="alert alert-error"><?=e($error)?></div><?php endif; ?><?php show_flashes(); ?><form method="post"><?=csrf_field()?><div class="field"><label for="username">Tên đăng nhập</label><input class="input" id="username" name="username" autocomplete="username" required placeholder="Nhập tên đăng nhập" value="<?=e($_POST['username']??'')?>"></div><div class="field"><label for="password">Mật khẩu</label><input class="input" type="password" id="password" name="password" autocomplete="current-password" required placeholder="Nhập mật khẩu"></div><button class="btn btn-primary" type="submit">Đăng nhập vào hệ thống →</button></form></div></section></div></body></html>
