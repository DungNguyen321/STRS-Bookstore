<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

if (empty($_SESSION['Username'])) {
    header('Location: ' . BASE_URL . '/sign.php');
    exit;
}

if (isset($_POST['submit'])) {
    $re_pass = $_POST['re-pass'] ?? '';
    $pass_1 = $_POST['pass-1'] ?? '';
    $pass_2 = $_POST['pass-2'] ?? '';

    if ($pass_1 !== '' && $pass_1 === $pass_2) {
        $username = addslashes($_SESSION['Username']);
        $old = addslashes($re_pass);
        $new = addslashes($pass_1);
        $check = Database::GetData("SELECT Username FROM Users WHERE Username = '$username' AND Password = sha1('$old')", ['row' => 0]);
        if ($check) {
            Database::NonQuery("UPDATE Users SET Password = sha1('$new') WHERE Username = '$username'");
            session_unset();
            session_destroy();
            header('Location: ' . BASE_URL . '/sign.php?password_changed=1');
            exit;
        }
        $message = '<p style="color:#ED5565;">Mật khẩu cũ không hợp lệ</p>';
    } else {
        $message = '<p style="color:#ED5565;">Mật khẩu mới không khớp hoặc đang để trống</p>';
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đổi mật khẩu - STRS Bookstore</title>
    <link rel="icon" href="<?=BASE_URL?>/assets/img/favicon.png" />
    <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/style.css">
</head>
<body class="profile__bg d-flex-center">
    <img class="profile__avatar" src="<?=htmlspecialchars($_SESSION['Avatar'] ?? (BASE_URL . '/assets/img/user.png'))?>" alt="Avatar">
    <div class="profile__form">
        <div class="profile__form--header"><h3>Đổi mật khẩu</h3></div>
        <form class="profile__form--body" method="POST">
            <div class="profile__group"><b>Mật khẩu cũ: </b><input type="password" name="re-pass" required></div>
            <div class="profile__group"><b>Mật khẩu mới: </b><input type="password" name="pass-1" minlength="4" required></div>
            <div class="profile__group"><b>Nhập lại mật khẩu mới: </b><input type="password" name="pass-2" minlength="4" required></div>
            <div class="profile__group d-flex-center"><div>
                <input class="btn" name="submit" type="submit" value="Đổi mật khẩu">
                <a class="btn" href="<?=BASE_URL?>/profile.php">Thông tin cá nhân</a>
                <a class="btn" href="<?=BASE_URL?>/">Trang chủ</a>
            </div></div>
        </form>
        <?=isset($message) ? '<div class="profile__form--footer">'.$message.'</div>' : ''?>
    </div>
</body>
</html>
