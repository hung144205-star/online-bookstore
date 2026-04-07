<?php $this->generateCsrfToken(); ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lịch sử đơn hàng - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="<?= e(url('/public/css/style.css')) ?>" rel="stylesheet">
</head>

<body>
    <?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

    <div class="container mt-5 mb-5">
        <!-- Breadcrumb -->
        <nav aria-label="breadcrumb" class="mb-4">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>" class="text-muted text-decoration-none">Trang chủ</a></li>
                <li class="breadcrumb-item active" aria-current="page">Lịch sử đơn hàng</li>
            </ol>
        </nav>

        <h2 class="section-title">Lịch sử đơn hàng</h2>

        <?php if (!empty($orders)): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table align-middle mb-0">
                            <thead class="bg-light">
                                <tr>
                                    <th class="fw-medium text-muted small">Mã đơn</th>
                                    <th class="fw-medium text-muted small">Ngày đặt</th>
                                    <th class="fw-medium text-muted small">Tổng tiền</th>
                                    <th class="fw-medium text-muted small">Trạng thái</th>
                                    <th class="fw-medium text-muted small text-end">Hành động</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($orders as $order): ?>
                                    <tr>
                                        <td class="fw-semibold">#<?= $order['id'] ?></td>
                                        <td><?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></td>
                                        <td class="fw-semibold"><?= number_format($order['total_price'], 0, ',', '.') ?>đ</td>
                                        <td>
                                            <?php
                                            $statusConfig = [
                                                'pending' => ['text' => 'Đang chờ', 'class' => 'bg-light text-dark'],
                                                'confirmed' => ['text' => 'Đã xác nhận', 'class' => 'bg-light text-primary'],
                                                'shipped' => ['text' => 'Đang giao', 'class' => 'bg-light text-info'],
                                                'completed' => ['text' => 'Hoàn thành', 'class' => 'bg-light text-success'],
                                                'cancelled' => ['text' => 'Đã hủy', 'class' => 'bg-light text-danger']
                                            ];
                                            $status = $statusConfig[$order['status']] ?? ['text' => $order['status'], 'class' => 'bg-light'];
                                            ?>
                                            <span class="badge <?= $status['class'] ?> px-3"><?= $status['text'] ?></span>
                                        </td>
                                        <td class="text-end">
                                            <a href="<?= e(url('/orders/' . $order['id'])) ?>" class="btn btn-sm btn-outline-primary">
                                                <i class="bi bi-eye me-1"></i>Xem chi tiết
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="empty-state py-5">
                <i class="bi bi-receipt fs-1 text-muted mb-3"></i>
                <h4 class="mt-4 mb-2 fw-light">Chưa có đơn hàng nào</h4>
                <p class="text-muted mb-4">Bạn chưa đặt đơn hàng nào trong cửa hàng</p>
                <a href="<?= e(url('/books')) ?>" class="btn btn-primary">
                    <i class="bi bi-shop me-2"></i>Mua sắm ngay
                </a>
            </div>
        <?php endif; ?>
    </div>

    <?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>
</body>

</html>
