<?php
session_start();

// Kết nối cơ sở dữ liệu
include('../includes/db_vegefoods.inc');

// Truy vấn danh sách loại sản phẩm
$loai_san_pham_query = "SELECT MaLoaiSanPham, TenLoaiSanPham FROM loaisanpham";
$loai_san_pham_result = mysqli_query($conn, $loai_san_pham_query);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Nhận dữ liệu từ form
    $ten_san_pham = $_POST['ten_san_pham'];
    $mo_ta = $_POST['mo_ta'];
    $gia = $_POST['gia'];
    $so_luong = $_POST['so_luong'];
    $so_luong_da_ban = $_POST['so_luong_da_ban'];
    $can_nang = $_POST['can_nang'];
    $noi_xuat_xu = $_POST['noi_xuat_xu'];
    $chat_luong = $_POST['chat_luong'];
    $trong_luong_toi_thieu = $_POST['trong_luong_toi_thieu'];
    $ma_loai_san_pham = $_POST['loai_san_pham'];

    // Xử lý ảnh sản phẩm
    $hinh_anh = $_FILES['hinh_anh']['name'];
    $target_dir = "../images/";
    $target_file = $target_dir . basename($hinh_anh);
    move_uploaded_file($_FILES['hinh_anh']['tmp_name'], $target_file);

    // Thêm sản phẩm vào cơ sở dữ liệu
    $query = "INSERT INTO sanpham (TenSanPham, MoTa, hinhanh, Gia, SoLuong, SoLuongDaBan, CanNang, NoiXuatXu, ChatLuong, TrongLuongToiThieu, MaLoaiSanPham) 
              VALUES ('$ten_san_pham', '$mo_ta', '$target_file', '$gia', '$so_luong', '$so_luong_da_ban', '$can_nang', '$noi_xuat_xu', '$chat_luong', '$trong_luong_toi_thieu', '$ma_loai_san_pham')";
    mysqli_query($conn, $query);

    // Chuyển hướng về trang quản lý sản phẩm
    header("Location: QuanLySanPham.php");
    exit();
}
?>
<script src="../ckeditor/ckeditor.js"></script>

<div class="container mt-5">
    <h2 class="mb-4">Thêm Mới Sản Phẩm</h2>
    <form action="themsanpham.php" method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label for="ten_san_pham" class="form-label">Tên sản phẩm</label>
            <input type="text" class="form-control" id="ten_san_pham" name="ten_san_pham" required>
        </div>
        <div class="mb-3">
            <label for="mo_ta" class="form-label">Mô tả</label>
            <textarea class="form-control" id="mo_ta" name="mo_ta" rows="5"></textarea>
            <script>
                CKEDITOR.replace('mo_ta');
            </script>
        </div>
        <div class="mb-3">
            <label for="hinh_anh" class="form-label">Hình ảnh</label>
            <input type="file" class="form-control" id="hinh_anh" name="hinh_anh" required>
        </div>
        <div class="mb-3">
            <label for="gia" class="form-label">Giá</label>
            <input type="number" class="form-control" id="gia" name="gia" min="1" value="1" required>
        </div>
        <div class="mb-3">
            <label for="so_luong" class="form-label">Số lượng</label>
            <input type="number" class="form-control" id="so_luong" name="so_luong" min="1" value="1" required>
        </div>
        <div class="mb-3">
            <label for="so_luong_da_ban" class="form-label">Số lượng đã bán</label>
            <input type="number" class="form-control" id="so_luong_da_ban" name="so_luong_da_ban" min="0" value="0" required>
        </div>
        <div class="mb-3">
            <label for="can_nang" class="form-label">Cân nặng</label>
            <input type="text" class="form-control" id="can_nang" name="can_nang" required>
        </div>
        <div class="mb-3">
            <label for="noi_xuat_xu" class="form-label">Nơi xuất xứ</label>
            <input type="text" class="form-control" id="noi_xuat_xu" name="noi_xuat_xu" required>
        </div>
        <div class="mb-3">
            <label for="chat_luong" class="form-label">Chất lượng</label>
            <input type="text" class="form-control" id="chat_luong" name="chat_luong" required>
        </div>
        <div class="mb-3">
            <label for="trong_luong_toi_thieu" class="form-label">Trọng lượng tối thiểu</label>
            <input type="text" class="form-control" id="trong_luong_toi_thieu" name="trong_luong_toi_thieu" required>
        </div>
        <div class="mb-3">
            <label for="loai_san_pham" class="form-label">Loại sản phẩm</label>
            <select class="form-select" id="loai_san_pham" name="loai_san_pham" required>
                <option value="">Chọn loại sản phẩm</option>
                <?php while ($loai_san_pham = mysqli_fetch_assoc($loai_san_pham_result)): ?>
                    <option value="<?php echo $loai_san_pham['MaLoaiSanPham']; ?>"><?php echo $loai_san_pham['TenLoaiSanPham']; ?></option>
                <?php endwhile; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Lưu</button>
        <a href="QuanLySanPham.php" class="btn btn-secondary">Trở về</a>
    </form>
</div>

<?php
$content = ob_get_clean();
include 'LayoutAdmin.php';
?>