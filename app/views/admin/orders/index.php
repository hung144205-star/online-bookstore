<?php include BASE_PATH . '/app/views/layouts/admin_layout.php'; ?>

<!-- Page Header -->
<div class="admin-header">
    <h1 class="admin-title">Quản lý đơn hàng</h1>
    <p class="admin-subtitle">Xem và quản lý tất cả đơn hàng trong hệ thống</p>
</div>

<!-- Filter Section -->
<div class="admin-section mb-4">
    <form method="GET">
        <div class="d-flex align-items-center gap-3">
            <label class="text-muted">Lọc theo trạng thái:</label>
            <select class="form-select" name="status" onchange="this.form.submit()" style="width: 200px;">
                <option value="">Tất cả trạng thái</option>
                <option value="pending" <?= ($currentStatus == 'pending') ? 'selected' : '' ?>>Đang chờ</option>
                <option value="confirmed" <?= ($currentStatus == 'confirmed') ? 'selected' : '' ?>>Đã xác nhận</option>
                <option value="shipped" <?= ($currentStatus == 'shipped') ? 'selected' : '' ?>>Đang giao</option>
                <option value="completed" <?= ($currentStatus == 'completed') ? 'selected' : '' ?>>Hoàn thành</option>
                <option value="cancelled" <?= ($currentStatus == 'cancelled') ? 'selected' : '' ?>>Đã hủy</option>
            </select>
            <?php if (!empty($orders)): ?>
                <span class="text-muted ms-auto">Tổng: <strong><?= count($orders) ?> đơn hàng</strong></span>
            <?php endif; ?>
        </div>
    </form>
</div>

<!-- Orders Table -->
<div class="admin-section">
    <?php if (!empty($orders)): ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">Mã đơn</th>
                        <th>Khách hàng</th>
                        <th style="width: 120px;">Tổng tiền</th>
                        <th style="width: 140px;">Trạng thái</th>
                        <th style="width: 140px;">Ngày đặt</th>
                        <th style="width: 100px;"></th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orders as $order): ?>
                        <tr>
                            <td><span class="order-id">#<?= $order['id'] ?></span></td>
                            <td><?= e($order['user_name']) ?></td>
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
                                <a href="<?= e(url('/admin/orders/' . $order['id'])) ?>" class="btn-action" title="Xem chi tiết">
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
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color: var(--color-border); margin-bottom: 1rem;">
                <circle cx="9" cy="21" r="1"></circle>
                <circle cx="20" cy="21" r="1"></circle>
                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
            </svg>
            <p>Không có đơn hàng nào.</p>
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
