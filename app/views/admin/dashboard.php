<?php include BASE_PATH . '/app/views/layouts/admin_layout.php'; ?>

<!-- Page Header -->
<div class="admin-header">
    <h1 class="admin-title">Dashboard</h1>
    <p class="admin-subtitle">Tổng quan hệ thống</p>
</div>

<!-- Stats Cards -->
<div class="row g-4 mb-5">
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card">
            <div class="admin-stat-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="12" y1="1" x2="12" y2="23"></line>
                    <path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
                </svg>
            </div>
            <div class="admin-stat-info">
                <p class="admin-stat-label">Doanh thu hôm nay</p>
                <p class="admin-stat-value"><?= number_format($todayRevenue, 0, ',', '.') ?>đ</p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card">
            <div class="admin-stat-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="9" cy="21" r="1"></circle>
                    <circle cx="20" cy="21" r="1"></circle>
                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                </svg>
            </div>
            <div class="admin-stat-info">
                <p class="admin-stat-label">Đơn hàng hôm nay</p>
                <p class="admin-stat-value"><?= $todayOrders ?></p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card">
            <div class="admin-stat-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                    <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
                </svg>
            </div>
            <div class="admin-stat-info">
                <p class="admin-stat-label">Tổng số sách</p>
                <p class="admin-stat-value"><?= $totalBooks ?></p>
            </div>
        </div>
    </div>
    <div class="col-xl-3 col-md-6">
        <div class="admin-stat-card">
            <div class="admin-stat-icon">
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
            </div>
            <div class="admin-stat-info">
                <p class="admin-stat-label">Tổng người dùng</p>
                <p class="admin-stat-value"><?= $totalUsers ?></p>
            </div>
        </div>
    </div>
</div>

<!-- Recent Orders -->
<div class="admin-section">
    <div class="section-header">
        <h3 class="section-title mb-0">Đơn hàng gần đây</h3>
        <a href="<?= e(url('/admin/orders')) ?>" class="btn btn-sm btn-outline-secondary">Xem tất cả</a>
    </div>

    <?php if (!empty($recentOrders)): ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Mã đơn</th>
                        <th>Khách hàng</th>
                        <th>Tổng tiền</th>
                        <th>Trạng thái</th>
                        <th>Ngày đặt</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($recentOrders as $order): ?>
                        <tr>
                            <td><span class="order-id">#<?= $order['id'] ?></span></td>
                            <td><?= e($order['user_name'] ?? ('Khách hàng #' . $order['user_id'])) ?></td>
                            <td><span class="order-total"><?= number_format($order['total_price'], 0, ',', '.') ?>đ</span></td>
                            <td>
                                <?php
                                $statusLabels = [
                                    'pending' => ['label' => 'Đang chờ', 'class' => 'status-pending'],
                                    'confirmed' => ['label' => 'Đã xác nhận', 'class' => 'status-confirmed'],
                                    'shipped' => ['label' => 'Đang giao', 'class' => 'status-shipped'],
                                    'completed' => ['label' => 'Hoàn thành', 'class' => 'status-completed'],
                                    'cancelled' => ['label' => 'Đã hủy', 'class' => 'status-cancelled']
                                ];
                                $status = $statusLabels[$order['status']] ?? ['label' => $order['status'], 'class' => ''];
                                ?>
                                <span class="status-badge <?= $status['class'] ?>"><?= $status['label'] ?></span>
                            </td>
                            <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                            <td>
                                <a href="<?= e(url('/admin/orders/' . $order['id'])) ?>" class="btn-action">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
                                        <circle cx="12" cy="12" r="3"></circle>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state py-5">
            <svg width="48" height="48" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color: var(--color-border); margin-bottom: 1rem;">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <p>Chưa có đơn hàng nào.</p>
        </div>
    <?php endif; ?>
</div>

</main>
</div>

<!-- Admin Footer -->
<footer class="admin-footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-center">
                <p class="mb-0 text-muted">&copy; 2026 BookStore Admin. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>