<?php include BASE_PATH . '/app/views/layouts/admin_layout.php'; ?>

<!-- Page Header -->
<div class="admin-header">
    <h1 class="admin-title">Quản lý danh mục</h1>
    <p class="admin-subtitle">Thêm, sửa và xóa danh mục sách</p>
</div>

<!-- Add Category Form -->
<div class="admin-section mb-4">
    <h5 class="section-title mb-3" style="border-bottom: 1px solid var(--color-border); padding-bottom: 0.75rem;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
            <line x1="12" y1="5" x2="12" y2="19"></line>
            <line x1="5" y1="12" x2="19" y2="12"></line>
        </svg>
        Thêm danh mục mới
    </h5>
    <form method="POST" action="<?= e(url('/admin/categories/create')) ?>">
        <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
        <div class="row align-items-end">
            <div class="col-md-6">
                <div class="mb-3 mb-md-0">
                    <label for="name" class="form-label text-muted">Tên danh mục *</label>
                    <input type="text" class="form-control" id="name" name="name" placeholder="Nhập tên danh mục..." required>
                </div>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary w-100">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Thêm danh mục
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Categories List -->
<div class="admin-section">
    <h5 class="section-title mb-3" style="border-bottom: 1px solid var(--color-border); padding-bottom: 0.75rem;">
        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.5rem;">
            <rect x="3" y="3" width="7" height="7"></rect>
            <rect x="14" y="3" width="7" height="7"></rect>
            <rect x="14" y="14" width="7" height="7"></rect>
            <rect x="3" y="14" width="7" height="7"></rect>
        </svg>
        Danh sách danh mục
        <?php if (!empty($categories)): ?>
            <span class="text-muted" style="font-size: 0.875rem; font-weight: 400;">(<?= count($categories) ?> danh mục)</span>
        <?php endif; ?>
    </h5>
    
    <?php if (!empty($categories)): ?>
        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th style="width: 80px;">ID</th>
                        <th>Tên danh mục</th>
                        <th style="width: 200px;">Hành động</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($categories as $category): ?>
                        <tr>
                            <td><span class="order-id">#<?= $category['id'] ?></span></td>
                            <td>
                                <form method="POST" action="<?= e(url('/admin/categories/edit/' . $category['id'])) ?>" class="d-flex gap-2 align-items-center">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <input type="text" class="form-control" name="name" value="<?= e($category['name']) ?>" style="max-width: 300px;" required>
                                    <button type="submit" class="btn btn-sm btn-outline-secondary">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle;">
                                            <path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path>
                                            <polyline points="17 21 17 13 7 13 7 21"></polyline>
                                            <polyline points="7 3 7 8 15 8"></polyline>
                                        </svg>
                                        Lưu
                                    </button>
                                </form>
                            </td>
                            <td>
                                <form method="POST" action="<?= e(url('/admin/categories/delete/' . $category['id'])) ?>" style="display: inline;" onsubmit="return confirm('Xác nhận xóa danh mục này?')">
                                    <input type="hidden" name="csrf_token" value="<?= $_SESSION['csrf_token'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="vertical-align: middle; margin-right: 0.25rem;">
                                            <polyline points="3 6 5 6 21 6"></polyline>
                                            <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
                                        </svg>
                                        Xóa
                                    </button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="empty-state py-5">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color: var(--color-border); margin-bottom: 1rem;">
                <rect x="3" y="3" width="7" height="7"></rect>
                <rect x="14" y="3" width="7" height="7"></rect>
                <rect x="14" y="14" width="7" height="7"></rect>
                <rect x="3" y="14" width="7" height="7"></rect>
            </svg>
            <p>Chưa có danh mục nào.</p>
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
