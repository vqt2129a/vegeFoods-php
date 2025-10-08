<?php
include 'includes/db_vegefoods.inc';

// Kiểm tra xem giỏ hàng đã có session chưa
$gioHang = isset($_SESSION['gioHang']) ? $_SESSION['gioHang'] : [];

// Xử lý yêu cầu cập nhật giỏ hàng
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_cart'])) {
    foreach ($_POST['soLuong'] as $maSanPham => $soLuong) {
        if (isset($gioHang[$maSanPham])) {
            $gioHang[$maSanPham]['soLuong'] = $soLuong;
        }
    }
    $_SESSION['gioHang'] = $gioHang;
}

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

// Trả về kết quả dưới dạng JSON nếu yêu cầu là AJAX
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ajax'])) {
    echo json_encode([
        'subtotal' => number_format($subtotal, 2),
        'discount' => number_format($discount, 2),
        'total' => number_format($total, 2)
    ]);
    exit;
}
?>

<div class="col-8"></div>
<div class="col-sm-8 col-md-7 col-lg-6 col-xl-4">
    <div class="bg-light rounded">
        <div class="p-4">
            <h1 class="display-6 mb-4">Tổng quan giỏ hàng</h1>
            <div class="d-flex justify-content-between mb-4">
                <h5 class="mb-0 me-4">Tổng cộng:</h5>
                <p class="mb-0" id="subtotal">$<?php echo number_format($subtotal, 2); ?></p>
            </div>
            <div class="d-flex justify-content-between">
                <h5 class="mb-0 me-4">Giảm giá</h5>
                <div class="">
                    <p class="mb-0" id="discount">$<?php echo number_format($discount, 2); ?></p>
                </div>
            </div>
        </div>
        <div class="py-4 mb-4 border-top border-bottom d-flex justify-content-between">
            <h5 class="mb-0 ps-4 me-4">Tổng</h5>
            <p class="mb-0 pe-4" id="total">$<?php echo number_format($total, 2); ?></p>
        </div>
        <form method="POST" action="" id="cart-form">
            <?php foreach ($gioHang as $maSanPham => $sanPham): ?>
                <input type="hidden" name="soLuong[<?php echo $maSanPham; ?>]" value="<?php echo $sanPham['soLuong']; ?>">
            <?php endforeach; ?>
        </form>
        <button class="btn border-secondary rounded-pill px-4 py-3 text-primary text-uppercase mb-4 ms-4"
            type="button" id="proceed-checkout">Đặt hàng</button>
    </div>
</div>
<script>
    $(document).ready(function() {
    // Tự động cập nhật tổng số tiền khi trang được tải
    var formData = $('#cart-form').serialize() + '&ajax=1';
    $.post('', formData, function(response) {
        var data = JSON.parse(response);
        $('#subtotal').text('$' + data.subtotal);
        $('#discount').text('$' + data.discount);
        $('#total').text('$' + data.total);
    });
});
</script>
