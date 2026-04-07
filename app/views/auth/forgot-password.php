<?php $this->generateCsrfToken(); ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Quên mật khẩu</h3>
                    </div>
                    <div class="card-body">
                        <?php if (isset($_SESSION['new_password'])): ?>
                            <div class="alert alert-success">
                                <strong>Mật khẩu mới đã được tạo!</strong><br>
                                Vui lòng đăng nhập với mật khẩu bên dưới.
                            </div>
                            <div class="alert alert-warning">
                                <strong>Mật khẩu mới của bạn:</strong>
                                <div class="input-group mt-2">
                                    <input type="text" class="form-control" id="newPassword" value="<?= e($_SESSION['new_password']) ?>" readonly>
                                    <button class="btn btn-outline-secondary" type="button" onclick="copyPassword()">Sao chép</button>
                                </div>
                                <small class="text-muted">Vui lòng lưu lại mật khẩu này và đăng nhập ngay.</small>
                                <?php unset($_SESSION['new_password']); ?>
                            </div>
                        <?php else: ?>
                            <?php if (isset($_SESSION['flash']['error'])): ?>
                                <div class="alert alert-danger">
                                    <?= e($_SESSION['flash']['error']) ?>
                                </div>
                                <?php unset($_SESSION['flash']['error']); ?>
                            <?php endif; ?>

                            <form method="POST" action="<?= e(url('/forgot-password')) ?>">
                                <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">

                                <div class="mb-3">
                                    <label for="email" class="form-label">Email</label>
                                    <input type="email" class="form-control" id="email" name="email" required placeholder="Nhập email đã đăng ký">
                                </div>

                                <div class="d-grid">
                                    <button type="submit" class="btn btn-primary">Gửi yêu cầu</button>
                                </div>
                            </form>

                            <div class="text-center mt-3">
                                <p><a href="<?= e(url('/login')) ?>">Quay lại đăng nhập</a></p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>

    <script>
        function copyPassword() {
            const passwordInput = document.getElementById('newPassword');
            passwordInput.select();
            passwordInput.setSelectionRange(0, 99999);
            navigator.clipboard.writeText(passwordInput.value);
            alert('Đã sao chép mật khẩu!');
        }
    </script>
</body>

</html>
