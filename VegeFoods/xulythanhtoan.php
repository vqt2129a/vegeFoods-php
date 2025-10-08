<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer-master/src/Exception.php';
require 'PHPMailer-master/src/PHPMailer.php';
require 'PHPMailer-master/src/SMTP.php';
require 'phpqrcode/qrlib.php'; // Thêm dòng này để sử dụng thư viện QR code

include 'includes/db_vegefoods.inc';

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

// Kiểm tra xem email có hợp lệ không
if (empty($khachHang['Email']) || !filter_var($khachHang['Email'], FILTER_VALIDATE_EMAIL)) {
    die("Địa chỉ email không hợp lệ.");
}

// Lấy thông tin sản phẩm từ giỏ hàng
$gioHang = isset($_SESSION['gioHang']) ? $_SESSION['gioHang'] : [];
$subtotal = 0;
$discount = 0; // Giả sử bạn có logic tính giảm giá
$total = 0;

foreach ($gioHang as $sanPham) {
    $subtotal += $sanPham['giaSanPham'] * $sanPham['soLuong'];
}
$total = $subtotal - $discount;

// Chuyển đổi số tiền từ USD sang VND
$exchangeRate = 23000; // Tỷ giá hối đoái hiện tại: 1 USD = 23,000 VND
$totalVND = $total * $exchangeRate;

// Thêm dữ liệu vào bảng dondathang
$ngayDat = date('Y-m-d H:i:s');
$ngayGiao = date('Y-m-d H:i:s', strtotime('+7 days')); // Giả sử ngày giao hàng là 7 ngày sau ngày đặt
$daThanhToan = 0; // Giả sử chưa thanh toán
$tinhTrangGiaoHang = 'chua_giao'; // Giả sử tình trạng giao hàng là chưa giao

$sql_insert = "INSERT INTO dondathang (MaNguoiDung, DaThanhToan, TinhTrangGiaoHang, NgayDat, NgayGiao) VALUES (?, ?, ?, ?, ?)";
$stmt_insert = $conn->prepare($sql_insert);
$stmt_insert->bind_param("iisss", $maNguoiDung, $daThanhToan, $tinhTrangGiaoHang, $ngayDat, $ngayGiao);
$stmt_insert->execute();

// Lấy mã đơn đặt hàng vừa được tạo
$maDonDatHang = $stmt_insert->insert_id;

// Thêm dữ liệu vào bảng chitietdathang
foreach ($gioHang as $sanPham) {
    $maSanPham = $sanPham['maSanPham'];
    $soLuong = $sanPham['soLuong'];
    $donGia = $sanPham['giaSanPham'];

    $sql_insert_chitiet = "INSERT INTO chitietdathang (MaDonDatHang, MaSanPham, SoLuong, DonGia) VALUES (?, ?, ?, ?)";
    $stmt_insert_chitiet = $conn->prepare($sql_insert_chitiet);
    $stmt_insert_chitiet->bind_param("iiii", $maDonDatHang, $maSanPham, $soLuong, $donGia);
    $stmt_insert_chitiet->execute();
}

// Tạo link thanh toán MoMo với số tiền và nội dung chuyển khoản
$momoLink = "https://me.momo.vn/X5IzT8smsofPCaTKu6TMtE?amount=$totalVND&orderId=$maDonDatHang&orderInfo=Thanh toán đơn hàng tại VegeFoods";

// Mã hóa link thanh toán vào QR code
$qrCodeFile = 'qrcodes/payment_' . $maNguoiDung . '.png';
QRcode::png($momoLink, $qrCodeFile, QR_ECLEVEL_L, 4);

// Tải hình ảnh QR code lên Imgur
$clientId = 'a6ff93a9d38953f'; // Client ID của bạn từ Imgur
$imageData = file_get_contents($qrCodeFile);
$base64 = base64_encode($imageData);

$options = [
    'http' => [
        'method' => 'POST',
        'header' => "Authorization: Client-ID $clientId\r\n" .
            "Content-Type: application/x-www-form-urlencoded\r\n",
        'content' => http_build_query(['image' => $base64])
    ]
];

