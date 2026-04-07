<?php $this->generateCsrfToken(); ?>
<!DOCTYPE html>
<html lang="vi">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Import sách - BookStore Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <?php include BASE_PATH . '/app/views/layouts/admin_layout.php'; ?>

    <div class="container-fluid">
        <h2>Import sách từ Google Books</h2>

        <form method="POST" action="<?= e(url('/admin/books/import')) ?>">
            <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
            <input type="hidden" name="google_id" value="<?= e($bookInfo['google_id']) ?>">

            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="title" class="form-label">Tiêu đề *</label>
                        <input type="text" class="form-control" id="title" name="title" value="<?= e($bookInfo['title']) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="author" class="form-label">Tác giả</label>
                        <input type="text" class="form-control" id="author" name="author" value="<?= e($bookInfo['author']) ?>">
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Mô tả</label>
                        <textarea class="form-control" id="description" name="description" rows="4"><?= e($bookInfo['description']) ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="cover" class="form-label">Ảnh bìa URL</label>
                        <input type="url" class="form-control" id="cover" name="cover" value="<?= e($bookInfo['cover']) ?>">
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="category_id" class="form-label">Danh mục *</label>
                        <select class="form-select" id="category_id" name="category_id" required>
                            <option value="">Chọn danh mục</option>
                            <?php foreach ($categories as $category): ?>
                                <option value="<?= $category['id'] ?>"><?= e($category['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="price" class="form-label">Giá (VNĐ) *</label>
                        <input type="number" class="form-control" id="price" name="price" min="0" step="1000" value="<?= e($bookInfo['price'] ?? 0) ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="stock" class="form-label">Tồn kho *</label>
                        <input type="number" class="form-control" id="stock" name="stock" min="0" value="<?= e($bookInfo['stock'] ?? 0) ?>" required>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="isbn" class="form-label">ISBN</label>
                                <input type="text" class="form-control" id="isbn" name="isbn" value="<?= e($bookInfo['isbn']) ?>">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="publisher" class="form-label">Nhà xuất bản</label>
                                <input type="text" class="form-control" id="publisher" name="publisher" value="<?= e($bookInfo['publisher']) ?>">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="published_year" class="form-label">Năm xuất bản</label>
                        <input type="number" class="form-control" id="published_year" name="published_year" min="1900" max="2026" value="<?= e($bookInfo['published_year']) ?>">
                    </div>
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">Lưu sách</button>
                <a href="<?= e(url('/admin/books/search')) ?>" class="btn btn-secondary">Hủy</a>
            </div>
        </form>
    </div>

    <?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>
</body>

</html>