<?php ob_start();
session_start();
?>


<?php
$title = "Chi tiết Sản Phẩm Vegefoods";
include "includes/db_vegefoods.inc";
?>

<!-- Single Page Header start -->
<div class="container-fluid page-header py-5">
    <h1 class="text-center text-white display-6">Chi Tiết Sản phẩm</h1>
    <ol class="breadcrumb justify-content-center mb-0">
        <li class="breadcrumb-item"><a href="index.php">Trang chủ</a></li>
        <li class="breadcrumb-item active text-white">Chi Tiết Sản phẩm</li>
    </ol>
</div>
<!-- Single Page Header End -->

<!-- Single Product Start -->
<div class="container-fluid py-5 mt-5">
    <div class="container py-5">
        <div class="row g-4 mb-5">
            <div class="col-lg-8 col-xl-9">
                <div class="row g-4">
                    <?php include "motasanpham.php"; ?>
                </div>
            </div>
            <div class="col-lg-4 col-xl-3">
                <div class="row g-4 fruite">
                    <div class="position-relative">
                        <img src="img/banner-fruits.jpg" class="img-fluid w-100 rounded" alt="">
                        <div class="position-absolute" style="top: 50%; right: 20px; transform: translateY(-30%);">
                            <h3 class="text-warning fw-bold">Trái cây <br> Tươi <br> Mỗi ngày</h3>
                        </div>
                    </div>
                    <div class="position-relative">
                        <img src="img/fresh-fruits-banner.jpg" class="img-fluid w-100 rounded" alt="">
                        <div class="position-absolute" style="top: 60%; left: 10px; transform: translateY(-50%);">
                            <h3 class="text-primary fw-bold">Sức khỏe <br> Của bạn <br> Là trách nhiệm của chúng tôi</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php include "danhsachlienquan.php"; ?>
    </div>
</div>
<!-- Single Product End -->

<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";
?>