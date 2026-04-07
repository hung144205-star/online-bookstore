<?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

<!-- Hero Section -->
<section class="hero">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8 text-center">
                <h1>Tìm kiếm sách</h1>
                <p>Khám phá kho sách đa dạng của chúng tôi</p>
            </div>
        </div>
    </div>
</section>

<div class="container">
    <!-- Search Form -->
    <div class="row justify-content-center mb-5">
        <div class="col-lg-8">
            <form method="GET" action="<?= e(url('/search')) ?>">
                <div class="search-box">
                    <input
                        type="text"
                        name="q"
                        class="search-input"
                        placeholder="Nhập tên sách hoặc tác giả..."
                        value="<?= e($keyword ?? '') ?>">
                    <button type="submit" class="search-btn">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="11" cy="11" r="8"></circle>
                            <path d="m21 21-4.35-4.35"></path>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Search Results -->
    <?php if (!empty($keyword)): ?>
        <div class="row mb-4">
            <div class="col-12">
                <p class="text-muted">Kết quả tìm kiếm cho "<strong class="text-dark"><?= e($keyword) ?></strong>"</p>
            </div>
        </div>
    <?php endif; ?>

    <?php if (!empty($books)): ?>
        <div class="row">
            <?php foreach ($books as $book): ?>
                <div class="col-md-4 mb-4">
                    <div class="card h-100">
                        <?php if ($book['cover']): ?>
                            <img src="<?= e(cover_url($book['cover'])) ?>" class="card-img-top" alt="<?= e($book['title']) ?>" onerror="this.onerror=null;this.src='<?= e(placeholder_cover_url()) ?>';">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 220px;">
                                <span class="text-muted">Không có ảnh</span>
                            </div>
                        <?php endif; ?>
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title"><?= e($book['title']) ?></h5>
                            <p class="card-text"><?= e($book['author']) ?></p>
                            <div class="mt-auto">
                                <p class="card-price"><?= number_format($book['price'], 0, ',', '.') ?>đ</p>
                                <a href="<?= e(url('/books/' . $book['id'])) ?>" class="btn btn-primary w-100">Xem chi tiết</a>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php elseif (!empty($keyword)): ?>
        <div class="empty-state">
            <p>Không tìm thấy sách nào phù hợp với từ khóa "<?= e($keyword) ?>".</p>
            <a href="<?= e(url('/books')) ?>" class="btn btn-outline-secondary mt-3">Xem tất cả sách</a>
        </div>
    <?php else: ?>
        <div class="empty-state">
            <svg width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="mb-3" style="color: var(--color-border);">
                <circle cx="11" cy="11" r="8"></circle>
                <path d="m21 21-4.35-4.35"></path>
            </svg>
            <p>Nhập từ khóa để bắt đầu tìm kiếm sách.</p>
        </div>
    <?php endif; ?>
</div>

<?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>