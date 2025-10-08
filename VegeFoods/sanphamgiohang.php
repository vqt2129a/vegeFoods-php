<?php
include 'includes/db_vegefoods.inc';

// Xử lý yêu cầu xóa sản phẩm khỏi giỏ hàng
if (isset($_POST['remove'])) {
    $id = $_POST['id'];
    if (isset($_SESSION['gioHang'][$id])) {
        unset($_SESSION['gioHang'][$id]);
    }
}

// Xử lý yêu cầu cập nhật số lượng sản phẩm trong giỏ hàng
if (isset($_POST['update'])) {
    $id = $_POST['id'];
    $soLuong = $_POST['soLuong'];
    if (isset($_SESSION['gioHang'][$id])) {
        $_SESSION['gioHang'][$id]['soLuong'] = $soLuong;
    }
}

// Kiểm tra xem giỏ hàng đã có session chưa
$gioHang = isset($_SESSION['gioHang']) ? $_SESSION['gioHang'] : [];

// Lấy danh sách MaSanPham từ giỏ hàng
$maSanPhamList = array_keys($gioHang);

// Truy vấn thông tin sản phẩm từ cơ sở dữ liệu
$sanPhamDetails = [];
if (!empty($maSanPhamList)) {
    $maSanPhamListStr = implode(',', $maSanPhamList);
    $sql = "SELECT * FROM sanpham WHERE MaSanPham IN ($maSanPhamListStr)";
    $result = mysqli_query($conn, $sql);

    while ($row = mysqli_fetch_assoc($result)) {
        $sanPhamDetails[$row['MaSanPham']] = $row;
    }
}
?>
<table class="table">
    <thead>
        <tr>
            <th scope="col">Ảnh</th>
            <th scope="col">Tên sản phẩm</th>
            <th scope="col">Giá</th>
            <th scope="col">Số lượng</th>
            <th scope="col">Tổng</th>
            <th scope="col">Thao tác</th>
        </tr>
    </thead>
    <tbody>
        <?php if (empty($gioHang)): ?>
            <tr>
                <td colspan="6" class="text-center">Giỏ hàng trống</td>
            </tr>
        <?php else: ?>
            <?php foreach ($gioHang as $maSanPham => $sanPham): ?>
    <?php if (isset($sanPhamDetails[$maSanPham])): ?>
        <?php $sanPhamDetail = $sanPhamDetails[$maSanPham]; ?>
        <tr>
            <th scope="row">
                <div class="d-flex align-items-center">
                    <img src="img/<?php echo $sanPhamDetail['hinhanh']; ?>" class="img-fluid rounded-circle me-5" style="width: 80px; height: 80px; object-fit: cover;" alt="">
                </div>
            </th>
            <td>
                <p class="mb-0 mt-4"><?php echo $sanPhamDetail['TenSanPham']; ?></p>
            </td>
            <td>
                <p class="mb-0 mt-4"><?php echo number_format($sanPhamDetail['Gia'], 2); ?> $</p>
            </td>
            <td>
                <form method="POST" action="">
                    <div class="input-group quantity mt-4" style="width: 120px;">
                        <button type="button" class="btn btn-sm btn-minus rounded-circle bg-light border">
                            <i class="fa fa-minus"></i>
                        </button>
                        <input type="text" name="soLuong" class="form-control form-control-sm text-center border-0" value="<?php echo $sanPham['soLuong']; ?>">
                        <button type="button" class="btn btn-sm btn-plus rounded-circle bg-light border">
                            <i class="fa fa-plus"></i>
                        </button>
                    </div>
            </td>
            <td>
                <p class="mb-0 mt-4"><?php echo number_format($sanPhamDetail['Gia'] * $sanPham['soLuong'], 2); ?> $</p>
            </td>
            <td>
                <input type="hidden" name="id" value="<?php echo $maSanPham; ?>">
                <button type="submit" name="update" class="btn btn-primary btn-sm mt-4">Cập nhật</button>
                <button type="submit" name="remove" class="btn btn-danger btn-sm mt-4">Xóa</button>
                </form>
            </td>
        </tr>
    <?php endif; ?>
<?php endforeach; ?>
<?php endif; ?>
</tbody>
</table>

<script>
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.btn-plus').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.input-group').querySelector('input[name="soLuong"]');
            updateTotal(this);
        });
    });

    document.querySelectorAll('.btn-minus').forEach(button => {
        button.addEventListener('click', function() {
            const input = this.closest('.input-group').querySelector('input[name="soLuong"]');
                updateTotal(this);
        });
    });

    function updateTotal(button) {
        const row = button.closest('tr');
        const price = parseFloat(row.querySelector('td:nth-child(3) p').innerText.replace('$', '').replace(',', ''));
        const quantity = parseInt(row.querySelector('input[name="soLuong"]').value);
        const total = price * quantity;
        row.querySelector('td:nth-child(5) p').innerText = total.toFixed(2) + ' $';
    }
});
</script>