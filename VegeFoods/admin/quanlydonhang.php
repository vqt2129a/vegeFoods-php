<?php
// Start output buffering
ob_start();

// Kết nối đến cơ sở dữ liệu
include '../includes/db_vegefoods.inc';

// Khởi tạo biến thông báo
$message = '';
$messageType = '';

// Xử lý xóa đơn hàng
if (isset($_GET['delete_id'])) {
    $deleteId = $_GET['delete_id'];
    
    try {
        // Bắt đầu transaction
        $conn->begin_transaction();
        
        // Kiểm tra đơn hàng tồn tại
        $checkSql = "SELECT COUNT(*) FROM dondathang WHERE MaDonDatHang = ?";
        $checkStmt = $conn->prepare($checkSql);
        $checkStmt->bind_param("i", $deleteId);
        $checkStmt->execute();
        $result = $checkStmt->get_result();
        $count = $result->fetch_row()[0];
        
        if ($count > 0) {
            // Xóa các chi tiết đơn hàng liên quan trước
            $sql = "DELETE FROM chitietdathang WHERE MaDonDatHang = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $deleteId);
            $success = $stmt->execute();
            
            if (!$success) {
                throw new Exception("Lỗi khi xóa chi tiết đơn hàng: " . $stmt->error);
            }
            
            // Xóa đơn hàng
            $sql = "DELETE FROM dondathang WHERE MaDonDatHang = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("i", $deleteId);
            $success = $stmt->execute();
            
            if (!$success) {
                throw new Exception("Lỗi khi xóa đơn hàng: " . $stmt->error);
            }
            
            // Commit transaction nếu mọi thứ OK
            $conn->commit();
            $message = "Xóa đơn hàng #$deleteId thành công!";
            $messageType = "success";
        } else {
            throw new Exception("Không tìm thấy đơn hàng #$deleteId");
        }
    } catch (Exception $e) {
        // Rollback transaction nếu có lỗi
        $conn->rollback();
        $message = "Lỗi: " . $e->getMessage();
        $messageType = "danger";
    }
}

// Thiết lập số lượng đơn hàng trên mỗi trang
$orders_per_page = 5;

// Lấy trang hiện tại
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $orders_per_page;

// Lấy danh sách đơn hàng từ cơ sở dữ liệu với phân trang
$sql = "SELECT d.*, nd.HoTen 
        FROM dondathang d 
        LEFT JOIN nguoidung nd ON d.MaNguoiDung = nd.MaNguoiDung 
        ORDER BY d.NgayDat DESC 
        LIMIT ? OFFSET ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $orders_per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Lấy tổng số đơn hàng để tính số trang
