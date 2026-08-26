<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/config/Helper.php';

if (empty($_SESSION['Username'])) {
    header('Location: ' . BASE_URL . '/sign.php');
    exit;
}

if (isset($_POST['submit'])) {
    if (!empty($_FILES['avatar']['name']) && isset($_FILES['avatar']['tmp_name'])) {
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png','image/gif'=>'gif','image/webp'=>'webp'];
        $mime = function_exists('mime_content_type') ? mime_content_type($_FILES['avatar']['tmp_name']) : '';
        if (isset($allowed[$mime]) && $_FILES['avatar']['error'] === UPLOAD_ERR_OK) {
            $uploadDir = __DIR__ . '/uploads';
            if (!is_dir($uploadDir)) { mkdir($uploadDir, 0775, true); }
            $filename = uniqid('avatar_', true) . '.' . $allowed[$mime];
            $imagePath = '/uploads/' . $filename;
            if (move_uploaded_file($_FILES['avatar']['tmp_name'], $uploadDir . '/' . $filename)) {
                Database::NonQuery("UPDATE Users SET Avatar = '" . addslashes($imagePath) . "' WHERE Username = '" . addslashes($_SESSION['Username']) . "'");
                $_SESSION['Avatar'] = BASE_URL . $imagePath;
            }
        }
    }

    $fullname = trim($_POST['fullname'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $username = addslashes($_SESSION['Username']);
    $fullnameSql = addslashes($fullname);
    $phoneSql = addslashes($phone);
    $emailSql = addslashes($email);

    if (Database::NonQuery("UPDATE Users SET Fullname = '$fullnameSql', Phone = '$phoneSql', Email = '$emailSql' WHERE Username = '$username'")) {
        $_SESSION['DisplayName'] = $fullname !== '' ? $fullname : $_SESSION['Username'];
        header('Location: ' . BASE_URL . '/profile.php?updated=1');
        exit;
    }
}

$sql = "SELECT * FROM Users, Account_Types WHERE Users.AccountTypeID = Account_Types.AccountTypeID AND Username = '" . addslashes($_SESSION['Username']) . "'";
$user = Database::GetData($sql, ['row' => 0]);
if (!$user) {
    session_unset();
    session_destroy();
    header('Location: ' . BASE_URL . '/sign.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin cá nhân - STRS Bookstore</title>
    <link rel="icon" href="<?=BASE_URL?>/assets/img/favicon.png" />
    <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/style.css">
</head>
<body class="profile__bg d-flex-center">
    <img class="profile__avatar" src="<?=htmlspecialchars($_SESSION['Avatar'] ?? (BASE_URL . '/assets/img/user.png'))?>" alt="Avatar">
    <div class="profile__form">
        <div class="profile__form--header"><h3>Thông tin cá nhân</h3></div>
        <?php if (isset($_GET['updated'])): ?><div class="profile__form--footer"><p style="color:#48CFAD;">Cập nhật thông tin cá nhân thành công</p></div><?php endif; ?>
        <form class="profile__form--body" method="POST" enctype="multipart/form-data">
            <div class="profile__group"><b>Tên đăng nhập: </b><input type="text" value="<?=htmlspecialchars($user['Username'])?>" disabled></div>
            <div class="profile__group"><b>Họ tên: </b><input type="text" name="fullname" value="<?=htmlspecialchars($user['Fullname'] ?? '')?>"></div>
            <div class="profile__group"><b>Số điện thoại: </b><input type="text" name="phone" value="<?=htmlspecialchars($user['Phone'] ?? '')?>"></div>
            <div class="profile__group"><b>Email: </b><input type="email" name="email" value="<?=htmlspecialchars($user['Email'] ?? '')?>"></div>
            <div class="profile__group"><b>Ảnh đại diện: </b><input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp"></div>
            <div class="profile__group"><span><b>Ngày tạo tài khoản: </b><?=date_format(new DateTime($user['CreatedAt']), 'd-m-Y')?></span></div>
            <div class="profile__group"><span><b>Loại tài khoản: </b><?=htmlspecialchars($user['AccountTypeName'])?></span></div>
            <div class="profile__group d-flex-center"><div>
                <input class="btn" name="submit" type="submit" value="Cập nhật">
                <a class="btn" href="<?=BASE_URL?>/change-password.php">Đổi mật khẩu</a>
                <a class="btn" href="<?=BASE_URL?>/">Trang chủ</a>
            </div></div>
        </form>
    </div>
</body>
</html>
