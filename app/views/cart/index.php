<?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

<!-- Hero Section -->
<section class="hero" style="padding: 3rem 0;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1 class="fw-light">Giỏ hàng</h1>
                <p class="text-muted">Xem lại và thanh toán đơn hàng của bạn</p>
            </div>
        </div>
    </div>
</section>

<div class="container mb-5">
    <?php if (!empty($cartItems)): ?>
        <form method="POST" action="<?= e(url('/cart/update')) ?>">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

            <div class="row">
                <!-- Cart Items -->
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-0">
                            <?php foreach ($cartItems as $item): ?>
                                <div class="cart-item p-4 border-bottom">
                                    <div class="row align-items-center">
                                        <div class="col-md-2 col-3">
                                            <div class="cart-item-image bg-light rounded overflow-hidden" style="height: 80px; display: flex; align-items: center; justify-content: center;">
                                                <?php if ($item['cover']): ?>
                                                    <img src="<?= e(cover_url($item['cover'])) ?>" alt="<?= e($item['title']) ?>" class="img-fluid" style="max-height: 100%; object-fit: cover;" onerror="this.onerror=null;this.src='<?= e(placeholder_cover_url()) ?>';">
                                                <?php else: ?>
                                                    <i class="bi bi-book text-muted fs-2"></i>
                                                <?php endif; ?>
                                            </div>
                                        </div>

                                        <div class="col-md-4 col-9">
                                            <h6 class="cart-item-title mb-1 fw-medium"><?= e($item['title']) ?></h6>
                                            <p class="cart-item-author text-muted small mb-0"><?= e($item['author']) ?></p>
                                            <p class="cart-item-price fw-semibold mt-1"><?= number_format($item['price'], 0, ',', '.') ?>đ</p>
                                        </div>

                                        <div class="col-md-2 col-6 mt-3 mt-md-0">
                                            <input type="number" name="quantity_<?= $item['book_id'] ?>"
                                                value="<?= $item['quantity'] ?>"
                                                min="1" max="99"
                                                class="form-control text-center">
                                            <input type="hidden" name="book_id_<?= $item['book_id'] ?>" value="<?= $item['book_id'] ?>">
                                        </div>

                                        <div class="col-md-3 col-4 mt-3 mt-md-0 text-end">
                                            <span class="fw-semibold"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?>đ</span>
                                        </div>

                                        <div class="col-md-1 col-2 mt-3 mt-md-0 text-end">
                                            <form method="POST" action="<?= e(url('/cart/remove')) ?>" style="display: inline;" onsubmit="return confirm('Xác nhận xóa sách này khỏi giỏ hàng?')">
                                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                                <input type="hidden" name="book_id" value="<?= $item['book_id'] ?>">
                                                <button type="submit" class="btn btn-link text-muted p-0" title="Xóa">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="d-flex justify-content-between align-items-center">
                        <a href="<?= e(url('/books')) ?>" class="btn btn-outline-secondary">
                            <i class="bi bi-arrow-left me-2"></i>Tiếp tục mua sắm
                        </a>
                        <button type="submit" class="btn btn-light border">
                            <i class="bi bi-arrow-clockwise me-2"></i>Cập nhật giỏ hàng
                        </button>
                    </div>
                </div>

                <!-- Cart Summary -->
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm">
                        <div class="card-body p-4">
                            <h5 class="mb-4 pb-3 border-bottom">Tóm tắt đơn hàng</h5>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Tạm tính</span>
                                <span><?= number_format($total, 0, ',', '.') ?>đ</span>
                            </div>

                            <div class="d-flex justify-content-between mb-3">
                                <span class="text-muted">Phí vận chuyển</span>
                                <span class="text-success">Miễn phí</span>
                            </div>

                            <hr class="my-3">

                            <div class="d-flex justify-content-between mb-4">
                                <span class="fw-semibold">Tổng cộng</span>
                                <span class="fs-5 fw-semibold"><?= number_format($total, 0, ',', '.') ?>đ</span>
                            </div>

                            <a href="<?= e(url('/checkout')) ?>" class="btn btn-primary w-100 btn-lg">
                                <i class="bi bi-credit-card me-2"></i>Thanh toán
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    <?php else: ?>
        <div class="empty-state py-5">
            <i class="bi bi-bag fs-1 text-muted mb-3"></i>
            <h3 class="mt-4 mb-2 fw-light">Giỏ hàng trống</h3>
            <p class="text-muted mb-4">Bạn chưa có sản phẩm nào trong giỏ hàng</p>
            <a href="<?= e(url('/books')) ?>" class="btn btn-primary">
                <i class="bi bi-shop me-2"></i>Mua sắm ngay
            </a>
        </div>
    <?php endif; ?>
</div>

<?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>
