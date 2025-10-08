<?php
include "includes/db_vegefoods.inc";

// Nhận tham số MaSanPham từ URL
$maSanPham = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Truy vấn MaLoaiSanPham từ MaSanPham
$sql_sanpham = "SELECT MaLoaiSanPham FROM sanpham WHERE MaSanPham = $maSanPham";
$result_sanpham = $conn->query($sql_sanpham);

if ($result_sanpham->num_rows > 0) {
    $row_sanpham = $result_sanpham->fetch_assoc();
    $maLoaiSanPham = $row_sanpham['MaLoaiSanPham'];

} else {
    // Nếu không tìm thấy sản phẩm, hiển thị sản phẩm mặc định từ danh sách rau củ quả
    $maLoaiSanPham = 2; // Mã loại sản phẩm rau củ quả
}

// Truy vấn tên loại sản phẩm
$sql_tenloaisanpham = "SELECT TenLoaiSanPham FROM loaisanpham WHERE MaLoaiSanPham = $maLoaiSanPham";
$result_tenloaisanpham = $conn->query($sql_tenloaisanpham);

if ($result_tenloaisanpham->num_rows > 0) {
    $row_tenloaisanpham = $result_tenloaisanpham->fetch_assoc();
    $TenLoaiSanPham = $row_tenloaisanpham['TenLoaiSanPham'];
} else {
    $TenLoaiSanPham = "Unknown"; // Giá trị mặc định nếu không tìm thấy tên loại sản phẩm
}

// Truy vấn dữ liệu sản phẩm liên quan
$sql_lienquan = "SELECT * FROM sanpham WHERE MaLoaiSanPham = $maLoaiSanPham AND MaSanPham != $maSanPham LIMIT 10"; // Giới hạn 10 sản phẩm liên quan
$result_lienquan = $conn->query($sql_lienquan);
?>
<style>
    .vesitable-img img {
        width: 100%;
        height: 300px;
        /* Chiều cao cố định */
        object-fit: cover;
        /* Đảm bảo hình ảnh không bị méo */
    }

    .vesitable-item p {
        overflow: hidden;
        white-space: nowrap;
        text-overflow: ellipsis;
    }
</style>
<h1 class="mb-0">Sản phẩm liên quan</h1>
<div class="owl-carousel vesitable vegetable-carousel justify-content-center">
    <?php if ($result_lienquan->num_rows > 0): ?>
        <?php while ($row = $result_lienquan->fetch_assoc()): ?>
            <div class="border border-primary rounded position-relative vesitable-item">
                <div class="vesitable-img">
                    <a href="chitietsanpham.php?id=<?php echo $row['MaSanPham']; ?>">
                        <img src="img/<?php echo $row['hinhanh']; ?>" class="img-fluid w-100 rounded-top" alt="">
                    </a>
                </div>
                <div class="text-white bg-primary px-3 py-1 rounded position-absolute" style="top: 10px; right: 10px;">
                    <?php echo $TenLoaiSanPham; ?>
                </div>
                <div class="p-4 rounded-bottom">
                    <a href="chitietsanpham.php?id=<?php echo $row['MaSanPham']; ?>">
                        <h4><?php echo $row['TenSanPham']; ?></h4>
                    </a>
                    <p><?php echo $row['MoTa']; ?></p>
                    <div class="d-flex justify-content-between flex-lg-wrap">
                        <p class="text-dark fs-5 fw-bold mb-0"><?php echo number_format($row['Gia'], 0, ',', '.'); ?> $ / kg</p>
                        <a href="themvaogiohang.php?id=<?php echo $row['MaSanPham']; ?>" class="btn border border-secondary rounded-pill px-3 text-primary">
                            <i class="fa fa-shopping-bag me-2 text-primary"></i> Thêm vào giỏ
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Không có sản phẩm liên quan.</p>
    <?php endif; ?>
</div>