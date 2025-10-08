<?php
ob_start();
session_start();
?>

<?php
$title = "Liên hệ Vegefoods";
include "includes/db_vegefoods.inc";
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';

// Lấy thông tin khách hàng từ session
$maNguoiDung = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$khachHang = [
    'HoTen' => '',
    'DiaChi' => '',
    'DienThoai' => '',
    'Email' => ''
];

if ($maNguoiDung) {
    // Truy vấn thông tin khách hàng từ cơ sở dữ liệu
    $sql = "SELECT HoTen, DiaChi, DienThoai, Email FROM nguoidung WHERE MaNguoiDung = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $maNguoiDung);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $khachHang = $result->fetch_assoc();
    }
}

$hoTen = $khachHang['HoTen'];
$email = $khachHang['Email'];
$loiNhan = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $hoTen = $_POST['hoTen'];
    $email = $_POST['email'];
    $loiNhan = $_POST['loiNhan'];

    // Kiểm tra xem các trường có rỗng không
    if (empty($hoTen) || empty($email) || empty($loiNhan)) {
        $error = "Vui lòng điền đầy đủ thông tin.";
    } else {
        // Thêm dữ liệu vào bảng LienHe
        $sql_insert = "INSERT INTO LienHe (HoTen, Email, LoiNhan) VALUES (?, ?, ?)";
        $stmt_insert = $conn->prepare($sql_insert);
        $stmt_insert->bind_param("sss", $hoTen, $email, $loiNhan);
        $stmt_insert->execute();

        // Gửi email xác nhận
        $mail = new PHPMailer(true);

        try {
            // Cấu hình máy chủ gửi email
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com'; // Thay đổi thành máy chủ SMTP của bạn
            $mail->SMTPAuth = true;
            $mail->Username = 'nguyentai07052004@gmail.com'; // Thay đổi thành email của bạn
            $mail->Password = 'dvylespemjjlkuzv'; // Sử dụng mật khẩu ứng dụng
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
            $mail->Port = 587;
            $mail->CharSet = 'UTF-8';

            // Người gửi và người nhận
            $mail->setFrom('nguyentai07052004@gmail.com', 'VegeFoods');
            $mail->addAddress($email, $hoTen);

            // Nội dung email
            $mail->isHTML(true);
            $mail->Subject = 'Xác nhận liên hệ từ VegeFoods';
            $mail->Body = '
            <!DOCTYPE html>
            <html lang="en">
            <head>
                <meta charset="UTF-8">
                <meta name="viewport" content="width=device-width, initial-scale=1.0">
                <style>
                    body {
                        font-family: Arial, sans-serif;
                        background-color: #f4f4f4;
                        margin: 0;
                        padding: 0;
                    }
                    .container {
                        width: 80%;
                        margin: auto;
                        background-color: #fff;
                        padding: 20px;
                        border-radius: 10px;
                        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
                    }
                    .header {
                        text-align: center;
                        padding: 10px 0;
                        border-bottom: 1px solid #ddd;
                    }
                    .header h1 {
                        margin: 0;
                        color: #333;
                    }
                    .content {
                        padding: 20px;
                    }
                    .content p {
                        line-height: 1.6;
                        color: #333;
                    }
                    .footer {
                        text-align: center;
                        padding: 10px 0;
                        border-top: 1px solid #ddd;
                        margin-top: 20px;
                    }
                    .footer p {
                        margin: 0;
                        color: #777;
                    }
                </style>
            </head>
            <body>
                <div class="container">
                    <div class="header">
                        <h1>VegeFoods</h1>
                    </div>
                    <div class="content">
                        <p>Xin chào ' . htmlspecialchars($hoTen) . ',</p>
                        <p>Cảm ơn bạn đã liên hệ với VegeFoods. Chúng tôi sẽ phản hồi bạn trong thời gian sớm nhất.</p>
                        <p><strong>Nội dung tin nhắn của bạn:</strong></p>
                        <p>' . htmlspecialchars($loiNhan) . '</p>
                    </div>
                    <div class="footer">
                        <p>Trân trọng,</p>
                        <p>VegeFoods Team</p>
                    </div>
                </div>
            </body>
            </html>';

            $mail->send();
            $success = "Liên hệ của bạn đã được gửi thành công.";
        } catch (Exception $e) {
            $error = "Không thể gửi email. Lỗi: {$mail->ErrorInfo}";
        }
    }
}
?>

