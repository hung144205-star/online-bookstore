<?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

<div class="container mt-5 mb-5">
    <div class="row">
        <!-- Sidebar filter -->
        <div class="col-lg-3">
            <div class="filter-section mb-4">
                <h5 class="section-title" style="font-size: 1.1rem; margin-bottom: 1rem;">Danh mục</h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <a href="<?= e(url('/books')) ?>" class="text-decoration-none <?= empty($currentCategory) ? 'fw-medium text-dark' : 'text-muted' ?>">
                            Tất cả sách
                        </a>
                    </li>
                    <?php foreach ($categories as $category): ?>
                        <li class="mb-2">
                            <a href="<?= e(url('/books?category=' . $category['id'])) ?>" class="text-decoration-none <?= ($currentCategory == $category['id']) ? 'fw-medium text-dark' : 'text-muted' ?>">
                                <?= e($category['name']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>

            <!-- Sort options -->
            <div class="filter-section mb-4">
                <h5 class="section-title" style="font-size: 1.1rem; margin-bottom: 1rem;">Sắp xếp</h5>
                <form method="GET">
                    <?php if (!empty($currentCategory)): ?>
                        <input type="hidden" name="category" value="<?= $currentCategory ?>">
                    <?php endif; ?>
                    <div class="mb-3">
                        <label for="sort" class="form-label small text-muted">Sắp xếp theo</label>
                        <select class="form-select" id="sort" name="sort" onchange="this.form.submit()">
                            <option value="created_at" <?= ($currentSort == 'created_at') ? 'selected' : '' ?>>Mới nhất</option>
                            <option value="title" <?= ($currentSort == 'title') ? 'selected' : '' ?>>Tên sách</option>
                            <option value="price" <?= ($currentSort == 'price') ? 'selected' : '' ?>>Giá</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label for="order" class="form-label small text-muted">Thứ tự</label>
                        <select class="form-select" id="order" name="order" onchange="this.form.submit()">
                            <option value="desc" <?= ($currentOrder == 'desc') ? 'selected' : '' ?>>Giảm dần</option>
                            <option value="asc" <?= ($currentOrder == 'asc') ? 'selected' : '' ?>>Tăng dần</option>
                        </select>
                    </div>
                </form>
            </div>
        </div>

        <!-- Books list -->
        <div class="col-lg-9">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="section-title mb-0">Sách</h2>
                <span class="text-muted small"><?= count($books) ?> kết quả</span>
            </div>

            <?php if (!empty($books)): ?>
                <div class="row">
                    <?php foreach ($books as $book): ?>
                        <div class="col-md-4 mb-4">
                            <div class="card h-100">
                                <?php if ($book['cover']): ?>
                                    <img src="<?= e(cover_url($book['cover'])) ?>" class="card-img-top" alt="<?= e($book['title']) ?>" onerror="this.onerror=null;this.src='<?= e(placeholder_cover_url()) ?>';">
                                <?php else: ?>
                                    <div class="card-img-top bg-light d-flex align-items-center justify-content-center">
                                        <i class="bi bi-book text-muted" style="font-size: 4rem;"></i>
                                    </div>
                                <?php endif; ?>
                                <div class="card-body d-flex flex-column">
                                    <h5 class="card-title"><?= e($book['title']) ?></h5>
                                    <p class="card-text"><?= e($book['author']) ?></p>
                                    <div class="mt-auto">
                                        <p class="card-price"><?= number_format($book['price'], 0, ',', '.') ?>đ</p>
                                        <a href="<?= e(url('/books/' . $book['id'])) ?>" class="btn btn-outline-primary w-100">Xem chi tiết</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <!-- Pagination -->
                <?php if ($totalPages > 1): ?>
                    <nav aria-label="Phân trang" class="mt-5">
                        <ul class="pagination justify-content-center">
                            <?php if ($currentPage > 1): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage - 1])) ?>">
                                        <i class="bi bi-chevron-left"></i>
                                    </a>
                                </li>
                            <?php endif; ?>

                            <?php for ($i = max(1, $currentPage - 2); $i <= min($totalPages, $currentPage + 2); $i++): ?>
                                <li class="page-item <?= ($i == $currentPage) ? 'active' : '' ?>">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"><?= $i ?></a>
                                </li>
                            <?php endfor; ?>

                            <?php if ($currentPage < $totalPages): ?>
                                <li class="page-item">
                                    <a class="page-link" href="?<?= http_build_query(array_merge($_GET, ['page' => $currentPage + 1])) ?>">
                                        <i class="bi bi-chevron-right"></i>
                                    </a>
                                </li>
                            <?php endif; ?>
                        </ul>
                    </nav>
                <?php endif; ?>
            <?php else: ?>
                <div class="empty-state">
                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                    <p>Không tìm thấy sách nào.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>
