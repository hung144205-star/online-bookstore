<?php $this->generateCsrfToken(); ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thông tin tài khoản - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="<?= e(url('/public/css/style.css')) ?>" rel="stylesheet">
</head>

<body>
    <?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

    <div class="container mt-5 mb-5">
        <!-- Page Title -->
        <div class="row mb-4">
            <div class="col-12">
                <h2 class="section-title">Thông tin tài khoản</h2>
            </div>
        </div>

        <!-- Flash Messages -->
        <?php if (isset($_SESSION['flash']['success'])): ?>
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <?= e($_SESSION['flash']['success']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash']['success']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['flash']['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4">
                <?= e($_SESSION['flash']['error']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            <?php unset($_SESSION['flash']['error']); ?>
        <?php endif; ?>

        <div class="row">
            <!-- Sidebar Navigation -->
            <div class="col-md-3 mb-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-0">
                        <div class="p-4 border-bottom">
                            <div class="d-flex align-items-center gap-3">
                                <div class="bg-light rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                    <i class="bi bi-person fs-3 text-muted"></i>
                                </div>
                                <div>
                                    <h6 class="mb-0 fw-medium"><?= e($user['name']) ?></h6>
                                    <small class="text-muted"><?= e($user['email']) ?></small>
                                </div>
                            </div>
                        </div>
                        <div class="nav flex-column nav-pills">
                            <a href="#info" class="nav-link active d-flex align-items-center gap-2 py-3 px-4" data-bs-toggle="pill">
                                <i class="bi bi-person"></i> Thông tin cá nhân
                            </a>
                            <a href="#orders" class="nav-link d-flex align-items-center gap-2 py-3 px-4" data-bs-toggle="pill">
                                <i class="bi bi-receipt"></i> Đơn hàng của tôi
                            </a>
                            <a href="#password" class="nav-link d-flex align-items-center gap-2 py-3 px-4" data-bs-toggle="pill">
                                <i class="bi bi-key"></i> Đổi mật khẩu
                            </a>
                        </div>
                        <div class="p-3 border-top">
                            <form method="POST" action="<?= e(url('/logout')) ?>">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                <button type="submit" class="btn btn-outline-secondary w-100 d-flex align-items-center justify-content-center gap-2">
                                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="col-md-9">
                <div class="tab-content">
                    <!-- Thông tin cá nhân -->
                    <div class="tab-pane fade show active" id="info">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h5 class="mb-4 pb-3 border-bottom">Thông tin cá nhân</h5>
                                <form method="POST" action="<?= e(url('/profile/update')) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Họ tên</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="bi bi-person text-muted"></i>
                                                </span>
                                                <input type="text" class="form-control border-start-0" name="name" value="<?= e($user['name']) ?>" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Email</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="bi bi-envelope text-muted"></i>
                                                </span>
                                                <input type="email" class="form-control border-start-0 bg-light" value="<?= e($user['email']) ?>" disabled>
                                            </div>
                                            <small class="text-muted">Email không thể thay đổi</small>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Vai trò</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="bi bi-shield text-muted"></i>
                                                </span>
                                                <input type="text" class="form-control border-start-0 bg-light" value="<?= $user['role'] === 'admin' ? 'Quản trị viên' : 'Người dùng' ?>" disabled>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Ngày đăng ký</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="bi bi-calendar text-muted"></i>
                                                </span>
                                                <input type="text" class="form-control border-start-0 bg-light" value="<?= date('d/m/Y', strtotime($user['created_at'])) ?>" disabled>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 pt-3 border-top">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-save me-2"></i>Cập nhật thông tin
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                    <!-- Đơn hàng -->
                    <div class="tab-pane fade" id="orders">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h5 class="mb-4 pb-3 border-bottom">Đơn hàng của tôi</h5>
                                
                                <?php if (empty($orders)): ?>
                                    <div class="empty-state py-5">
                                        <i class="bi bi-receipt fs-1 text-muted mb-3"></i>
                                        <h6 class="mt-4 mb-2 fw-light">Chưa có đơn hàng nào</h6>
                                        <p class="text-muted mb-4">Bạn chưa đặt đơn hàng nào trong cửa hàng</p>
                                        <a href="<?= e(url('/books')) ?>" class="btn btn-primary">
                                            <i class="bi bi-shop me-2"></i>Mua sắm ngay
                                        </a>
                                    </div>
                                <?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table align-middle">
                                            <thead>
                                                <tr>
                                                    <th class="fw-medium text-muted small">Mã đơn</th>
                                                    <th class="fw-medium text-muted small">Ngày đặt</th>
                                                    <th class="fw-medium text-muted small">Tổng tiền</th>
                                                    <th class="fw-medium text-muted small">Trạng thái</th>
                                                    <th class="fw-medium text-muted small text-end">Thao tác</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach ($orders as $order): ?>
                                                    <tr>
                                                        <td class="fw-semibold">#<?= $order['id'] ?></td>
                                                        <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                                                        <td class="fw-semibold"><?= number_format($order['total_price'], 0, ',', '.') ?> đ</td>
                                                        <td>
                                                            <?php
                                                            $statusConfig = [
                                                                'pending' => ['text' => 'Chờ xác nhận', 'class' => 'bg-light text-dark'],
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
                                                                <i class="bi bi-eye me-1"></i>Chi tiết
                                                            </a>
                                                        </td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>

                    <!-- Đổi mật khẩu -->
                    <div class="tab-pane fade" id="password">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <h5 class="mb-4 pb-3 border-bottom">Đổi mật khẩu</h5>
                                <form method="POST" action="<?= e(url('/profile/change-password')) ?>">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Mật khẩu hiện tại</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="bi bi-lock text-muted"></i>
                                                </span>
                                                <input type="password" class="form-control border-start-0" name="current_password" required>
                                            </div>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Mật khẩu mới</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="bi bi-key text-muted"></i>
                                                </span>
                                                <input type="password" class="form-control border-start-0" name="new_password" required minlength="8">
                                            </div>
                                            <small class="text-muted">Ít nhất 8 ký tự</small>
                                        </div>
                                        
                                        <div class="col-md-6 mb-3">
                                            <label class="form-label text-muted small">Xác nhận mật khẩu mới</label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-white border-end-0">
                                                    <i class="bi bi-key-fill text-muted"></i>
                                                </span>
                                                <input type="password" class="form-control border-start-0" name="confirm_password" required>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <div class="mt-4 pt-3 border-top">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="bi bi-check-circle me-2"></i>Xác nhận đổi mật khẩu
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