$total_orders_sql = "SELECT COUNT(*) AS total FROM dondathang";
$total_orders_result = $conn->query($total_orders_sql);
$total_orders = $total_orders_result->fetch_assoc()['total'];
$total_pages = ceil($total_orders / $orders_per_page);
?>


    <style>
        .table-container {
            max-width: 1200px;
            margin: 3rem auto;
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .table-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #e0e0e0;
            padding-bottom: 10px;
        }

        .table-header h2 {
            color: #2c3e50;
            font-weight: 700;
        }

        .btn-primary {
            background-color: #3498db;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            font-size: 14px;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #2980b9;
        }

        .table {
            width: 100%;
            margin-bottom: 1rem;
            color: #333;
        }

        .table th, .table td {
            padding: 12px;
            text-align: left;
            vertical-align: middle;
            border-bottom: 1px solid #e0e0e0;
        }

        .table thead th {
            background-color: #f9f9f9;
            font-weight: 600;
            font-size: 14px;
            color: #34495e;
        }

        .table tbody tr:nth-child(odd) {
            background-color: #f3f4f7;
        }

        .table tbody tr:hover {
            background-color: #ecf0f1;
        }

        .btn-warning, .btn-danger {
            padding: 6px 12px;
            font-size: 14px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }

        .btn-warning {
            background-color: #f39c12;
            color: #fff;
        }

        .btn-warning:hover {
            background-color: #e67e22;
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: #e74c3c;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #c0392b;
            transform: translateY(-1px);
        }

        .text-center {
            text-align: center;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 10px;
        }

        .pagination {
            display: flex;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination a {
            color: #3498db;
            padding: 8px 16px;
            text-decoration: none;
            transition: background-color 0.3s ease;
            margin: 0 5px;
            border-radius: 5px;
        }

        .pagination a.active {
            background-color: #3498db;
            color: white;
        }

        .pagination a:hover:not(.active) {
            background-color: #ddd;
        }

        .status-badge {
            padding: 5px 10px;
            border-radius: 15px;
            font-size: 12px;
            font-weight: 600;
        }

        .status-paid {
            background-color: #2ecc71;
            color: white;
        }

        .status-unpaid {
            background-color: #e74c3c;
            color: white;
        }

        .status-pending {
            background-color: #f1c40f;
            color: black;
        }

        .status-delivered {
            background-color: #3498db;
            color: white;
        }
    </style>

<class="bg-light">
    

        <?php if ($message): ?>
            <div class="alert alert-<?php echo $messageType; ?> alert-dismissible fade show" role="alert">
                <?php echo $message; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        <?php endif; ?>

        <table class="table">
            <thead>
                <tr>
                    <th>Mã ĐH</th>
                    <th>Khách hàng</th>
                    <th>Thanh toán</th>
                    <th>Tình trạng</th>
                    <th>Ngày đặt</th>
                    <th>Ngày giao</th>
                    <th class="text-center">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>#<?php echo htmlspecialchars($row['MaDonDatHang']); ?></td>
                        <td><?php echo htmlspecialchars($row['HoTen'] ?? 'Không có thông tin'); ?></td>
                        <td>
                            <span class="status-badge <?php echo $row['DaThanhToan'] ? 'status-paid' : 'status-unpaid'; ?>">
                                <?php echo $row['DaThanhToan'] ? 'Đã thanh toán' : 'Chưa thanh toán'; ?>
                            </span>
                        </td>
                        <td>
                            <span class="status-badge <?php 
                                echo $row['TinhTrangGiaoHang'] == 'Đã giao' ? 'status-delivered' : 'status-pending'; 
                            ?>">
                                <?php echo htmlspecialchars($row['TinhTrangGiaoHang']); ?>
                            </span>
                        </td>
                        <td><?php echo date('d/m/Y', strtotime($row['NgayDat'])); ?></td>
                        <td><?php echo $row['NgayGiao'] ? date('d/m/Y', strtotime($row['NgayGiao'])) : 'Chưa giao'; ?></td>
                        <td class="text-center">
    <div class="action-buttons">
        <a href="SuaDonHang.php?id=<?php echo $row['MaDonDatHang']; ?>" 
           class="btn btn-warning btn-sm">
            <i class="fas fa-edit me-1"></i>Sửa
        </a>

        <a href="?delete_id=<?php echo $row['MaDonDatHang']; ?>"
           class="btn btn-danger btn-sm"
           onclick="return confirm('Bạn có chắc chắn muốn xóa đơn hàng #<?php echo $row['MaDonDatHang']; ?> không?');">
            <i class="fas fa-trash-alt me-1"></i>Xóa
        </a>
    </div>
</td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Pagination -->
        <div class="pagination">
            <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <a href="?page=<?= $i ?>" class="<?= $i == $page ? 'active' : '' ?>">
                    <?= $i ?>
                </a>
            <?php endfor; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function deleteOrder(orderId) {
        if (confirm('Bạn có chắc chắn muốn xóa đơn hàng #' + orderId + ' không?')) {
            window.location.href = 'QuanLyDonHang.php?delete_id=' + orderId;
        }
    }

    // Tự động ẩn thông báo sau 5 giây
    document.addEventListener('DOMContentLoaded', function() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            setTimeout(function() {
                const bsAlert = new bootstrap.Alert(alert);
                bsAlert.close();
            }, 5000);
        });
    });
    </script>


<?php
// End output buffering and get the content
$content = ob_get_clean();

// Include the layout file and pass the content
include 'LayoutAdmin.php';
?>