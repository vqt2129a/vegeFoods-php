<?php
ob_start();
include '../includes/db_vegefoods.inc';

// Xử lý xóa sản phẩm
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    $sql = "DELETE FROM SanPham WHERE MaSanPham = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $deleteId);
    $stmt->execute();
    header("Location: QuanLySanPham.php");
    exit();
}

// Phân trang
$products_per_page = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $products_per_page;

// Lấy danh sách sản phẩm
$sql = "SELECT * FROM SanPham LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $products_per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Tính tổng số trang
$total_products_sql = "SELECT COUNT(*) AS total FROM SanPham";
$total_products_result = $conn->query($total_products_sql);
$total_products = $total_products_result->fetch_assoc()['total'];
$total_pages = ceil($total_products / $products_per_page);
?>

<style>
    .container-fluid {
        max-width: 1400px;
        margin: 0 auto;
        padding: 20px;
    }
    
    .product-table {
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        overflow-x: auto;
    }

    .table {
        width: 100%;
        border-collapse: collapse;
    }

    .table th {
        background: #f8f9fa;
        padding: 12px;
        font-weight: 600;
        text-align: left;
        font-size: 0.9rem;
    }

    .table td {
        padding: 12px;
        vertical-align: middle;
        border-top: 1px solid #dee2e6;
    }

    .product-info {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .product-img {
        width: 50px;
        height: 50px;
        object-fit: cover;
        border-radius: 4px;
    }

    .product-details {
        display: flex;
        flex-direction: column;
        gap: 4px;
    }

    .product-name {
        font-weight: 600;
        margin: 0;
    }

    .product-description {
        color: #666;
        font-size: 0.85rem;
        max-width: 200px;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .specs {
        display: flex;
        gap: 20px;
    }

    .spec-item {
        display: flex;
        align-items: center;
        gap: 4px;
        font-size: 0.85rem;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
        justify-content: center;
    }

    .btn {
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 0.85rem;
        text-decoration: none;
        color: white;
        border: none;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    .btn-edit {
        background: #ffc107;
    }

    .btn-delete {
        background: #dc3545;
    }

    .btn-view {
        background: #17a2b8;
    }

    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin-top: 20px;
    }

    .page-link {
        padding: 8px 12px;
        border-radius: 4px;
        text-decoration: none;
        color: #0d6efd;
        background: white;
        border: 1px solid #dee2e6;
    }

    .page-link.active {
        background: #0d6efd;
        color: white;
        border-color: #0d6efd;
    }
</style>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2>Quản Lý Sản Phẩm</h2>
        <a href="ThemSanPham.php" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Thêm mới
        </a>
    </div>

    <div class="product-table">
        <table class="table">
            <thead>
                <tr>
                    <th>Sản phẩm</th>
                    <th>Thông tin bán hàng</th>
                    <th>Thông số</th>
                    <th>Xuất xứ</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>
                        <div class="product-info">
                            <img src="../img/<?php echo htmlspecialchars($row['hinhanh']); ?>" alt="<?php echo htmlspecialchars($row['TenSanPham']); ?>" class="product-img">
                            <div class="product-details">
                                <h6 class="product-name"><?php echo htmlspecialchars($row['TenSanPham']); ?></h6>
                                <p class="product-description"><?php echo htmlspecialchars($row['MoTa']); ?></p>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="specs">
                            <div class="spec-item">
                                <span>Giá:</span>
                                <strong><?php echo number_format($row['Gia']); ?> $</strong>
                            </div>
                            <div class="spec-item">
                                <span>Tồn kho:</span>
                                <strong><?php echo htmlspecialchars($row['SoLuong']); ?></strong>
                            </div>
                            <div class="spec-item">
                                <span>Đã bán:</span>
                                <strong><?php echo htmlspecialchars($row['SoLuongDaBan']); ?></strong>
                            </div>
                        </div>
                    </td>
                    <td>
                        <div class="specs">
                            <div class="spec-item">
                                <span>Cân nặng:</span>
                                <strong><?php echo htmlspecialchars($row['CanNang']); ?></strong>
                            </div>
                            <div class="spec-item">
                                <span>Chất lượng:</span>
                                <strong><?php echo htmlspecialchars($row['ChatLuong']); ?></strong>
                            </div>
                        </div>
                    </td>
                    <td><?php echo htmlspecialchars($row['NoiXuatXu']); ?></td>
                    <td>
                        <div class="action-buttons">
                            <a href="suasanpham.php?id=<?php echo $row['MaSanPham']; ?>" class="btn btn-edit">
                                Sửa
                            </a>
                            <a href="../chitietsanpham.php?id=<?php echo $row['MaSanPham']; ?>" class="btn btn-view" target="_blank">
                            Chi tiết
                            </a>
                            <a href="quanlysanpham.php?delete_id=<?php echo $row['MaSanPham']; ?>" 
                               class="btn btn-delete"
                               onclick="return confirm('Bạn có chắc chắn muốn xóa sản phẩm này không?');">
                                Xóa
                            </a>
                        </div>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <div class="pagination">
        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
            <a href="QuanLySanPham.php?page=<?= $i ?>" 
               class="page-link <?= $i == $page ? 'active' : '' ?>">
                <?= $i ?>
            </a>
        <?php endfor; ?>
    </div>
</div>

<?php
$content = ob_get_clean();
include 'LayoutAdmin.php';
?>