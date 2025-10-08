<?php ob_start();
session_start();
?>

<?php
$title = "Giỏ hàng Vegefoods";
include "includes/db_vegefoods.inc";
?>
        <!-- Single Page Header start -->
        <div class="container-fluid page-header py-5">
            <h1 class="text-center text-white display-6">Giỏ Hàng</h1>
            <ol class="breadcrumb justify-content-center mb-0">
                <li class="breadcrumb-item"><a href="index.html">Trang chủ</a></li>
                <li class="breadcrumb-item"><a>Thông Tin</a></li>
                <li class="breadcrumb-item active text-white">Giỏ Hàng</li>
            </ol>
        </div>
        <!-- Single Page Header End -->

   <div class="container-fluid py-5">
            <div class="container py-5">
                <div class="table-responsive">
                <?php include "sanphamgiohang.php"; ?>
                </div>
                <div class="mt-5">
                <?php include "tongtien.php"; ?>
                </div>
            </div>
        </div>
<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";
?>