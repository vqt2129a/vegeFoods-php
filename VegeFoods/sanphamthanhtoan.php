<?php
include 'includes/db_vegefoods.inc';

// Kiểm tra xem giỏ hàng đã có session chưa
$gioHang = isset($_SESSION['gioHang']) ? $_SESSION['gioHang'] : [];

// Kiểm tra và áp dụng giảm giá tự động
$discount = 0;
foreach ($gioHang as $maSanPham => $sanPham) {
    $sql_giamgia = "SELECT * FROM giamgia WHERE MaSanPham = ? AND start_date <= NOW() AND end_date >= NOW()";
    $stmt = $conn->prepare($sql_giamgia);
    $stmt->bind_param("i", $maSanPham);
    $stmt->execute();
    $result_giamgia = $stmt->get_result();
    if ($result_giamgia->num_rows > 0) {
        $giamgia = $result_giamgia->fetch_assoc();
        if ($giamgia['discount_type'] == 'percentage') {
            $discount += $sanPham['soLuong'] * $sanPham['giaSanPham'] * ($giamgia['discount_value'] / 100);
        } else {
            $discount += $sanPham['soLuong'] * $giamgia['discount_value'];
        }
    }
}

// Tính toán tổng số tiền
$subtotal = 0;
foreach ($gioHang as $maSanPham => $sanPham) {
    $subtotal += $sanPham['soLuong'] * $sanPham['giaSanPham'];
}
$total = $subtotal - $discount;
?>
<div class="col-md-12 col-lg-6 col-xl-5">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th scope="col">Sản phẩm</th>
                    <th scope="col">Tên</th>
                    <th scope="col">Giá</th>
                    <th scope="col">Số Lượng</th>
                    <th scope="col">Tổng</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gioHang as $maSanPham => $sanPham): ?>
                    <?php
                    // Truy vấn thông tin sản phẩm từ cơ sở dữ liệu
                    $sql = "SELECT * FROM sanpham WHERE MaSanPham = ?";
                    $stmt = $conn->prepare($sql);
                    $stmt->bind_param("i", $maSanPham);
                    $stmt->execute();
                    $result = $stmt->get_result();
                    $sanPhamDetail = $result->fetch_assoc();
                    ?>
                    <tr>
                        <th scope="row">
                            <div class="d-flex align-items-center mt-2">
                                <img src="img/<?php echo $sanPhamDetail['hinhanh']; ?>" class="img-fluid rounded-circle"
                                    style="width: 90px; height: 90px;" alt="">
                            </div>
                        </th>
                        <td class="py-5"><?php echo $sanPhamDetail['TenSanPham']; ?></td>
                        <td class="py-5">$<?php echo number_format($sanPhamDetail['Gia'], 2); ?></td>
                        <td class="py-5"><?php echo $sanPham['soLuong']; ?></td>
                        <td class="py-5">$<?php echo number_format($sanPhamDetail['Gia'] * $sanPham['soLuong'], 2); ?></td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th scope="row"></th>
                    <td class="py-5"></td>
                    <td class="py-5"></td>
                    <td class="py-5">
                        <p class="mb-0 text-dark py-3">Tổng cộng</p>
                    </td>
                    <td class="py-5">
                        <div class="py-3 border-bottom border-top">
                            <p class="mb-0 text-dark">$<?php echo number_format($subtotal, 2); ?></p>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th scope="row"></th>
                    <td class="py-5"></td>
                    <td class="py-5"></td>
                    <td class="py-5">
                        <p class="mb-0 text-dark py-3">Giảm giá</p>
                    </td>
                    <td class="py-5">
                        <div class="py-3 border-bottom border-top">
                            <p class="mb-0 text-dark">$<?php echo number_format($discount, 2); ?></p>
                        </div>
                    </td>
                </tr>
                <tr>
                    <th scope="row"></th>
                    <td class="py-5">
                        <p class="mb-0 text-dark text-uppercase py-3">Tổng</p>
                    </td>
                    <td class="py-5"></td>
                    <td class="py-5"></td>
                    <td class="py-5">
                        <div class="py-3 border-bottom border-top">
                            <p class="mb-0 text-dark">$<?php echo number_format($total, 2); ?></p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