<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Liên hệ</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
        <li class="breadcrumb-item active text-white">Liên hệ</li>
    </ol>
</div>
<!-- Single Page Header End -->

<!-- Contact Start -->
<div class="container-fluid contact py-5">
    <div class="container py-5">
        <div class="p-5 bg-light rounded">
            <div class="row g-4">
                <div class="col-12">
                    <div class="text-center mx-auto" style="max-width: 700px;">
                        <h1 class="text-primary">Chào mừng bạn đến với trang Liên hệ của chúng tôi!</h1>
                        <p class="mb-4">Chúng tôi luôn sẵn sàng lắng nghe và hỗ trợ bạn. Nếu bạn có bất kỳ thắc mắc nào về sản phẩm, dịch vụ, hoặc cần hỗ trợ đặc biệt, đừng ngần ngại liên hệ với chúng tôi.</p>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="h-100 rounded">
                        <iframe class="rounded w-100" 
                        style="height: 400px;" src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3917.089375169657!2d106.7092793748076!3d10.95662118920331!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3174d751e024b99d%3A0x20b3f9b4c8fdc732!2zVHLGsOG7nW5nIMSQ4bqhaSBo4buNYyBLaW5oIHThur8gLSBL4bu5IHRodeG6rXQgQsOsbmggRMawxqFuZw!5e0!3m2!1svi!2s!4v1730196211011!5m2!1svi!2s" 
                        loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="col-lg-7">
                    <form action="" method="POST" class="">
                        <input type="text" name="hoTen" class="w-100 form-control border-0 py-3 mb-4" placeholder="Your Name" value="<?php echo htmlspecialchars($hoTen); ?>">
                        <input type="email" name="email" class="w-100 form-control border-0 py-3 mb-4" placeholder="Enter Your Email" value="<?php echo htmlspecialchars($email); ?>">
                        <textarea name="loiNhan" class="w-100 form-control border-0 mb-4" rows="5" cols="10" placeholder="Lời nhắn của bạn"></textarea>
                        <button class="w-100 btn form-control border-secondary py-3 bg-white text-primary " type="submit">Submit</button>
                    </form>
                    <?php if (isset($error)): ?>
                        <p style="color: red;"><?php echo $error; ?></p>
                    <?php endif; ?>
                    <?php if (isset($success)): ?>
                        <p style="color: green;"><?php echo $success; ?></p>
                    <?php endif; ?>
                </div>
                <div class="col-lg-5">
                    <div class="d-flex p-4 rounded mb-4 bg-white">
                        <i class="fas fa-map-marker-alt fa-2x text-primary me-4"></i>
                        <div>
                            <h4>Địa chỉ</h4>
                            <p class="mb-2">Khu phố Bình Thuận, 333 Đường Thuận Giao 16, P, Thuận An, Bình Dương, Việt Nam</p>
                        </div>
                    </div>
                    <div class="d-flex p-4 rounded mb-4 bg-white">
                        <i class="fas fa-envelope fa-2x text-primary me-4"></i>
                        <div>
                            <h4>Mail</h4>
                            <p class="mb-2">ktkt.edu.vn</p>
                        </div>
                    </div>
                    <div class="d-flex p-4 rounded bg-white">
                        <i class="fa fa-phone-alt fa-2x text-primary me-4"></i>
                        <div>
                            <h4>SĐT</h4>
                            <p class="mb-2">0977615561</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Contact End -->

<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";
?>