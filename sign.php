<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/config/database.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['SignIn'])) {
        $username = addslashes(trim($_POST['username'] ?? ''));
        $password = addslashes($_POST['password'] ?? '');
        $users = Database::GetData("SELECT * FROM users WHERE (Username = '$username' OR Phone = '$username' OR Email = '$username') AND Password = sha1('$password') AND Status = 1");
        if (!empty($users)) {
            $user = $users[0];
            $_SESSION['Username'] = $user['Username'];
            $_SESSION['DisplayName'] = ($user['Fullname'] ?? '') !== '' ? $user['Fullname'] : $user['Username'];
            $_SESSION['Avatar'] = !empty($user['Avatar']) ? $user['Avatar'] : BASE_URL . '/assets/img/user.png';
            $_SESSION['Role'] = (int)$user['AccountTypeID'];
            header('Location: ' . (((int)$user['AccountTypeID'] === 1 || (int)$user['AccountTypeID'] === 2) ? BASE_URL . '/admin/index.php' : BASE_URL . '/index.php'));
            exit;
        }
        $message = "<p style='color:#dc3545'>Tên đăng nhập hoặc mật khẩu không hợp lệ!</p>";
    } elseif (isset($_POST['SignUp'])) {
        $usernameRaw = trim($_POST['username'] ?? '');
        $password1Raw = $_POST['password1'] ?? '';
        $password2Raw = $_POST['password2'] ?? '';
        $emailRaw = trim($_POST['email'] ?? '');
        $username = addslashes($usernameRaw);
        $password1 = addslashes($password1Raw);
        $email = addslashes($emailRaw);

        if ($usernameRaw === '' || $password1Raw === '' || $emailRaw === '') {
            $message = "<p style='color:#dc3545'>Vui lòng nhập đầy đủ thông tin.</p>";
        } elseif ($password1Raw !== $password2Raw) {
            $message = "<p style='color:#dc3545'>Mật khẩu không khớp!</p>";
        } else {
            $exists = Database::GetData("SELECT Username FROM users WHERE Username = '$username' OR Email = '$email'", ['row' => 0]);
            if ($exists) {
                $message = "<p style='color:#dc3545'>Tên đăng nhập hoặc email đã tồn tại.</p>";
            } elseif (Database::NonQuery("INSERT INTO users (Username, Password, Fullname, Phone, Email, Avatar, Money, Status, CreatedAt, AccountTypeID) VALUES ('$username', sha1('$password1'), '', '', '$email', '', 0, 1, NOW(3), 3)")) {
                $message = "<p style='color:#0d6efd'>Đăng ký thành công. Bạn có thể đăng nhập ngay.</p>";
            } else {
                $message = "<p style='color:#dc3545'>Đăng ký thất bại.</p>";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <script src="https://kit.fontawesome.com/64d58efce2.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="<?=BASE_URL?>/assets/css/sign.css" />
    <title>Đăng ký và đăng nhập - STRS Bookstore</title>
    <link rel="icon" href="<?=BASE_URL?>/assets/img/favicon.png" />
</head>
<body>
    <div class="container">
        <div class="forms-container">
            <div class="signin-signup">
                <form action="<?=BASE_URL?>/sign.php" method="POST" class="sign-in-form">
                    <h2 class="title">Đăng nhập</h2>
                    <div class="input-field"><i class="fas fa-user"></i><input name="username" type="text" placeholder="Tài khoản / Email / Điện thoại" required /></div>
                    <div class="input-field"><i class="fas fa-lock"></i><input name="password" type="password" placeholder="Mật khẩu" required /></div>
                    <?=$message?>
                    <input name="SignIn" type="submit" value="Đăng nhập" class="btn solid" />
                </form>
                <form action="<?=BASE_URL?>/sign.php" method="POST" class="sign-up-form">
                    <h2 class="title">Đăng ký</h2>
                    <div class="input-field"><i class="fas fa-user"></i><input name="username" type="text" placeholder="Tên đăng nhập" required /></div>
                    <div class="input-field"><i class="fas fa-lock"></i><input name="password1" type="password" placeholder="Mật khẩu" required /></div>
                    <div class="input-field"><i class="fas fa-lock"></i><input name="password2" type="password" placeholder="Nhập lại mật khẩu" required /></div>
                    <div class="input-field"><i class="fas fa-envelope"></i><input name="email" type="email" placeholder="yourmail@gmail.com" required /></div>
                    <?=$message?>
                    <input name="SignUp" type="submit" class="btn" value="Đăng ký" />
                </form>
            </div>
        </div>
        <div class="panels-container">
            <div class="panel left-panel">
                <div class="content"><h3>Thành viên mới?</h3><p>Nếu bạn chưa có tài khoản. Hãy tạo ngay một tài khoản và tham gia cùng chúng tôi nào!</p><button class="btn transparent" id="sign-up-btn">Đăng ký</button></div>
                <img src="<?=BASE_URL?>/assets/img/log.svg" class="image" alt="Đăng ký" />
            </div>
            <div class="panel right-panel">
                <div class="content"><h3>Xin chào!</h3><p>Nếu bạn đã có tài khoản. Hãy đăng nhập vào để bắt đầu mua hàng!</p><button class="btn transparent" id="sign-in-btn">Đăng nhập</button></div>
                <img src="<?=BASE_URL?>/assets/img/register.svg" class="image" alt="Đăng nhập" />
            </div>
        </div>
    </div>
    <script src="<?=BASE_URL?>/assets/js/sign.js"></script>
</body>
</html>
