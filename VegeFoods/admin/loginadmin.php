<?php
ob_start();
session_start();
include '../includes/db_vegefoods.inc';

function GetMD5($str) {
    return strtolower(md5($str));
}

$thongbao = "";
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['TenDN'];
    $password = GetMD5($_POST['Matkhau']);

    if (empty($username) || empty($password)) {
        $thongbao = "Tên đăng nhập và mật khẩu không được để trống!";
    } else {
        $sql = "SELECT * FROM admin WHERE TenDN = '$username' AND MatKhau = '$password'";
        $result = mysqli_query($conn, $sql);

        if (mysqli_num_rows($result) == 0) {
            $thongbao = "Tên đăng nhập hoặc mật khẩu không đúng";
        } else {
            $_SESSION['user'] = mysqli_fetch_assoc($result);
            $thongbao = "Đăng nhập thành công!";

            $remember = isset($_POST['remember']) ? true : false;

            if ($remember) {
                $expire = time() + 60 * 60 * 24 * 30;
                setcookie('username', $username, $expire);
                setcookie('password', $password, $expire);
            } else {
                if (isset($_COOKIE['username'])) {
                    setcookie('username', '', time() - 3600);
                    setcookie('password', '', time() - 3600);
                }
            }
            header('Location: Admin.php');
        }
    }
}
?>

    <title>Admin Login - Vegefoods</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #82c91e, #51cf66);
            min-height: 100vh;
        }
        .login-container {
            margin-top: 5%;
        }
        .login-card {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            padding: 2rem;
        }
        .login-header {
            text-align: center;
            margin-bottom: 2rem;
        }
        .login-header img {
            width: 80px;
            margin-bottom: 1rem;
        }
        .login-header h2 {
            color: #2c3e50;
            font-weight: 600;
        }
        .form-control {
            border-radius: 10px;
            padding: 0.8rem 1rem;
            border: 1px solid #e9ecef;
            margin-bottom: 1rem;
        }
        .form-control:focus {
            box-shadow: 0 0 0 0.2rem rgba(130, 201, 30, 0.25);
            border-color: #82c91e;
        }
        .input-group-text {
            background: transparent;
            border-right: none;
        }
        .input-group .form-control {
            border-left: none;
        }
        .btn-login {
            background: #82c91e;
            border: none;
            padding: 0.8rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.3s;
        }
        .btn-login:hover {
            background: #74b816;
            transform: translateY(-2px);
        }
        .remember-me {
            color: #6c757d;
        }
        .alert {
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }
    </style>

    <div class="container login-container">
        <div class="row justify-content-center">
            <div class="col-md-5">
                <div class="login-card">
                    <div class="login-header">
                        <img src="../img/logo.jpg" alt="Vegefoods Logo" class="mb-4">
                        <h2>Đăng nhập Admin</h2>
                        <p class="text-muted">Vui lòng đăng nhập để tiếp tục</p>
                    </div>

                    <?php if (!empty($thongbao)): ?>
                        <div class="alert <?php echo strpos($thongbao, 'thành công') !== false ? 'alert-success' : 'alert-danger'; ?> alert-dismissible fade show">
                            <i class="fas <?php echo strpos($thongbao, 'thành công') !== false ? 'fa-check-circle' : 'fa-exclamation-circle'; ?> me-2"></i>
                            <?php echo $thongbao; ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <form action="loginadmin.php" method="post">
                        <div class="input-group mb-3">
                            <span class="input-group-text">
                                <i class="fas fa-user"></i>
                            </span>
                            <input type="text" class="form-control" id="username" name="TenDN" 
                                placeholder="Tên đăng nhập" required 
                                value="<?php echo isset($_COOKIE['username']) ? $_COOKIE['username'] : ''; ?>">
                        </div>

                        <div class="input-group mb-4">
                            <span class="input-group-text">
                                <i class="fas fa-lock"></i>
                            </span>
                            <input type="password" class="form-control" id="password" name="Matkhau" 
                                placeholder="Mật khẩu" required>
                        </div>

                        <div class="form-check mb-4">
                            <input type="checkbox" class="form-check-input" id="remember" name="remember"
                                <?php echo isset($_COOKIE['username']) ? 'checked' : ''; ?>>
                            <label class="form-check-label remember-me" for="remember">
                                Ghi nhớ đăng nhập
                            </label>
                        </div>

                        <button type="submit" class="btn btn-login btn-primary w-100">
                            <i class="fas fa-sign-in-alt me-2"></i>Đăng nhập
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
