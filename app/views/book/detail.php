<?php $this->generateCsrfToken(); ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($book['title'] ?? 'Chi tiết sách') ?> - BookStore</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="<?= e(url('/public/css/style.css')) ?>" rel="stylesheet">
</head>

<body>
    <?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

    <div class="container mt-5 mb-5">
        <?php if ($book): ?>
            <!-- Breadcrumb -->
            <nav aria-label="breadcrumb" class="mb-4">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="<?= e(url('/')) ?>" class="text-muted text-decoration-none">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="<?= e(url('/books')) ?>" class="text-muted text-decoration-none">Sách</a></li>
                    <li class="breadcrumb-item active" aria-current="page"><?= e($book['title']) ?></li>
                </ol>
            </nav>

            <div class="row">
                <div class="col-md-5">
                    <div class="card border-0 shadow-sm">
                        <?php if ($book['cover']): ?>
                            <img src="<?= e(cover_url($book['cover'])) ?>" class="img-fluid" alt="<?= e($book['title']) ?>" onerror="this.onerror=null;this.src='<?= e(placeholder_cover_url()) ?>';">
                        <?php else: ?>
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 450px;">
                                <i class="bi bi-book text-muted" style="font-size: 6rem;"></i>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="col-md-7">
                    <h1 class="fw-light mb-3"><?= e($book['title']) ?></h1>
                    
                    <div class="mb-4">
                        <p class="mb-2"><span class="text-muted">Tác giả:</span> <span class="fw-medium"><?= e($book['author']) ?></span></p>
                        <p class="mb-2">
                            <span class="text-muted">Danh mục:</span> 
                            <span class="fw-medium">
                                <?php
                                $categoryName = 'Không có';
                                if ($book['category_id']) {
                                    $categoryName = 'Danh mục ' . $book['category_id'];
                                }
                                echo $categoryName;
                                ?>
                            </span>
                        </p>
                        <p class="mb-2"><span class="text-muted">Nhà xuất bản:</span> <span class="fw-medium"><?= e($book['publisher']) ?></span></p>
                        <p class="mb-2"><span class="text-muted">Năm xuất bản:</span> <span class="fw-medium"><?= e($book['published_year']) ?></span></p>
                        <p class="mb-0"><span class="text-muted">ISBN:</span> <span class="fw-medium"><?= e($book['isbn']) ?></span></p>
                    </div>

                    <div class="mb-4">
                        <p class="fs-2 fw-light mb-2"><?= number_format($book['price'], 0, ',', '.') ?>đ</p>
                        <p class="text-muted mb-0">
                            <?php if ($book['stock'] > 0): ?>
                                <i class="bi bi-check-circle-fill text-success me-1"></i>Còn hàng (<?= $book['stock'] ?>)
                            <?php else: ?>
                                <i class="bi bi-x-circle-fill text-danger me-1"></i>Hết hàng
                            <?php endif; ?>
                        </p>
                    </div>

                    <?php if ($book['stock'] > 0): ?>
                        <form method="POST" action="<?= e(url('/cart/add')) ?>" class="mb-4">
                            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                            <input type="hidden" name="book_id" value="<?= $book['id'] ?>">
                            <div class="row g-3 align-items-center">
                                <div class="col-auto">
                                    <label for="quantity" class="form-label text-muted mb-0">Số lượng</label>
                                </div>
                                <div class="col-auto">
                                    <input type="number" class="form-control" id="quantity" name="quantity" min="1" max="<?= $book['stock'] ?>" value="1" style="width: 80px;">
                                </div>
                                <div class="col">
                                    <button type="submit" class="btn btn-primary">
                                        <i class="bi bi-bag-plus me-2"></i>Thêm vào giỏ hàng
                                    </button>
                                </div>
                            </div>
                        </form>
                    <?php endif; ?>

                    <div class="mt-5">
                        <h5 class="section-title" style="font-size: 1.1rem;">Mô tả</h5>
                        <div class="text-secondary">
                            <?php
                            if (!empty($book['description'])) {
                                $descriptionText = html_entity_decode((string)$book['description'], ENT_QUOTES | ENT_HTML5, 'UTF-8');
                                $descriptionText = trim(strip_tags($descriptionText));
                                echo nl2br(e($descriptionText));
                            } else {
                                echo '<em class="text-muted">Chưa có mô tả</em>';
                            }
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php else: ?>
            <div class="alert alert-danger">Không tìm thấy sách này.</div>
        <?php endif; ?>
    </div>

    <?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>
</body>

</html>
