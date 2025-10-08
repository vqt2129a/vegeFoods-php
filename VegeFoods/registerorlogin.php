<?php
ob_start();
session_start();
include 'includes/db_vegefoods.inc';

$login_error = '';
$register_error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['login'])) {
        // Xử lý đăng nhập
        $username = $_POST['username'];
        $password = $_POST['password'];

        $sql = "SELECT * FROM nguoidung WHERE TaiKhoan = ? AND MatKhau = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ss", $username, $password);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $_SESSION['user_id'] = $user['MaNguoiDung'];
            $_SESSION['user_name'] = $user['HoTen'];
            $_SESSION['user_type'] = $user['LoaiTaiKhoan'];

            if ($user['LoaiTaiKhoan'] == 'admin') {
                header('Location: admin.php');
            } else {
                header('Location: index.php');
            }
            exit();
        } else {
            $login_error = 'Sai tên đăng nhập hoặc mật khẩu.';
        }
    } elseif (isset($_POST['register'])) {
        // Xử lý đăng ký
        $hoten = $_POST['hoten'];
        $username = $_POST['username'];
        $password = $_POST['password'];
        $email = $_POST['email'];
        $diachi = $_POST['diachi'];
        $dienthoai = $_POST['dienthoai'];
        $ngaysinh = $_POST['ngaysinh'];

        // Kiểm tra xem tài khoản đã tồn tại chưa
        $sql = "SELECT * FROM nguoidung WHERE TaiKhoan = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $register_error = 'Tài khoản đã tồn tại.';
        } else {
            // Thêm người dùng mới vào cơ sở dữ liệu
            $sql = "INSERT INTO nguoidung (HoTen, TaiKhoan, MatKhau, Email, DiaChi, DienThoai, NgaySinh, LoaiTaiKhoan) VALUES (?, ?, ?, ?, ?, ?, ?, 'khach_hang')";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssss", $hoten, $username, $password, $email, $diachi, $dienthoai, $ngaysinh);
            if ($stmt->execute()) {
                header('Location: registerorlogin.php');
                exit();
            } else {
                $register_error = 'Đăng ký không thành công. Vui lòng thử lại.';
            }
        }
    }
}
?>
<style>
    .slide-up {
        transform: translateY(-100%);
        transition: transform 0.5s ease-in-out;
    }
    .form-row {
        display: flex;
        justify-content: space-between;
    }
    .form-row .group {
        flex: 1;
        margin-right: 10px;
    }
    .form-row .group:last-child {
        margin-right: 0;
    }
</style>
<div class="content">
    <div class="login-wrap">
        <div class="login-html">
            <input id="tab-1" type="radio" name="tab" class="sign-in" checked><label for="tab-1" class="tab">Sign In</label>
            <input id="tab-2" type="radio" name="tab" class="sign-up"><label for="tab-2" class="tab">Sign Up</label>
            <div class="login-form">
                <div class="sign-in-htm">
                    <form method="POST" action="">
                        <div class="group">
                            <label for="user" class="label">Username</label>
                            <input id="user" name="username" type="text" class="input">
                        </div>
                        <div class="group">
                            <label for="pass" class="label">Password</label>
                            <input id="pass" name="password" type="password" class="input" data-type="password">
                        </div>
                        <div class="group">
                            <input id="check" type="checkbox" class="check" checked>
                            <label for="check"><span class="icon"></span> Keep me Signed in</label>
                        </div>
                        <div class="group">
                            <input type="submit" name="login" class="button" value="Sign In">
                        </div>
                        <?php if ($login_error): ?>
                            <div class="error"><?php echo $login_error; ?></div>
                        <?php endif; ?>
                        <div class="hr"></div>
                        <div class="foot-lnk">
                            <a href="#forgot">Forgot Password?</a>
                        </div>
                    </form>
                </div>
                <div class="sign-up-htm">
                    <form method="POST" action="">
                        <div class="group">
                            <label for="hoten" class="label">Full Name</label>
                            <input id="hoten" name="hoten" type="text" class="input">
                        </div>
                        <div class="group">
                            <label for="user" class="label">Username</label>
                            <input id="user" name="username" type="text" class="input">
                        </div>
                        <div class="group">
                            <label for="pass" class="label">Password</label>
                            <input id="pass" name="password" type="password" class="input" data-type="password">
                        </div>
                        <div class="group">
                            <label for="email" class="label">Email</label>
                            <input id="email" name="email" type="email" class="input">
                        </div>
                        <div class="group">
                            <label for="diachi" class="label">Address</label>
                            <input id="diachi" name="diachi" type="text" class="input">
                        </div>
                        <div class="form-row">
                            <div class="group">
                                <label for="dienthoai" class="label">Phone Number</label>
                                <input id="dienthoai" name="dienthoai" type="text" class="input">
                            </div>
                            <div class="group">
                                <label for="ngaysinh" class="label">Date of Birth</label>
                                <input id="ngaysinh" name="ngaysinh" type="date" class="input">
                            </div>
                        </div>
                        <div class="group">
                            <input type="submit" name="register" class="button" value="Sign Up">
                        </div>
                        <?php if ($register_error): ?>
                            <div class="error"><?php echo $register_error; ?></div>
                        <?php endif; ?>
                        <div class="hr"></div>
                        <div class="foot-lnk">
                            <label for="tab-1">Already Member?</label>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";
?>