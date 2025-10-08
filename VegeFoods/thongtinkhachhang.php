<?php
include 'includes/db_vegefoods.inc';

// Lấy thông tin người dùng từ session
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
?>

<div class="col-md-12 col-lg-6 col-xl-7">
    <div class="row">
        <div class="form-item w-100">
            <label class="form-label my-3">Họ Tên<sup>*</sup></label>
            <input type="text" class="form-control" value="<?php echo htmlspecialchars($khachHang['HoTen']); ?>">
        </div>
    </div>
    <div class="form-item">
        <label class="form-label my-3">Địa chỉ <sup>*</sup></label>
        <input type="text" class="form-control" placeholder="House Number Street Name"
            value="<?php echo htmlspecialchars($khachHang['DiaChi']); ?>">
    </div>
    <div class="form-item">
        <label class="form-label my-3">Số điện thoại<sup>*</sup></label>
        <input type="tel" class="form-control" value="<?php echo htmlspecialchars($khachHang['DienThoai']); ?>">
    </div>
    <div class="form-item">
        <label class="form-label my-3">Email<sup>*</sup></label>
        <input type="email" class="form-control" value="<?php echo htmlspecialchars($khachHang['Email']); ?>">
    </div>
    <hr>
    <div class="form-item">
        <textarea name="text" class="form-control" spellcheck="false" cols="30" rows="11"
            placeholder="Mô tả chi tiết"></textarea>
    </div>
</div>