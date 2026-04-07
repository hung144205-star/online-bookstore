<?php include BASE_PATH . '/app/views/layouts/admin_layout.php'; ?>

<!-- Page Header -->
<div class="admin-header">
    <h1 class="admin-title">Tìm sách từ Google Books</h1>
    <p class="admin-subtitle">Nhập thông tin sách để tìm kiếm và thêm vào hệ thống</p>
</div>

<!-- Search Section -->
<div class="admin-section mb-4">
    <form method="GET" action="<?= e(url('/admin/books/search')) ?>">
        <div class="search-box">
            <input type="text" name="q" class="search-input" placeholder="Nhập tên sách, tác giả..." value="<?= e($keyword ?? '') ?>" required>
            <button type="submit" class="search-btn">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <path d="m21 21-4.35-4.35"></path>
                </svg>
            </button>
        </div>
    </form>
</div>

<!-- Search Results -->
<?php if (!empty($results)): ?>
    <div class="row">
        <?php foreach ($results as $item): ?>
            <?php
            $volumeInfo = $item['volumeInfo'] ?? [];
            $title = $volumeInfo['title'] ?? 'Không có tiêu đề';
            $authors = isset($volumeInfo['authors']) ? implode(', ', $volumeInfo['authors']) : 'Không có tác giả';
            $thumbnail = $volumeInfo['imageLinks']['thumbnail'] ?? '';
            $googleId = $item['id'] ?? '';
            ?>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <?php if ($thumbnail): ?>
                        <img src="<?= e(cover_url($thumbnail)) ?>" class="card-img-top" alt="<?= e($title) ?>" onerror="this.onerror=null;this.src='<?= e(placeholder_cover_url()) ?>';">
                    <?php else: ?>
                        <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                            <span class="text-muted">Không có ảnh</span>
                        </div>
                    <?php endif; ?>
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?= e($title) ?></h5>
                        <p class="card-text"><?= e($authors) ?></p>
                        <div class="mt-auto">
                            <a href="<?= e(url('/admin/books/import?google_id=' . $googleId)) ?>" class="btn btn-primary w-100">Chọn sách này</a>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
<?php elseif (!empty($keyword)): ?>
    <div class="empty-state py-5">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color: var(--color-border); margin-bottom: 1rem;">
            <circle cx="11" cy="11" r="8"></circle>
            <path d="m21 21-4.35-4.35"></path>
        </svg>
        <p>Không tìm thấy sách nào phù hợp với từ khóa "<?= e($keyword) ?>".</p>
    </div>
<?php else: ?>
    <div class="empty-state py-5">
        <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" style="color: var(--color-border); margin-bottom: 1rem;">
            <path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path>
            <path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path>
        </svg>
        <p>Nhập từ khóa để tìm kiếm sách từ Google Books.</p>
    </div>
<?php endif; ?>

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
