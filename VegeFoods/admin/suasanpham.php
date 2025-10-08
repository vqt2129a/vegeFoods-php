<?php
session_start();

// Kết nối cơ sở dữ liệu
include('../includes/db_vegefoods.inc');

// Lấy thông tin sản phẩm hiện tại
$id = $_GET['id'];
$sql = "SELECT * FROM sanpham WHERE MaSanPham = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$row = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận dữ liệu từ form
    $tenSanPham = $_POST['TenSanPham'];
    $gia = $_POST['Gia'];
    $soLuong = $_POST['SoLuong'];
    $soLuongDaBan = $_POST['SoLuongDaBan'];
    $canNang = $_POST['CanNang'];
    $noiXuatXu = $_POST['NoiXuatXu'];
    $chatLuong = $_POST['ChatLuong'];
    $trongLuongToiThieu = $_POST['TrongLuongToiThieu'];
    $maLoaiSanPham = $_POST['MaLoaiSanPham'];

    // Xử lý ảnh sản phẩm
    if (!empty($_FILES['hinhanh']['name'])) {
        $hinhanh = $_FILES['hinhanh']['name'];
        $target_dir = "../img/";
        $target_file = $target_dir . basename($hinhanh);
        move_uploaded_file($_FILES['hinhanh']['tmp_name'], $target_file);
    } else {
        $hinhanh = $row['hinhanh'];
    }

    // Cập nhật sản phẩm vào cơ sở dữ liệu
    $sql_update = "UPDATE sanpham SET TenSanPham = ?, Gia = ?, SoLuong = ?, SoLuongDaBan = ?, CanNang = ?, NoiXuatXu = ?, ChatLuong = ?, TrongLuongToiThieu = ?, MaLoaiSanPham = ?, hinhanh = ? WHERE MaSanPham = ?";
    $stmt_update = $conn->prepare($sql_update);
    $stmt_update->bind_param("siisssssisi", $tenSanPham, $gia, $soLuong, $soLuongDaBan, $canNang, $noiXuatXu, $chatLuong, $trongLuongToiThieu, $maLoaiSanPham, $hinhanh, $id);
    $stmt_update->execute();

    if ($stmt_update->affected_rows > 0) {
        echo "<div class='alert alert-success'>Cập nhật thành công!</div>";
    } else {
        echo "<div class='alert alert-danger'>Có lỗi xảy ra. Vui lòng thử lại!</div>";
    }

    $stmt_update->close();
    $conn->close();
    header("Location: QuanLySanPham.php");
    exit;
}
?>
<div class="container mt-5">
    <h2 class="text-center text-primary">Chỉnh sửa sản phẩm</h2>
    <form action="" method="POST" enctype="multipart/form-data" class="bg-light p-4 rounded">
        <div class="form-group">
            <label for="TenSanPham">Tên sản phẩm:</label>
            <input type="text" name="TenSanPham" class="form-control" value="<?php echo htmlspecialchars($row['TenSanPham']); ?>" required>
        </div>

        <div class="form-group">
            <label for="Gia">Giá:</label>
            <input type="number" name="Gia" class="form-control" value="<?php echo $row['Gia']; ?>" required>
        </div>
        <div class="form-group">
            <label for="SoLuong">Số lượng:</label>
            <input type="number" name="SoLuong" class="form-control" value="<?php echo $row['SoLuong']; ?>" required>
        </div>
        <div class="form-group">
            <label for="SoLuongDaBan">Số lượng đã bán:</label>
            <input type="number" name="SoLuongDaBan" class="form-control" value="<?php echo $row['SoLuongDaBan']; ?>" required>
        </div>
        <div class="form-group">
            <label for="CanNang">Cân nặng:</label>
            <input type="text" name="CanNang" class="form-control" value="<?php echo htmlspecialchars($row['CanNang']); ?>" required>
        </div>
        <div class="form-group">
            <label for="NoiXuatXu">Nơi xuất xứ:</label>
            <input type="text" name="NoiXuatXu" class="form-control" value="<?php echo htmlspecialchars($row['NoiXuatXu']); ?>" required>
        </div>
        <div class="form-group">
            <label for="ChatLuong">Chất lượng:</label>
            <input type="text" name="ChatLuong" class="form-control" value="<?php echo htmlspecialchars($row['ChatLuong']); ?>" required>
        </div>
        <div class="form-group">
            <label for="TrongLuongToiThieu">Trọng lượng tối thiểu:</label>
            <input type="text" name="TrongLuongToiThieu" class="form-control" value="<?php echo htmlspecialchars($row['TrongLuongToiThieu']); ?>" required>
        </div>
        <div class="form-group">
            <label for="MaLoaiSanPham">Loại sản phẩm:</label>
            <input type="number" name="MaLoaiSanPham" class="form-control" value="<?php echo $row['MaLoaiSanPham']; ?>" required>
        </div>
        <div class="form-group">
            <label for="hinhanh">Hình ảnh:</label>
            <input type="file" name="hinhanh" class="form-control-file">
            <img src="../img/<?php echo htmlspecialchars($row['hinhanh']); ?>" alt="Hình ảnh sản phẩm" width="100">
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="QuanLySanPham.php" class="btn btn-secondary">Trở về</a>
    </form>
</div>

<?php
$content = ob_get_clean();
include 'LayoutAdmin.php';
?>