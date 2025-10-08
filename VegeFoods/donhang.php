<?php
include 'includes/db_vegefoods.inc';
session_start();
?>
<head>
    <style>
        :root {
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --secondary: #f1f5f9;
            --text: #111827;
            --text-light: #6b7280;
            --danger: #ef4444;
            --success: #22c55e;
            --warning: #f97316;
            --white: #ffffff;
            --shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        * {
            padding: 0;
            box-sizing: border-box;
            font-family: 'Inter', sans-serif;
        }

        body {
            padding-top: 180px;
            background-color: var(--secondary);
            color: var(--text);
            line-height: 1.6;
        }

        header {
            background-color: var(--white);
            box-shadow: var(--shadow);
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            letter-spacing: -0.5px;
        }

        nav ul {
            display: flex;
            list-style: none;
            gap: 2rem;
        }

        nav a {
            text-decoration: none;
            color: var(--text);
            font-weight: 500;
            transition: color 0.3s ease;
        }

            nav a:hover {
                color: var(--primary);
            }

        .user-menu {
            display: flex;
            align-items: center;
            gap: 1rem;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary);
            color: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            cursor: pointer;
            transition: transform 0.3s ease;
        }

            .user-avatar:hover {
                transform: scale(1.1);
            }

        .container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
        }

        .page-title {
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
            font-weight: 600;
            color: var(--text);
        }

        .order-filters {
            background-color: var(--white);
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: var(--shadow);
            margin-bottom: 1.5rem;
        }

        .filter-row {
            display: flex;
            flex-wrap: wrap;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .filter-item {
            flex: 1;
            min-width: 200px;
        }

            .filter-item label {
                display: block;
                margin-bottom: 0.5rem;
                font-weight: 500;
                color: var(--text);
            }

            .filter-item select,
            .filter-item input {
                width: 100%;
                padding: 0.75rem;
                border: 1px solid #e2e8f0;
                border-radius: 6px;
                background-color: #f8fafc;
                transition: border-color 0.3s ease;
            }

                .filter-item select:focus,
                .filter-item input:focus {
                    outline: none;
                    border-color: var(--primary);
                }

        .filter-buttons {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            margin-top: 1rem;
        }

        .btn {
            padding: 0.75rem 1.5rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .btn-primary {
            background-color: var(--primary);
            color: var(--white);
        }

            .btn-primary:hover {
                background-color: var(--primary-hover);
            }

        .btn-secondary {
            background-color: var(--secondary);
            color: var(--text);
        }

            .btn-secondary:hover {
                background-color: #e2e8f0;
            }

        .order-list {
            background-color: var(--white);
            border-radius: 8px;
            box-shadow: var(--shadow);
            overflow: hidden;
        }

        .orders-table {
            width: 100%;
            border-collapse: collapse;
        }

            .orders-table th,
            .orders-table td {
                padding: 1rem;
                text-align: left;
                border-bottom: 1px solid #e2e8f0;
            }

            .orders-table th {
                background-color: #f8fafc;
                font-weight: 600;
                color: var(--text);
            }

            .orders-table tr:last-child td {
                border-bottom: none;
            }

            .orders-table tr:hover {
                background-color: #f1f5f9;
            }

        .status-badge {
            display: inline-block;
            padding: 0.35rem 0.75rem;
            border-radius: 12px;
            font-size: 0.75rem;
            font-weight: 500;
            text-transform: capitalize;
        }

        .status-pending {
            background-color: #fef3c7;
            color: #92400e;
        }

        .status-processing {
            background-color: #dbeafe;
            color: #1e40af;
        }

        .status-shipped {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-delivered {
            background-color: #d1fae5;
            color: #065f46;
        }

        .status-canceled {
            background-color: #fee2e2;
            color: #b91c1c;
        }

        .action-btn {
            padding: 0.5rem 1rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            color: var(--primary);
            background: none;
            transition: background-color 0.3s ease;
        }

            .action-btn:hover {
                background-color: #eff6ff;
            }

        .pagination {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem;
            border-top: 1px solid #e2e8f0;
        }

        .page-info {
            color: var(--text-light);
        }

        .page-controls {
            display: flex;
            gap: 0.5rem;
        }

            .page-controls button {
                padding: 0.5rem 1rem;
                border: 1px solid #e2e8f0;
                background-color: var(--white);
                border-radius: 6px;
                cursor: pointer;
                transition: all 0.3s ease;
            }

                .page-controls button:hover {
                    background-color: #f1f5f9;
                }

                .page-controls button:disabled {
                    cursor: not-allowed;
                    opacity: 0.5;
                }

            .page-controls .current-page {
                background-color: var(--primary);
                color: var(--white);
                border-color: var(--primary);
            }

        /* Modal styles */
        .modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.6);
            z-index: 100;
        }

        .modal {
            position: fixed;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) scale(0.95);
            background-color: var(--white);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.15);
            width: 90%;
            max-width: 900px;
            z-index: 101;
            max-height: 90vh;
            overflow-y: auto;
            animation: modalOpen 0.3s ease forwards;
        }

        @keyframes modalOpen {
            to {
                transform: translate(-50%, -50%) scale(1);
            }
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.5rem;
            border-bottom: 1px solid #e2e8f0;
        }

        .modal-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--text);
        }

        .modal-close {
            background: none;
            border: none;
            font-size: 1.5rem;
            cursor: pointer;
            color: var(--text-light);
            transition: color 0.3s ease;
        }

            .modal-close:hover {
                color: var(--text);
            }

        .modal-body {
            padding: 1.5rem;
        }

        .order-info {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 2rem;
            margin-bottom: 2rem;
        }

        .order-section {
            margin-bottom: 1.5rem;
        }

        .section-title {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
            padding-bottom: 0.5rem;
            border-bottom: 1px solid #e2e8f0;
            color: var(--text);
        }

        .info-group {
            margin-bottom: 1rem;
        }

        .info-label {
            font-weight: 500;
            margin-bottom: 0.25rem;
            color: var(--text);
        }

        .info-value {
            color: var(--text-light);
        }

        .order-items {
            margin-bottom: 2rem;
        }

        .item {
            display: flex;
            padding: 1rem 0;
            border-bottom: 1px solid #e2e8f0;
        }

            .item:last-child {
                border-bottom: none;
            }

        .item-image {
            width: 80px;
            height: 80px;
            border-radius: 8px;
            background-color: #f3f4f6;
            margin-right: 1rem;
            object-fit: cover;
        }

        .item-details {
            flex: 1;
        }

        .item-name {
            font-weight: 600;
            margin-bottom: 0.25rem;
            color: var(--text);
        }

        .item-price {
            color: var(--text-light);
            font-size: 0.875rem;
        }

        .item-quantity {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        .item-total {
            font-weight: 600;
            text-align: right;
            color: var(--text);
        }

        .order-summary {
            background-color: #f8fafc;
            padding: 1.5rem;
            border-radius: 8px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.5rem;
        }

            .summary-row.total {
                font-weight: 700;
                font-size: 1.1rem;
                padding-top: 0.5rem;
                margin-top: 0.5rem;
                border-top: 1px solid #e2e8f0;
            }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 1rem;
            padding: 1.5rem;
            border-top: 1px solid #e2e8f0;
        }

        .tracking-info {
            margin-top: 1.5rem;
            background-color: #f8fafc;
            padding: 1.5rem;
            border-radius: 8px;
        }

        .tracking-timeline {
            margin-top: 1rem;
        }

        .timeline-item {
            display: flex;
            margin-bottom: 1.5rem;
            position: relative;
        }

            .timeline-item:last-child {
                margin-bottom: 0;
            }

            .timeline-item:not(:last-child)::after {
                content: '';
                position: absolute;
                top: 24px;
                left: 10px;
                width: 2px;
                height: calc(100% - 10px);
                background-color: #e2e8f0;
            }

        .timeline-badge {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background-color: var(--primary);
            margin-right: 1rem;
            z-index: 1;
        }

        .timeline-content {
            flex: 1;
        }

        .timeline-date {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        .timeline-title {
            font-weight: 600;
            color: var(--text);
        }

        .timeline-description {
            font-size: 0.875rem;
            color: var(--text-light);
        }

        /* Footer */
        footer {
            background-color: #1f2937;
            color: var(--text-light);
            padding: 3rem 0;
            margin-top: 3rem;
        }

            footer a {
                color: var(--text-light);
                text-decoration: none;
                transition: color 0.3s ease;
            }

                footer a:hover {
                    color: var(--primary);
                }

            footer .footer-logo {
                font-size: 1.5rem;
                font-weight: 700;
                color: var(--primary);
            }

        .footer-item h4 {
            color: var(--white);
            margin-bottom: 1rem;
        }

        /* Back to Top */
        .back-to-top {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background-color: var(--primary);
            color: var(--white);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            transition: background-color 0.3s ease;
        }

            .back-to-top:hover {
                background-color: var(--primary-hover);
            }

        /* Responsive */
        @media (max-width: 768px) {
            header {
                flex-direction: column;
                align-items: flex-start;
                gap: 1rem;
            }

            nav ul {
                flex-direction: column;
                gap: 0.5rem;
            }

            .filter-item {
                min-width: 100%;
            }

            .orders-table {
                display: block;
                overflow-x: auto;
            }

            .order-info {
                grid-template-columns: 1fr;
                gap: 1rem;
            }
        }
    </style>
</head>
<body>
    <!-- Main content -->
    <div class="container">
        <h1 class="page-title">Quản lý Đơn hàng</h1>

        <!-- Filters -->
        <div class="order-filters">
            <div class="filter-row">
                <div class="filter-item">
                    <label for="order-status">Trạng thái</label>
                    <select id="order-status">
                        <option value="">Tất cả trạng thái</option>
                        <option value="processing">Đang xử lý</option>
                        <option value="delivered">Đã giao hàng</option>
                        <option value="canceled">Đã hủy</option>
                    </select>
                </div>
                <div class="filter-item">
                    <label for="date-from">Từ ngày</label>
                    <input type="date" id="date-from">
                </div>
                <div class="filter-item">
                    <label for="date-to">Đến ngày</label>
                    <input type="date" id="date-to">
                </div>
            </div>
            <div class="filter-row">
                <div class="filter-item">
                    <label for="order-id">Mã đơn hàng</label>
                    <input type="text" id="order-id" placeholder="Nhập mã đơn hàng...">
                </div>
            </div>
            <div class="filter-buttons">
                <button class="btn btn-secondary" onclick="resetFilters()">Đặt lại</button>
                <button class="btn btn-primary" onclick="filterOrders()">Lọc đơn hàng</button>
            </div>
        </div>

        <!-- Order List -->
        <div class="order-list">
            <table class="orders-table">
                <thead>
                    <tr>
                        <th>Mã đơn hàng</th>
                        <th>Ngày đặt</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Thao tác</th>
                    </tr>
                </thead>
                <tbody id="order-table-body">
                    <!-- Nội dung sẽ được tạo động bởi JavaScript -->
                </tbody>
            </table>

            <!-- Pagination -->
            <div class="pagination">
                <div class="page-info" id="page-info">
                    <!-- Thông tin phân trang sẽ được cập nhật động -->
                </div>
                <div class="page-controls" id="page-controls">
                    <!-- Các nút phân trang sẽ được tạo động -->
                </div>
            </div>
        </div>
    </div>

    <!-- Order Details Modal -->
    <div class="modal-backdrop" id="orderModal">
        <div class="modal">
            <div class="modal-header">
                <h2 class="modal-title">Chi tiết đơn hàng</h2>
                <button class="modal-close" onclick="closeOrderModal()">×</button>
            </div>
            <div class="modal-body">
                <div class="order-info">
                    <div>
                        <div class="order-section">
                            <h3 class="section-title">Thông tin đơn hàng</h3>
                            <div class="info-group">
                                <div class="info-label">Mã đơn hàng</div>
                                <div class="info-value" id="modal-order-id"></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Ngày đặt</div>
                                <div class="info-value" id="modal-order-date"></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Trạng thái</div>
                                <div class="info-value" id="modal-order-status"></div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Phương thức thanh toán</div>
                                <div class="info-value">Thanh toán khi nhận hàng (COD)</div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Trạng thái thanh toán</div>
                                <div class="info-value" id="modal-payment-status"></div>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="order-section">
                            <h3 class="section-title">Thông tin giao hàng</h3>
                            <div class="info-group">
                                <div class="info-label">Người nhận</div>
                                <div class="info-value">Nguyễn Văn A</div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Số điện thoại</div>
                                <div class="info-value">0987654321</div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Email</div>
                                <div class="info-value">nguyenvana@email.com</div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Địa chỉ</div>
                                <div class="info-value">123 Đường Lê Lợi, Quận 1, TP. Hồ Chí Minh</div>
                            </div>
                            <div class="info-group">
                                <div class="info-label">Phương thức vận chuyển</div>
                                <div class="info-value">Giao hàng tiêu chuẩn</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="order-section">
                    <h3 class="section-title">Sản phẩm đặt mua</h3>
                    <div class="order-items" id="modal-order-items">
                        <!-- Nội dung sẽ được tạo động -->
                    </div>
                    <div class="order-summary" id="modal-order-summary">
                        <!-- Tổng tiền sẽ được tạo động -->
                    </div>
                </div>
                <div class="tracking-info">
                    <h3 class="section-title">Theo dõi đơn hàng</h3>
                    <div class="tracking-timeline" id="modal-tracking-timeline">
                        <!-- Lịch sử theo dõi sẽ được tạo động -->
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" onclick="closeOrderModal()">Đóng</button>
                <button class="btn btn-primary" id="reorder-btn" onclick="reorder()">Mua lại</button>
            </div>
        </div>
    </div>
    <script>
        // Dữ liệu đơn hàng gốc (giả lập, thêm nhiều đơn hàng để test phân trang)
        let orders = [
            {
                id: "DH001",
                date: "2025-03-01",
                total: "126.000đ",
                status: "processing",
                items: [
                    { name: "Táo Gala", price: "30.000đ/kg", quantity: "2kg", total: "60.000đ" },
                    { name: "Chuối Đà Lạt", price: "20.000đ/kg", quantity: "3kg", total: "60.000đ" }
                ],
                tracking: [
                    { date: "01/03/2025 15:00", title: "Đang xử lý", description: "Đơn hàng đang được chuẩn bị tại kho" },
                    { date: "01/03/2025 14:30", title: "Đã xác nhận", description: "Đơn hàng của bạn đã được xác nhận" }
                ]
            },
            {
                id: "DH002",
                date: "2025-02-28",
                total: "250.000đ",
                status: "delivered",
                items: [
                    { name: "Cam Sành", price: "25.000đ/kg", quantity: "10kg", total: "250.000đ" }
                ],
                tracking: [
                    { date: "28/02/2025 16:30", title: "Đã giao hàng", description: "Đơn hàng đã được giao thành công" },
                    { date: "28/02/2025 08:15", title: "Đang giao hàng", description: "Đơn hàng đang được giao đến địa chỉ của bạn" }
                ]
            },
            {
                id: "DH003",
                date: "2025-02-25",
                total: "96.000đ",
                status: "canceled",
                items: [
                    { name: "Dưa Hấu", price: "12.000đ/kg", quantity: "8kg", total: "96.000đ" }
                ],
                tracking: [
                    { date: "25/02/2025 14:00", title: "Đã hủy", description: "Đơn hàng đã bị hủy" },
                    { date: "14:26 08/03/2025", title: "Đã hủy", description: "Đơn hàng đã bị hủy bởi người dùng" }
                ]
            },
            {
                id: "DH004",
                date: "2025-02-20",
                total: "150.000đ",
                status: "processing",
                items: [
                    { name: "Xoài Cát", price: "50.000đ/kg", quantity: "3kg", total: "150.000đ" }
                ],
                tracking: [
                    { date: "20/02/2025 09:00", title: "Đang xử lý", description: "Đơn hàng đang được chuẩn bị tại kho" }
                ]
            },
            {
                id: "DH005",
                date: "2025-02-18",
                total: "200.000đ",
                status: "delivered",
                items: [
                    { name: "Nho Mẫu Đơn", price: "100.000đ/kg", quantity: "2kg", total: "200.000đ" }
                ],
                tracking: [
                    { date: "18/02/2025 17:00", title: "Đã giao hàng", description: "Đơn hàng đã được giao thành công" }
                ]
            },
            {
                id: "DH006",
                date: "2025-02-15",
                total: "180.000đ",
                status: "processing",
                items: [
                    { name: "Lê Hàn Quốc", price: "60.000đ/kg", quantity: "3kg", total: "180.000đ" }
                ],
                tracking: [
                    { date: "15/02/2025 10:00", title: "Đang xử lý", description: "Đơn hàng đang được chuẩn bị tại kho" }
                ]
            },
            {
                id: "DH007",
                date: "2025-02-10",
                total: "120.000đ",
                status: "canceled",
                items: [
                    { name: "Chanh Không Hạt", price: "40.000đ/kg", quantity: "3kg", total: "120.000đ" }
                ],
                tracking: [
                    { date: "10/02/2025 14:00", title: "Đã hủy", description: "Đơn hàng đã bị hủy" }
                ]
            }
        ];

        // Phân trang
        const itemsPerPage = 5;
        let currentPage = 1;
        let filteredOrders = [...orders]; // Danh sách đơn hàng đã lọc
        let currentOrderId = null; // Lưu ID đơn hàng đang xem trong modal

        // Hiển thị danh sách đơn hàng theo trang
        function displayOrders() {
            const tbody = document.getElementById("order-table-body");
            tbody.innerHTML = "";

            const startIndex = (currentPage - 1) * itemsPerPage;
            const endIndex = startIndex + itemsPerPage;
            const paginatedOrders = filteredOrders.slice(startIndex, endIndex);

            paginatedOrders.forEach(order => {
                const row = document.createElement("tr");
                row.setAttribute("data-order-id", order.id);
                row.setAttribute("data-status", order.status);
                row.setAttribute("data-date", order.date);
                row.setAttribute("onclick", `showOrderDetails('${order.id}')`);
                row.innerHTML = `
                        <td>#${order.id}</td>
                        <td>${order.date.split('-').reverse().join('/')}</td>
                        <td>${order.total}</td>
                        <td><span class="status-badge status-${order.status}">${getStatusText(order.status)}</span></td>
                        <td>
                            <button class="action-btn">Chi tiết</button>
                            ${order.status === "processing" ? `<button class="action-btn cancel-btn" onclick="cancelOrder('${order.id}', event)">Hủy</button>` : ""}
                        </td>
                    `;
                tbody.appendChild(row);
            });

            updatePagination();
        }

        // Chuyển trạng thái thành text
        function getStatusText(status) {
            switch (status) {
                case "processing": return "Đang xử lý";
                case "delivered": return "Đã giao hàng";
                case "canceled": return "Đã hủy";
                default: return status;
            }
        }

        // Cập nhật phân trang
        function updatePagination() {
            const totalItems = filteredOrders.length;
            const totalPages = Math.ceil(totalItems / itemsPerPage);
            const pageInfo = document.getElementById("page-info");
            const pageControls = document.getElementById("page-controls");

            // Cập nhật thông tin phân trang
            const start = (currentPage - 1) * itemsPerPage + 1;
            const end = Math.min(currentPage * itemsPerPage, totalItems);
            pageInfo.textContent = `Hiển thị ${start}-${end} của ${totalItems} đơn hàng`;

            // Tạo các nút phân trang
            pageControls.innerHTML = "";
            const prevButton = document.createElement("button");
            prevButton.textContent = "«";
            prevButton.disabled = currentPage === 1;
            prevButton.onclick = () => {
                if (currentPage > 1) {
                    currentPage--;
                    displayOrders();
                }
            };
            pageControls.appendChild(prevButton);

            for (let i = 1; i <= totalPages; i++) {
                const pageButton = document.createElement("button");
                pageButton.textContent = i;
                if (i === currentPage) {
                    pageButton.classList.add("current-page");
                }
                pageButton.onclick = () => {
                    currentPage = i;
                    displayOrders();
                };
                pageControls.appendChild(pageButton);
            }

            const nextButton = document.createElement("button");
            nextButton.textContent = "»";
            nextButton.disabled = currentPage === totalPages;
            nextButton.onclick = () => {
                if (currentPage < totalPages) {
                    currentPage++;
                    displayOrders();
                }
            };
            pageControls.appendChild(nextButton);
        }

        // Lọc đơn hàng
        function filterOrders() {
            const status = document.getElementById("order-status").value;
            const dateFrom = document.getElementById("date-from").value;
            const dateTo = document.getElementById("date-to").value;
            const orderId = document.getElementById("order-id").value.toUpperCase();

            filteredOrders = orders.filter(order => {
                let match = true;

                // Lọc theo trạng thái
                if (status && order.status !== status) {
                    match = false;
                }

                // Lọc theo mã đơn hàng
                if (orderId && !order.id.includes(orderId)) {
                    match = false;
                }

                // Lọc theo ngày
                const orderDate = new Date(order.date);
                if (dateFrom) {
                    const fromDate = new Date(dateFrom);
                    if (orderDate < fromDate) match = false;
                }
                if (dateTo) {
                    const toDate = new Date(dateTo);
                    if (orderDate > toDate) match = false;
                }

                return match;
            });

            currentPage = 1; // Reset về trang đầu tiên sau khi lọc
            displayOrders();
        }

        // Đặt lại bộ lọc
        function resetFilters() {
            document.getElementById("order-status").value = "";
            document.getElementById("date-from").value = "";
            document.getElementById("date-to").value = "";
            document.getElementById("order-id").value = "";
            filteredOrders = [...orders];
            currentPage = 1; // Reset về trang đầu tiên
            displayOrders();
        }

        // Hủy đơn hàng
        function cancelOrder(orderId, event) {
            event.stopPropagation(); // Ngăn sự kiện onclick của hàng
            if (confirm(`Bạn có chắc chắn muốn hủy đơn hàng #${orderId}?`)) {
                const order = orders.find(o => o.id === orderId);
                if (order) {
                    order.status = "canceled";
                    order.tracking.push({
                        date: new Date().toLocaleString("vi-VN", { day: "2-digit", month: "2-digit", year: "numeric", hour: "2-digit", minute: "2-digit" }),
                        title: "Đã hủy",
                        description: "Đơn hàng đã bị hủy bởi người dùng"
                    });
                    filteredOrders = [...orders]; // Cập nhật danh sách đã lọc
                    displayOrders();
                }
            }
        }

        // Hiển thị chi tiết đơn hàng
        function showOrderDetails(orderId) {
            const order = orders.find(o => o.id === orderId);
            if (!order) return;

            currentOrderId = orderId; // Lưu ID đơn hàng hiện tại để sử dụng trong reorder

            const modal = document.getElementById("orderModal");
            const modalTitle = modal.querySelector(".modal-title");
            const modalOrderId = modal.querySelector("#modal-order-id");
            const modalOrderDate = modal.querySelector("#modal-order-date");
            const modalOrderStatus = modal.querySelector("#modal-order-status");
            const modalPaymentStatus = modal.querySelector("#modal-payment-status");
            const orderItems = modal.querySelector("#modal-order-items");
            const orderSummary = modal.querySelector("#modal-order-summary");
            const trackingTimeline = modal.querySelector("#modal-tracking-timeline");

            // Cập nhật tiêu đề
            modalTitle.textContent = `Chi tiết đơn hàng #${orderId}`;

            // Cập nhật thông tin đơn hàng
            modalOrderId.textContent = `#${order.id}`;
            modalOrderDate.textContent = `${order.date.split('-').reverse().join('/')} 14:30`;
            modalOrderStatus.innerHTML = `<span class="status-badge status-${order.status}">${getStatusText(order.status)}</span>`;
            modalPaymentStatus.textContent = order.status === "delivered" ? "Đã thanh toán" : "Chưa thanh toán";

            // Cập nhật danh sách sản phẩm
            orderItems.innerHTML = order.items.map(item => `
                    <div class="item">
                        <img src="img/placeholder.jpg" alt="Sản phẩm" class="item-image">
                        <div class="item-details">
                            <div class="item-name">${item.name}</div>
                            <div class="item-price">${item.price}</div>
                            <div class="item-quantity">Số lượng: ${item.quantity}</div>
                        </div>
                        <div class="item-total">${item.total}</div>
                    </div>
                `).join("");

            // Cập nhật tổng tiền
            orderSummary.innerHTML = `
                    <div class="summary-row">
                        <div>Tạm tính</div>
                        <div>${order.total}</div>
                    </div>
                    <div class="summary-row">
                        <div>Phí vận chuyển</div>
                        <div>6.000đ</div>
                    </div>
                    <div class="summary-row total">
                        <div>Tổng cộng</div>
                        <div>${order.total}</div>
                    </div>
                `;

            // Cập nhật theo dõi đơn hàng
            trackingTimeline.innerHTML = order.tracking.map(track => `
                    <div class="timeline-item">
                        <div class="timeline-badge"></div>
                        <div class="timeline-content">
                            <div class="timeline-date">${track.date}</div>
                            <div class="timeline-title">${track.title}</div>
                            <div class="timeline-description">${track.description}</div>
                        </div>
                    </div>
                `).join("");

            modal.style.display = "block";
            document.body.style.overflow = "hidden";
        }

        // Đóng modal
        function closeOrderModal() {
            document.getElementById("orderModal").style.display = "none";
            document.body.style.overflow = "auto";
            currentOrderId = null; // Reset ID đơn hàng hiện tại
        }

        // Xử lý mua lại đơn hàng
        function reorder() {
            if (!currentOrderId) return;

            const order = orders.find(o => o.id === currentOrderId);
            if (!order) return;

            // Tạo mã đơn hàng mới
            const newOrderId = `DH${String(orders.length + 1).padStart(3, '0')}`;
            const today = new Date();
            const newOrderDate = today.toISOString().split('T')[0]; // Lấy ngày hiện tại dạng YYYY-MM-DD

            // Tạo đơn hàng mới
            const newOrder = {
                id: newOrderId,
                date: newOrderDate,
                total: order.total, // Giữ nguyên tổng tiền
                status: "processing", // Trạng thái mặc định là "Đang xử lý"
                items: [...order.items], // Sao chép danh sách sản phẩm
                tracking: [
                    {
                        date: today.toLocaleString("vi-VN", { day: "2-digit", month: "2-digit", year: "numeric", hour: "2-digit", minute: "2-digit" }),
                        title: "Đã xác nhận",
                        description: "Đơn hàng của bạn đã được xác nhận"
                    }
                ]
            };

            // Thêm đơn hàng mới vào danh sách
            orders.push(newOrder);
            filteredOrders = [...orders]; // Cập nhật danh sách đã lọc
            currentPage = 1; // Reset về trang đầu tiên để thấy đơn hàng mới
            displayOrders();

            // Đóng modal
            closeOrderModal();

            // Thông báo thành công
            alert(`Đơn hàng mới #${newOrderId} đã được tạo thành công!`);
        }

        // Khởi tạo danh sách đơn hàng khi tải trang
        window.onload = () => {
            filteredOrders = [...orders];
            displayOrders();
        };
    </script>
</body>
<?php
$content = ob_get_clean();
include "includes/Layoutvegefoods.php";
?>