<?php
// Start output buffering
ob_start();

// Kết nối đến cơ sở dữ liệu
include '../includes/db_vegefoods.inc';

// Lấy thông tin đơn hàng từ cơ sở dữ liệu
$orderId = $_GET['id'] ?? null;
if ($orderId) {
    $sql = "SELECT * FROM dondathang WHERE MaDonDatHang = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $orderId);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
}

// Xử lý cập nhật đơn hàng
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $errors = [];
    $MaNguoiDung = $_POST['MaNguoiDung'] ?? '';
    $DaThanhToan = $_POST['DaThanhToan'] ?? '';
    $TinhTrangGiaoHang = $_POST['TinhTrangGiaoHang'] ?? '';
    $NgayDat = $_POST['NgayDat'] ?? '';
    $NgayGiao = $_POST['NgayGiao'] ?? '';

    // Kiểm tra lỗi
    if (empty($MaNguoiDung)) {
        $errors['MaNguoiDung'] = "Mã người dùng không được để trống.";
    }

    if (empty($DaThanhToan)) {
        $errors['DaThanhToan'] = "Trạng thái thanh toán không được để trống.";
    }

    if (empty($TinhTrangGiaoHang)) {
        $errors['TinhTrangGiaoHang'] = "Tình trạng giao hàng không được để trống.";
    }

    if (empty($NgayDat)) {
        $errors['NgayDat'] = "Ngày đặt không được để trống.";
    }

    if (empty($NgayGiao)) {
        $errors['NgayGiao'] = "Ngày giao không được để trống.";
    }

    // Cập nhật đơn hàng nếu không có lỗi
    if (empty($errors)) {
        $sql_update = "UPDATE dondathang SET MaNguoiDung = ?, DaThanhToan = ?, TinhTrangGiaoHang = ?, NgayDat = ?, NgayGiao = ? WHERE MaDonDatHang = ?";
        $stmt_update = $conn->prepare($sql_update);
        $stmt_update->bind_param("sssssi", $MaNguoiDung, $DaThanhToan, $TinhTrangGiaoHang, $NgayDat, $NgayGiao, $orderId);
        $stmt_update->execute();

        if ($stmt_update->affected_rows > 0) {
            echo "<div class='alert alert-success'>Cập nhật thành công!</div>";
        } else {
            echo "<div class='alert alert-danger'>Có lỗi xảy ra. Vui lòng thử lại!</div>";
        }

        $stmt_update->close();
        $conn->close();
        header("Location: QuanLyDonHang.php");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sửa Đơn Hàng</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <div class="container mt-5">
        <h2 class="text-center text-primary">Chỉnh sửa đơn hàng</h2>
        <form action="" method="POST" class="bg-light p-4 rounded">
            <div class="form-group mb-3">
                <label for="MaNguoiDung">Mã người dùng:</label>
                <input type="text" name="MaNguoiDung" class="form-control" value="<?php echo htmlspecialchars($order['MaNguoiDung']); ?>" required>
                <?php if (isset($errors['MaNguoiDung'])): ?>
                    <div class="text-danger"><?php echo $errors['MaNguoiDung']; ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group mb-3">
                <label for="DaThanhToan">Đã thanh toán:</label>
                <select name="DaThanhToan" class="form-control" required>
                    <option value="1" <?php echo $order['DaThanhToan'] == 1 ? 'selected' : ''; ?>>Đã thanh toán</option>
                    <option value="0" <?php echo $order['DaThanhToan'] == 0 ? 'selected' : ''; ?>>Chưa thanh toán</option>
                </select>
                <?php if (isset($errors['DaThanhToan'])): ?>
                    <div class="text-danger"><?php echo $errors['DaThanhToan']; ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group mb-3">
                <label for="TinhTrangGiaoHang">Tình trạng giao hàng:</label>
                <input type="text" name="TinhTrangGiaoHang" class="form-control" value="<?php echo htmlspecialchars($order['TinhTrangGiaoHang']); ?>" required>
                <?php if (isset($errors['TinhTrangGiaoHang'])): ?>
                    <div class="text-danger"><?php echo $errors['TinhTrangGiaoHang']; ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group mb-3">
                <label for="NgayDat">Ngày đặt:</label>
                <input type="date" name="NgayDat" class="form-control" value="<?php echo htmlspecialchars($order['NgayDat']); ?>" required>
                <?php if (isset($errors['NgayDat'])): ?>
                    <div class="text-danger"><?php echo $errors['NgayDat']; ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group mb-3">
                <label for="NgayGiao">Ngày giao:</label>
                <input type="date" name="NgayGiao" class="form-control" value="<?php echo htmlspecialchars($order['NgayGiao']); ?>" required>
                <?php if (isset($errors['NgayGiao'])): ?>
                    <div class="text-danger"><?php echo $errors['NgayGiao']; ?></div>
                <?php endif; ?>
            </div>
            <button type="submit" class="btn btn-primary">Lưu</button>
            <a href="QuanLyDonHang.php" class="btn btn-secondary">Trở về</a>
        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php
// End output buffering and get the content
$content = ob_get_clean();

// Include the layout file and pass the content
include 'LayoutAdmin.php';
?>