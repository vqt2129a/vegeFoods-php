<?php ob_start();
session_start();
?>


<?php
$title = "Trang Chủ Vegefoods";
include "includes/db_vegefoods.inc";
?>
<!-- Main banner -->
<div class="container-fluid py-5 mb-5 hero-header">
    <div class="container py-5">
        <div class="row g-5 align-items-center">
            <div class="col-md-12 col-lg-7">
                <h4 class="mb-3 text-secondary">100% thực phẩm hữu cơ</h4>
                <h1 class="mb-5 display-3 text-primary">Rau củ quả hữu cơ & Trái cây tươi</h1>
                <div class="position-relative mx-auto">
                    <p class="mb-5 display-6 text-primary">Chúng tôi cung cấp các sản phẩm rau củ quả hữu cơ tươi ngon,
                        an toàn cho sức khỏe
                        của bạn và gia đình.</p>
                </div>
            </div>
            <?php include "includes/slider.php"; ?>
        </div>
    </div>
</div>
<!-- Section Start -->
<div class="container-fluid featurs py-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-car-side fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5>Miễn phí vận chuyển</h5>
                        <p class="mb-0">Miễn phí cho đơn hàng trên $300</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-user-shield fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5>Thanh toán an toàn</h5>
                        <p class="mb-0">Thanh toán an toàn 100%</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fas fa-exchange-alt fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5>Hoàn trả trong 30 ngày</h5>
                        <p class="mb-0">Đảm bảo hoàn tiền trong 30 ngày</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="featurs-item text-center rounded bg-light p-4">
                    <div class="featurs-icon btn-square rounded-circle bg-secondary mb-5 mx-auto">
                        <i class="fa fa-phone-alt fa-3x text-white"></i>
                    </div>
                    <div class="featurs-content text-center">
                        <h5>Hỗ trợ 24/7</h5>
                        <p class="mb-0">Hỗ trợ mọi lúc nhanh chóng</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Danh sách rau củ quả Start-->
<div class="container-fluid vesitable py-5">
    <?php include "danhsachraucuqua.php"; ?>
</div>
<!-- Danh sách rau củ quả End -->

<!-- số liệu bán hàng Start -->
<div class="container-fluid py-5">
    <?php include "solieubanhang.php"; ?>
</div>
<!-- số liệu bán hàng Start -->

<!-- Lời nhận xét của khách hàng Start -->
<div class="container-fluid testimonial py-5">
    <?php include "loinhanxet.php"; ?>
</div>
<!-- Lời nhận xét của khách hàng End -->

<!-- Back to Top -->
<a href="#" class="btn btn-primary border-3 border-primary rounded-circle back-to-top"><i
        class="fa fa-arrow-up"></i></a>
<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";
?>