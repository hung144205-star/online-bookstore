<?php include BASE_PATH . '/app/views/layouts/admin_layout.php'; ?>

<!-- Page Header -->
<div class="admin-header">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div>
            <h1 class="admin-title mb-0">Chi tiết đơn hàng <span class="order-id">#<?= $order['id'] ?></span></h1>
            <p class="admin-subtitle mb-0 mt-1">Ngày đặt: <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
        </div>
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
        <span class="status-badge <?= $status['class'] ?>" style="font-size: 1rem;"><?= $status['label'] ?></span>
    </div>
</div>

<!-- Order Info Grid -->
<div class="row mb-4">
    <!-- Customer Info -->
    <div class="col-md-6 mb-4 mb-md-0">
        <div class="admin-section h-100">
            <h5 class="section-title mb-3" style="border-bottom: 1px solid var(--color-border); padding-bottom: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                    <circle cx="12" cy="7" r="4"></circle>
                </svg>
                Thông tin khách hàng
            </h5>
            <div class="info-row">
                <span class="info-label">Tên:</span>
                <span class="info-value"><?= e($order['user_name']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Email:</span>
                <span class="info-value"><?= e($order['user_email']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Số điện thoại:</span>
                <span class="info-value"><?= e($order['phone']) ?></span>
            </div>
            <div class="info-row">
                <span class="info-label">Địa chỉ:</span>
                <span class="info-value"><?= e($order['address']) ?></span>
            </div>
        </div>
    </div>

    <!-- Order Actions -->
    <div class="col-md-6">
        <div class="admin-section h-100">
            <h5 class="section-title mb-3" style="border-bottom: 1px solid var(--color-border); padding-bottom: 0.75rem;">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                </svg>
                Cập nhật đơn hàng
            </h5>
            <form method="POST" action="<?= e(url('/admin/orders/status')) ?>">
                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
                <div class="mb-3">
                    <label for="status" class="form-label text-muted">Trạng thái đơn hàng</label>
                    <select class="form-select" id="status" name="status">
                        <option value="pending" <?= ($order['status'] == 'pending') ? 'selected' : '' ?>>Đang chờ</option>
                        <option value="confirmed" <?= ($order['status'] == 'confirmed') ? 'selected' : '' ?>>Đã xác nhận</option>
                        <option value="shipped" <?= ($order['status'] == 'shipped') ? 'selected' : '' ?>>Đang giao</option>
                        <option value="completed" <?= ($order['status'] == 'completed') ? 'selected' : '' ?>>Hoàn thành</option>
                        <option value="cancelled" <?= ($order['status'] == 'cancelled') ? 'selected' : '' ?>>Đã hủy</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Cập nhật trạng thái</button>
            </form>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="admin-section mb-4">
    <h5 class="section-title mb-3" style="border-bottom: 1px solid var(--color-border); padding-bottom: 0.75rem;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
            <path d="M6 2L3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"></path>
            <line x1="3" y1="6" x2="21" y2="6"></line>
            <path d="M16 10a4 4 0 0 1-8 0"></path>
        </svg>
        Sản phẩm trong đơn hàng
    </h5>
    <div class="table-responsive">
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Sách</th>
                    <th style="width: 120px;">Giá</th>
                    <th style="width: 100px;">Số lượng</th>
                    <th style="width: 120px;">Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orderItems as $item): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <?php if ($item['cover']): ?>
                                    <img src="<?= e(cover_url($item['cover'])) ?>" alt="<?= e($item['title']) ?>" style="width: 50px; height: 70px; object-fit: cover; border-radius: 4px;" onerror="this.style.display='none'">
                                <?php else: ?>
                                    <div style="width: 50px; height: 70px; background-color: var(--color-border-light); border-radius: 4px; display: flex; align-items: center; justify-content: center;">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" style="color: var(--color-border);">
                                            <rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect>
                                        </svg>
                                    </div>
                                <?php endif; ?>
                                <div>
                                    <div class="fw-500"><?= e($item['title']) ?></div>
                                    <div class="text-muted small"><?= e($item['author']) ?></div>
                                </div>
                            </div>
                        </td>
                        <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><span class="fw-600"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr style="border-top: 2px solid var(--color-border);">
                    <td colspan="3" class="text-end" style="padding: 1rem;">
                        <span class="fw-600" style="font-size: 1.1rem;">Tổng cộng:</span>
                    </td>
                    <td style="padding: 1rem;">
                        <span class="fw-600" style="font-size: 1.1rem; color: var(--color-text);"><?= number_format($order['total_price'], 0, ',', '.') ?>đ</span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>

<!-- Back Button -->
<div class="mb-4">
    <a href="<?= e(url('/admin/orders')) ?>" class="btn btn-outline-secondary">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
            <line x1="19" y1="12" x2="5" y2="12"></line>
            <polyline points="12 19 5 12 12 5"></polyline>
        </svg>
        Quay lại danh sách đơn hàng
    </a>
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
