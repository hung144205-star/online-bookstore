<?php include BASE_PATH . '/app/views/layouts/admin_layout.php'; ?>

<!-- Page Header -->
<div class="admin-header">
    <h1 class="admin-title">Quản lý sách</h1>
    <p class="admin-subtitle">Danh sách tất cả sách trong hệ thống</p>
</div>

<!-- Action Bar -->
<div class="admin-section mb-4">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="text-muted">Tổng: <strong><?= count($books) ?> sách</strong></span>
        </div>
        <a href="<?= e(url('/admin/books/search')) ?>" class="btn btn-primary">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                <line x1="12" y1="5" x2="12" y2="19"></line>
                <line x1="5" y1="12" x2="19" y2="12"></line>
            </svg>
            Thêm sách mới
        </a>
    </div>
</div>

<!-- Books Table -->
<div class="admin-section">
    <?php if (!empty($books)): ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 60px;">ID</th>
                        <th>Tên sách</th>
                        <th>Tác giả</th>
                        <th>Danh mục</th>
                        <th style="width: 120px;">Giá</th>
                        <th style="width: 100px;">Tồn kho</th>
                        <th style="width: 140px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($books as $book): ?>
                        <tr>
                            <td><span class="order-id">#<?= $book['id'] ?></span></td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    <?php if ($book['cover']): ?>
                                        <img src="<?= e(cover_url($book['cover'])) ?>" alt="" style="width: 40px; height: 56px; object-fit: cover; border-radius: 4px;" onerror="this.style.display='none'">
                                    <?php endif; ?>
                                    <span><?= e($book['title']) ?></span>
                                </div>
                            </td>
                            <td><?= e($book['author']) ?></td>
                            <td>
                                <?php
                                $categoryName = 'Không có';
                                foreach ($categories as $category) {
                                    if ($category['id'] == $book['category_id']) {
                                        $categoryName = $category['name'];
                                        break;
                                    }
                                }
                                ?>
                                <span class="category-badge"><?= $categoryName ?></span>
                            </td>
                            <td><span class="order-total"><?= number_format($book['price'], 0, ',', '.') ?>đ</span></td>
                            <td><?= $book['stock'] ?></td>
                            <td>
                                <div class="d-flex gap-2">
                                    <a href="<?= e(url('/admin/books/edit/' . $book['id'])) ?>" class="btn btn-sm btn-outline-secondary">Sửa</a>
                                    <form method="POST" action="<?= e(url('/admin/books/delete/' . $book['id'])) ?>" style="display: inline;" onsubmit="return confirm('Xác nhận xóa sách này?')">
                                        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Xóa</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state py-5">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color: var(--color-border); margin-bottom: 1rem;">
                <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
                <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
            </svg>
            <p>Chưa có sách nào trong hệ thống.</p>
            <a href="<?= e(url('/admin/books/search')) ?>" class="btn btn-primary mt-3">Thêm sách mới</a>
        </div>
    <?php endif; ?>
</div>

</main>
</div>

<!-- Admin Footer -->
<footer class="admin-footer">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 text-center">
                <p class="mb-0 text-muted">&copy; 2026 BookStore Admin. All rights reserved.</p>
            </div>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
