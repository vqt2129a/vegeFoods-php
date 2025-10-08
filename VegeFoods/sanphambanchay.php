<?php
include "includes/db_vegefoods.inc";

// Truy vấn dữ liệu sản phẩm bán chạy nhất
$sql_banchay = "SELECT * FROM sanpham ORDER BY SoLuongDaBan DESC LIMIT 4"; // Giới hạn lấy 4 sản phẩm bán chạy nhất
$result_banchay = $conn->query($sql_banchay);
?>
<style>
    .vesitable-img img {
        width: 100%;
        height: 300px;
        /* Chiều cao cố định */
        object-fit: cover;
        /* Đảm bảo hình ảnh không bị méo */
    }
</style>
<div class="container py-5">
    <div class="text-center mx-auto mb-5" style="max-width: 700px;">
        <h1 class="display-4">Sản Phẩm Bán Chạy</h1>
        <p>Những sản phẩm được khách hàng yêu thích nhất của chúng tôi</p>
    </div>
    <div class="row g-4">
        <?php if ($result_banchay->num_rows > 0): ?>
            <?php while ($row = $result_banchay->fetch_assoc()): ?>
                <div class="col-md-6 col-lg-6 col-xl-3">
                    <div class="text-center vesitable-img">
                        <a href="chitietsanpham.php?id=<?php echo $row['MaSanPham']; ?>">
                            <img src="img/<?php echo $row['hinhanh']; ?>" class="img-fluid rounded" alt="">
                        </a>
                        <div class="py-4">
                            <a href="chitietsanpham.php?id=<?php echo $row['MaSanPham']; ?>"
                                class="h5"><?php echo $row['TenSanPham']; ?></a>
                            <div class="d-flex my-3 justify-content-center">
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star text-primary"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <h4 class="mb-3"><?php echo $row['Gia']; ?> $</h4>
                            <a href="themvaogiohang.php?id=<?php echo $row['MaSanPham']; ?>" class="btn border border-secondary rounded-pill px-3 text-primary">
                                <i class="fa fa-shopping-bag me-2 text-primary"></i> Thêm vào giỏ hàng
                            </a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>
        <?php else: ?>
            <p>Không có sản phẩm nào được tìm thấy.</p>
        <?php endif; ?>
    </div>
</div>

<?php $conn->close(); ?>