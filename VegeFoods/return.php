<?php
// return.php

// Kiểm tra trạng thái thanh toán từ MoMo
$status = $_GET['status'] ?? '';

// Hiển thị thông báo cho người dùng
if ($status == 'success') {
    echo "Thanh toán thành công! Cảm ơn bạn đã mua sắm tại VegeFoods.";
} else {
    echo "Thanh toán không thành công. Vui lòng thử lại.";
}
?>