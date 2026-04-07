<?php $this->generateCsrfToken(); ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Chi tiết đơn hàng - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

    <div class="container mt-4">
        <h2>Chi tiết đơn hàng #<?= $order['id'] ?></h2>

        <div class="row">
            <div class="col-md-6">
                <h4>Thông tin khách hàng</h4>
                <p><strong>Tên:</strong> <?= e($order['user_name']) ?></p>
                <p><strong>Email:</strong> <?= e($order['user_email']) ?></p>
                <p><strong>Địa chỉ:</strong> <?= e($order['address']) ?></p>
                <p><strong>Số điện thoại:</strong> <?= e($order['phone']) ?></p>
            </div>

            <div class="col-md-6">
                <h4>Thông tin đơn hàng</h4>
                <p><strong>Ngày đặt:</strong> <?= date('d/m/Y H:i', strtotime($order['created_at'])) ?></p>
                <p><strong>Trạng thái:</strong>
                    <?php
                    $statusLabels = [
                        'pending' => 'Đang chờ',
                        'confirmed' => 'Đã xác nhận',
                        'shipped' => 'Đang giao',
                        'completed' => 'Hoàn thành',
                        'cancelled' => 'Đã hủy'
                    ];
                    echo $statusLabels[$order['status']] ?? $order['status'];
                    ?>
                </p>
                <p><strong>Tổng tiền:</strong> <?= number_format($order['total_price'], 0, ',', '.') ?>đ</p>
            </div>
        </div>

        <h4 class="mt-4">Sản phẩm trong đơn hàng</h4>
        <div class="table-responsive">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Sách</th>
                        <th>Giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($orderItems as $item): ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if ($item['cover']): ?>
                                        <img src="<?= e(cover_url($item['cover'])) ?>" alt="<?= e($item['title']) ?>" style="width: 50px; height: 70px; object-fit: cover; margin-right: 10px;" onerror="this.onerror=null;this.src='<?= e(placeholder_cover_url()) ?>';">
                                    <?php endif; ?>
                                    <div>
                                        <strong><?= e($item['title']) ?></strong><br>
                                        <?= e($item['author']) ?>
                                    </div>
                                </div>
                            </td>
                            <td><?= number_format($item['price'], 0, ',', '.') ?>đ</td>
                            <td><?= $item['quantity'] ?></td>
                            <td><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            <a href="<?= e(url('/orders')) ?>" class="btn btn-secondary">Quay lại lịch sử đơn hàng</a>
        </div>
    </div>

    <?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>
</body>

</html>