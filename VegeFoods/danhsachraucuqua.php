<?php
include "includes/db_vegefoods.inc";

// Truy vấn tên loại sản phẩm
$maLoaiSanPham = 2; // Mã loại sản phẩm rau củ quả
$sql_tenloaisanpham = "SELECT TenLoaiSanPham FROM loaisanpham WHERE MaLoaiSanPham = $maLoaiSanPham";
$result_tenloaisanpham = $conn->query($sql_tenloaisanpham);

if ($result_tenloaisanpham->num_rows > 0) {
    $row_tenloaisanpham = $result_tenloaisanpham->fetch_assoc();
    $TenLoaiSanPham = $row_tenloaisanpham['TenLoaiSanPham'];
} else {
    $TenLoaiSanPham = "Unknown"; // Giá trị mặc định nếu không tìm thấy tên loại sản phẩm
}

// Truy vấn dữ liệu rau củ quả
$sql_raucuqua = "SELECT * FROM sanpham WHERE MaLoaiSanPham = $maLoaiSanPham";
$result_raucuqua = $conn->query($sql_raucuqua);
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
<h1 class="mb-0">Rau củ quả tươi</h1>
<div class="owl-carousel vegetable-carousel justify-content-center">
    <?php if ($result_raucuqua->num_rows > 0): ?>
        <?php while ($row = $result_raucuqua->fetch_assoc()): ?>
            <div class="border border-primary rounded position-relative vesitable-item">
                <div class="vesitable-img">
                    <img src="img/<?php echo $row['hinhanh']; ?>" class="img-fluid w-100 rounded-top" alt="">
                </div>
                <div class="text-white bg-primary px-3 py-1 rounded position-absolute" style="top: 10px; right: 10px;">
                    <?php echo $TenLoaiSanPham; ?>
                </div>
                <div class="p-4 rounded-bottom">
                    <h4><?php echo $row['TenSanPham']; ?></h4>
                    <p><?php echo $row['MoTa']; ?></p>
                    <div class="d-flex justify-content-between flex-lg-wrap">
                        <p class="text-dark fs-5 fw-bold mb-0">$<?php echo $row['Gia']; ?> / kg</p>
                        <a href="themvaogiohang.php?id=<?php echo $row['MaSanPham']; ?>" class="btn border border-secondary rounded-pill px-3 text-primary">
                            <i class="fa fa-shopping-bag me-2 text-primary"></i> Thêm vào giỏ
                        </a>
                    </div>
                </div>
            </div>
        <?php endwhile; ?>
    <?php else: ?>
        <p>Không tìm thấy rau củ nào.</p>
    <?php endif; ?>
</div>

<?php $conn->close(); ?>