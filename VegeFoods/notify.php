<?php
// notify.php

// Nhận dữ liệu từ MoMo
$data = file_get_contents('php://input');
$decodedData = json_decode($data, true);

// Kiểm tra trạng thái thanh toán
if ($decodedData['status'] == 'success') {
    // Cập nhật trạng thái đơn hàng trong cơ sở dữ liệu
    $orderId = $decodedData['orderId'];
    // Kết nối cơ sở dữ liệu và cập nhật trạng thái đơn hàng
    $conn = mysqli_connect("localhost", "username", "password", "database");
    $sql = "UPDATE orders SET status = 'paid' WHERE order_id = '$orderId'";
    mysqli_query($conn, $sql);
    mysqli_close($conn);
}
?>