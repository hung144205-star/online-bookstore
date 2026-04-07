<?php $this->generateCsrfToken(); ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thanh toán - BookStore</title>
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
                <li class="breadcrumb-item"><a href="<?= e(url('/cart')) ?>" class="text-muted text-decoration-none">Giỏ hàng</a></li>
                <li class="breadcrumb-item active" aria-current="page">Thanh toán</li>
            </ol>
        </nav>

        <h2 class="section-title mb-4">Thông tin thanh toán</h2>

        <div class="row">
            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="mb-4 pb-3 border-bottom">Thông tin giao hàng</h5>
                        <form method="POST" action="<?= e(url('/order/place')) ?>">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                            <div class="mb-4">
                                <label for="address" class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                                <textarea class="form-control" id="address" name="address" rows="3" placeholder="Nhập địa chỉ đầy đủ của bạn" required><?= old('address') ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="phone" name="phone" value="<?= old('phone') ?>" placeholder="0xxxxxxxxx" required>
                            </div>

                            <div class="d-flex gap-2">
                                <a href="<?= e(url('/cart')) ?>" class="btn btn-outline-secondary">
                                    <i class="bi bi-arrow-left me-2"></i>Quay lại
                                </a>
                                <button type="submit" class="btn btn-primary flex-grow-1">
                                    <i class="bi bi-check-circle me-2"></i>Xác nhận đặt hàng
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <h5 class="mb-4 pb-3 border-bottom">Đơn hàng của bạn</h5>
                        
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="fw-medium text-muted small">Sách</th>
                                        <th class="fw-medium text-muted small text-center">SL</th>
                                        <th class="fw-medium text-muted small text-end">Thành tiền</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($cartItems as $item): ?>
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-light rounded me-3" style="width: 40px; height: 50px; display: flex; align-items: center; justify-content: center;">
                                                        <?php if ($item['cover']): ?>
                                                            <img src="<?= e(cover_url($item['cover'])) ?>" alt="" class="img-fluid" style="max-height: 100%; object-fit: cover;" onerror="this.style.display='none'">
                                                        <?php endif; ?>
                                                        <i class="bi bi-book text-muted small"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-medium small"><?= e($item['title']) ?></div>
                                                        <div class="text-muted small"><?= number_format($item['price'], 0, ',', '.') ?>đ</div>
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="text-center"><?= $item['quantity'] ?></td>
                                            <td class="text-end fw-medium"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                                <tfoot class="border-top">
                                    <tr>
                                        <td colspan="2" class="text-end pt-3"><strong>Tạm tính:</strong></td>
                                        <td class="text-end pt-3"><?= number_format($total, 0, ',', '.') ?>đ</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="text-end"><strong>Phí vận chuyển:</strong></td>
                                        <td class="text-end text-success">Miễn phí</td>
                                    </tr>
                                    <tr>
                                        <td colspan="2" class="text-end pt-3"><strong class="fs-5">Tổng cộng:</strong></td>
                                        <td class="text-end pt-3"><strong class="fs-5"><?= number_format($total, 0, ',', '.') ?>đ</strong></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>
</body>

</html>