$context = stream_context_create($options);
$response = file_get_contents('https://api.imgur.com/3/image', false, $context);
$responseData = json_decode($response, true);

if ($responseData['success']) {
    $qrCodeUrl = $responseData['data']['link'];
} else {
    die("Không thể tải hình ảnh lên Imgur.");
}

$mail = new PHPMailer(true);

try {
    // Cấu hình máy chủ gửi email
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com'; // Thay đổi thành máy chủ SMTP của bạn
    $mail->SMTPAuth = true;
    $mail->Username = 'nguyentai07052004@gmail.com'; // Thay đổi thành email của bạn
    $mail->Password = 'dvylespemjjlkuzv'; // Sử dụng mật ứng dụng
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';

    // Người gửi và người nhận
    $mail->setFrom('nguyentai07052004@gmail.com', 'VegeFoods');
    $mail->addAddress($khachHang['Email'], $khachHang['HoTen']);

    // Nội dung email
    $mail->isHTML(true);
    $mail->Subject = 'Xác nhận đơn hàng từ VegeFoods';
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
            .order-details {
                margin: 20px 0;
            }
            .order-details table {
                width: 100%;
                border-collapse: collapse;
            }
            .order-details table, .order-details th, .order-details td {
                border: 1px solid #ddd;
            }
            .order-details th, .order-details td {
                padding: 8px;
                text-align: left;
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
                <p>Xin chào ' . htmlspecialchars($khachHang['HoTen']) . ',</p>
                <p>Cảm ơn bạn đã đặt hàng tại VegeFoods. Dưới đây là thông tin đơn hàng của bạn:</p>
                <div class="order-details">
                    <p><strong>Mã đơn hàng của quý khách là:</strong> ' . $maDonDatHang . '</p>
                    <p><strong>Ngày đặt hàng:</strong> ' . $ngayDat . '</p>
                    <p>Chúng tôi sẽ liên hệ quý khách trong thời gian sớm nhất.</p>
                    <p><strong>Chi tiết đơn hàng:</strong></p>
                    <table>
                        <thead>
                            <tr>
                                <th>Tên sản phẩm</th>
                                <th>Số lượng</th>
                                <th>Đơn giá ($)</th>
                                <th>Thành tiền ($)</th>
                            </tr>
                        </thead>
                        <tbody>';
                        foreach ($gioHang as $sanPham) {
                            $thanhTien = $sanPham['giaSanPham'] * $sanPham['soLuong'];
                            $mail->Body .= '<tr>
                                <td>' . htmlspecialchars($sanPham['tenSanPham']) . '</td>
                                <td>' . $sanPham['soLuong'] . '</td>
                                <td>' . number_format($sanPham['giaSanPham'], 0, '', ',') . ' $</td>
                                <td>' . number_format($thanhTien, 0, '', ',') . ' $</td>
                            </tr>';
                        }
    $mail->Body .= '
                        </tbody>
                    </table>
                    <p><strong>Tổng số tiền:</strong> ' . number_format($totalVND, 0, '', ',') . ' VNĐ</p>
                    <p><strong>Địa chỉ giao hàng:</strong> ' . htmlspecialchars($khachHang['DiaChi']) . '</p>
                    <p><strong>Số điện thoại:</strong> ' . htmlspecialchars($khachHang['DienThoai']) . '</p>
                </div>
                <p>Cảm ơn bạn đã mua sắm tại VegeFoods.</p>
                <p><strong>QR Code để thanh toán:</strong></p>
                <img src="' . $qrCodeUrl . '" alt="QR Code để thanh toán">
            </div>
            <div class="footer">
                <p>Trân trọng,</p>
                <p>VegeFoods Team</p>
            </div>
        </div>
    </body>
    </html>';

    $mail->send();
    // Xóa giỏ hàng sau khi đặt hàng thành công
    unset($_SESSION['gioHang']);
    echo "<script>alert('Đơn hàng của bạn đã được xử lý thành công. Vui lòng kiểm tra email để biết thêm chi tiết.'); window.location.href='index.php';</script>";
} catch (Exception $e) {
    echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
?>