<?php
include 'includes/db_vegefoods.inc';
ob_start();
session_start();

// Kiểm tra trạng thái đăng nhập của người dùng
if (!isset($_SESSION['user_id']) || $_SESSION['user_id'] == 0) {
    // Chuyển hướng đến trang đăng ký hoặc đăng nhập nếu chưa đăng nhập
    header('Location: registerorlogin.php');
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    $sql = "SELECT * FROM sanpham WHERE MaSanPham = '$id'";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);

    if ($row) {
        // Kiểm tra xem giỏ hàng đã có session chưa
        if (isset($_SESSION['gioHang'])) {
            $cart = $_SESSION['gioHang'];

            // Kiểm tra sản phẩm đã có trong giỏ hàng chưa
            if (array_key_exists($id, $cart)) {
                // Nếu có thì tăng số lượng
                $_SESSION['gioHang'][$id]['soLuong']++;
            } else {
                // Nếu chưa thì thêm vào giỏ hàng
                $_SESSION['gioHang'][$id] = array(
                    "maSanPham" => $row['MaSanPham'],
                    "tenSanPham" => $row['TenSanPham'],
                    "hinhSanPham" => $row['HinhAnh'],
                    "giaSanPham" => $row['Gia'],
                    "soLuong" => 1
                );
            }
        } else {
            // Nếu giỏ hàng chưa có gì, khởi tạo giỏ hàng và lưu sản phẩm vừa chọn
            $_SESSION['gioHang'] = array();
            $_SESSION['gioHang'][$id] = array(
                "maSanPham" => $row['MaSanPham'],
                "tenSanPham" => $row['TenSanPham'],
                "hinhSanPham" => $row['HinhAnh'],
                "giaSanPham" => $row['Gia'],
                "soLuong" => 1
            );
        }
    }
}

// Chuyển hướng đến trang giỏ hàng hoặc hiển thị thông báo thành công
header('Location: giohang.php');
exit();
?>