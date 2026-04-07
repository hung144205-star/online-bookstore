<?php $this->generateCsrfToken(); ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Đặt hàng thành công - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

    <div class="container mt-4">
        <div class="alert alert-success">
            <h3>Đặt hàng thành công!</h3>
            <p>Cảm ơn bạn đã mua sắm tại BookStore.</p>
            <p><strong>Mã đơn hàng:</strong> <?= $order['id'] ?></p>
            <p><strong>Tổng tiền:</strong> <?= number_format($order['total_price'], 0, ',', '.') ?>đ</p>
            <p>Chúng tôi sẽ liên hệ với bạn sớm để xác nhận đơn hàng.</p>
        </div>

        <div class="d-flex gap-2">
            <a href="<?= e(url('/orders')) ?>" class="btn btn-primary">Xem lịch sử đơn hàng</a>
            <a href="<?= e(url('/')) ?>" class="btn btn-secondary">Về trang chủ</a>
        </div>
    </div>

    <?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>
</body>

</html>