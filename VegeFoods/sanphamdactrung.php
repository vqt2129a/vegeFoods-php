<?php
include "includes/db_vegefoods.inc";

// Truy vấn dữ liệu giảm giá
$sql_giamgia = "SELECT * FROM GiamGia";
$result_giamgia = $conn->query($sql_giamgia);

$giamgia = [];
if ($result_giamgia->num_rows > 0) {
    while ($row = $result_giamgia->fetch_assoc()) {
        $giamgia[$row['MaSanPham']] = $row;
    }
}

// Truy vấn dữ liệu miễn phí vận chuyển
$sql_mienphivanchuyen = "SELECT * FROM mienphivanchuyen";
$result_mienphivanchuyen = $conn->query($sql_mienphivanchuyen);

$mienphivanchuyen = [];
if ($result_mienphivanchuyen->num_rows > 0) {
    while ($row = $result_mienphivanchuyen->fetch_assoc()) {
        $mienphivanchuyen[$row['MaSanPham']] = $row;
    }
}

// Truy vấn dữ liệu sản phẩm
$sql_sanpham = "SELECT * FROM sanpham";
$result_sanpham = $conn->query($sql_sanpham);

$sanpham = [];
if ($result_sanpham->num_rows > 0) {
    while ($row = $result_sanpham->fetch_assoc()) {
        $sanpham[$row['MaSanPham']] = $row;
    }
}

// Lấy sản phẩm có % giảm giá cao nhất
$max_discount_percentage = null;
$max_discount_percentage_product = null;
foreach ($giamgia as $discount) {
    if ($discount['discount_type'] == 'percentage') {
        if ($max_discount_percentage === null || $discount['discount_value'] > $max_discount_percentage['discount_value']) {
            $max_discount_percentage = $discount;
            if (isset($sanpham[$discount['MaSanPham']])) {
                $max_discount_percentage_product = $sanpham[$discount['MaSanPham']];
            }
        }
    }
}

// Lấy ngẫu nhiên một sản phẩm có miễn phí vận chuyển
$free_shipping_products = array_keys($mienphivanchuyen);
$random_free_shipping_product = null;
if (!empty($free_shipping_products)) {
    $random_key = array_rand($free_shipping_products);
    if (isset($sanpham[$free_shipping_products[$random_key]])) {
        $random_free_shipping_product = $sanpham[$free_shipping_products[$random_key]];
    }
}

// Lấy sản phẩm có số tiền giảm giá cao nhất
$max_discount_value = null;
$max_discount_value_product = null;
foreach ($giamgia as $discount) {
    if ($discount['discount_type'] == 'fixed') {
        if ($max_discount_value === null || $discount['discount_value'] > $max_discount_value['discount_value']) {
            $max_discount_value = $discount;
            if (isset($sanpham[$discount['MaSanPham']])) {
                $max_discount_value_product = $sanpham[$discount['MaSanPham']];
            }
        }
    }
}

// Hiển thị 3 sản phẩm đặc trưng
$featured_products = [
    $max_discount_percentage_product,
    $random_free_shipping_product,
    $max_discount_value_product
];
?>

<style>
    .service-item img {
        width: 100%;
        height: 300px;
        /* Chiều cao cố định */
        object-fit: cover;
        /* Đảm bảo hình ảnh không bị méo */
    }

    .bg-yellow {
        background-color: yellow;
    }

    .bg-green {
        background-color: green;
    }

    .bg-white {
        background-color: white;
    }

    .service-content a{
        text-decoration: none;
    }
</style>

<div class="container py-5">
    <div class="row g-4 justify-content-center">
        <?php foreach ($featured_products as $index => $product): ?>
            <?php if ($product): ?>
                <?php
                // Đặt màu nền cho từng sản phẩm
                $bg_color_class_bottom = '';
                $bg_color_class_content = '';
                if ($index == 0) {
                    $bg_color_class_bottom = 'bg-green';
                    $bg_color_class_content = 'bg-warning';
                } elseif ($index == 1) {
                    $bg_color_class_bottom = 'bg-yellow';
                    $bg_color_class_content = 'bg-info';
                } elseif ($index == 2) {
                    $bg_color_class_bottom = 'bg-info';
                    $bg_color_class_content = 'bg-warning';
                }
                ?>
                <div class="col-md-6 col-lg-4">
                    <div class="service-item bg-secondary rounded border border-secondary">
                         <a href="chitietsanpham.php?id=<?php echo $product['MaSanPham']; ?>">
                            <img src="img/<?php echo $product['hinhanh']; ?>" class="img-fluid rounded-top w-100" alt="">
                        </a>
                        <div class="px-4 rounded-bottom <?php echo $bg_color_class_bottom; ?>">
                            <div class="service-content text-center p-4 rounded <?php echo $bg_color_class_content; ?>">
                                 <a href="chitietsanpham.php?id=<?php echo $product['MaSanPham']; ?>">
                                    <h5 class="text-white"><?php echo $product['TenSanPham']; ?></h5>
                                </a>
                                <?php if (isset($giamgia[$product['MaSanPham']])): ?>
                                    <h3 class="mb-0">
                                        <?php
                                        $discount = $giamgia[$product['MaSanPham']];
                                        if ($discount['discount_type'] == 'percentage') {
                                            echo ' Giảm ' . $discount['discount_value'] . '%';
                                        } else {
                                            echo 'Giảm $' . $discount['discount_value'];
                                        }
                                        ?>
                                    </h3>
                                <?php elseif (isset($mienphivanchuyen[$product['MaSanPham']])): ?>
                                    <h3 class="mb-0">Miễn phí vận chuyển</h3>
                                <?php else: ?>
                                    <h3 class="mb-0">Không có giảm giá</h3>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        <?php endforeach; ?>
    </div>
</div>