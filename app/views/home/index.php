<?php include BASE_PATH . '/app/views/layouts/header.php'; ?>

<!-- Banner / Hero Slider Section -->
<section class="hero-slider">
    <div id="heroCarousel" class="carousel slide" data-bs-ride="carousel" data-bs-interval="5000">
        <div class="carousel-inner">
            <!-- Slide 1 -->
            <div class="carousel-item active">
                <div class="hero-slide hero-slide--1">
                    <div class="hero-slide__bg-shapes">
                        <span class="shape shape--circle-lg"></span>
                        <span class="shape shape--circle-sm"></span>
                        <span class="shape shape--ring"></span>
                    </div>
                    <div class="container position-relative">
                        <div class="row align-items-center min-vh-55">
                            <div class="col-lg-6 hero-slide__content">
                                <span class="hero-badge">✦ Bộ sưu tập 2026</span>
                                <h1 class="hero-title">Khám phá<br><em>Thế giới sách</em></h1>
                                <p class="hero-subtitle">Hàng ngàn đầu sách đa dạng thể loại đang chờ bạn khám phá mỗi ngày.</p>
                                <div class="hero-actions">
                                    <a href="<?= e(url('/books')) ?>" class="btn btn-hero-primary">Mua sắm ngay</a>
                                    <a href="<?= e(url('/books')) ?>" class="btn btn-hero-ghost">Xem danh mục <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center hero-slide__visual">
                                <div class="hero-visual-stack">
                                    <div class="visual-book visual-book--back"><i class="bi bi-book-half"></i></div>
                                    <div class="visual-book visual-book--mid"><i class="bi bi-book"></i></div>
                                    <div class="visual-book visual-book--front"><i class="bi bi-bookmark-star"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 2 -->
            <div class="carousel-item">
                <div class="hero-slide hero-slide--2">
                    <div class="hero-slide__bg-shapes">
                        <span class="shape shape--circle-lg"></span>
                        <span class="shape shape--dots"></span>
                    </div>
                    <div class="container position-relative">
                        <div class="row align-items-center min-vh-55">
                            <div class="col-lg-6 hero-slide__content">
                                <span class="hero-badge">✦ Cập nhật hàng ngày</span>
                                <h1 class="hero-title">Sách mới<br><em>Mỗi ngày</em></h1>
                                <p class="hero-subtitle">Cập nhật liên tục những tựa sách hot nhất, mới nhất từ trong và ngoài nước.</p>
                                <div class="hero-actions">
                                    <a href="<?= e(url('/books')) ?>" class="btn btn-hero-primary">Xem ngay</a>
                                    <a href="<?= e(url('/books')) ?>" class="btn btn-hero-ghost">Tìm hiểu thêm <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center hero-slide__visual">
                                <div class="hero-visual-stack">
                                    <div class="visual-book visual-book--back"><i class="bi bi-stars"></i></div>
                                    <div class="visual-book visual-book--mid"><i class="bi bi-lightbulb"></i></div>
                                    <div class="visual-book visual-book--front"><i class="bi bi-journal-richtext"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Slide 3 -->
            <div class="carousel-item">
                <div class="hero-slide hero-slide--3">
                    <div class="hero-slide__bg-shapes">
                        <span class="shape shape--circle-lg"></span>
                        <span class="shape shape--wave"></span>
                    </div>
                    <div class="container position-relative">
                        <div class="row align-items-center min-vh-55">
                            <div class="col-lg-6 hero-slide__content">
                                <span class="hero-badge">✦ Ưu đãi hấp dẫn</span>
                                <h1 class="hero-title">Giao hàng<br><em>Miễn phí</em></h1>
                                <p class="hero-subtitle">Đơn hàng từ 200.000đ — Giao hàng nhanh toàn quốc, đảm bảo uy tín.</p>
                                <div class="hero-actions">
                                    <a href="<?= e(url('/books')) ?>" class="btn btn-hero-primary">Khám phá</a>
                                    <a href="<?= e(url('/books')) ?>" class="btn btn-hero-ghost">Xem ưu đãi <i class="bi bi-arrow-right"></i></a>
                                </div>
                            </div>
                            <div class="col-lg-6 text-center hero-slide__visual">
                                <div class="hero-visual-stack">
                                    <div class="visual-book visual-book--back"><i class="bi bi-box-seam"></i></div>
                                    <div class="visual-book visual-book--mid"><i class="bi bi-truck"></i></div>
                                    <div class="visual-book visual-book--front"><i class="bi bi-shield-check"></i></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom Navigation -->
        <div class="hero-nav">
            <button class="hero-nav__btn hero-nav__btn--prev" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev" aria-label="Trước">
                <i class="bi bi-chevron-left"></i>
            </button>
            <div class="hero-nav__indicators">
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="0" class="active" aria-label="Slide 1"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="1" aria-label="Slide 2"></button>
                <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="2" aria-label="Slide 3"></button>
            </div>
            <button class="hero-nav__btn hero-nav__btn--next" type="button" data-bs-target="#heroCarousel" data-bs-slide="next" aria-label="Tiếp">
                <i class="bi bi-chevron-right"></i>
            </button>
        </div>
    </div>
</section>

<div class="container mt-5">
    <!-- Danh mục -->
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="section-title">Danh mục sách</h3>
            <div class="d-flex flex-wrap">
                <?php foreach ($categories as $category): ?>
                    <a href="<?= e(url('/books?category=' . $category['id'])) ?>" class="category-tag"><?= e($category['name']) ?></a>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Sách bán chạy -->
    <div class="row mb-5">
        <div class="col-12">
            <h3 class="section-title">Sách bán chạy</h3>
        </div>
        <?php if (!empty($bestsellerBooks)): ?>
            <?php foreach ($bestsellerBooks as $book): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <?php if ($book['cover']): ?>
                            <img src="<?= e(cover_url($book['cover'])) ?>" class="card-img-top" alt="<?= e($book['title']) ?>" onerror="this.onerror=null;this.src='<?= e(placeholder_cover_url()) ?>';">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 280px;">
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
        <?php else: ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                    <p>Hiện chưa có sách bán chạy nào.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Sách nổi bật -->
    <div class="row">
        <div class="col-12">
            <h3 class="section-title">Sách nổi bật</h3>
        </div>
        <?php if (!empty($featuredBooks)): ?>
            <?php foreach ($featuredBooks as $book): ?>
                <div class="col-md-3 mb-4">
                    <div class="card h-100">
                        <?php if ($book['cover']): ?>
                            <img src="<?= e(cover_url($book['cover'])) ?>" class="card-img-top" alt="<?= e($book['title']) ?>" onerror="this.onerror=null;this.src='<?= e(placeholder_cover_url()) ?>';">
                        <?php else: ?>
                            <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 280px;">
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
        <?php else: ?>
            <div class="col-12">
                <div class="empty-state">
                    <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                    <p>Hiện chưa có sách nào trong cửa hàng.</p>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<!-- Stats Section - Ở cuối trang -->
<section class="stats-section">
    <div class="stats-section__inner">
        <div class="container">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-card__icon-wrap">
                        <i class="bi bi-book-half"></i>
                    </div>
                    <div class="stat-card__body">
                        <div class="stat-card__number" data-target="<?= $stats['books'] ?: 6 ?>"><?= number_format($stats['books'] ?: 6) ?></div>
                        <div class="stat-card__suffix">+</div>
                        <div class="stat-card__label">Đầu sách</div>
                    </div>
                    <div class="stat-card__bar"></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card__icon-wrap">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div class="stat-card__body">
                        <div class="stat-card__number" data-target="<?= $stats['users'] ?: 2 ?>"><?= number_format($stats['users'] ?: 2) ?></div>
                        <div class="stat-card__suffix">+</div>
                        <div class="stat-card__label">Người dùng</div>
                    </div>
                    <div class="stat-card__bar"></div>
                </div>
                <div class="stat-card">
                    <div class="stat-card__icon-wrap">
                        <i class="bi bi-star-fill"></i>
                    </div>
                    <div class="stat-card__body">
                        <div class="stat-card__number" data-target="<?= $stats['reviews'] ?: 1 ?>"><?= number_format($stats['reviews'] ?: 1) ?></div>
                        <div class="stat-card__suffix">+</div>
                        <div class="stat-card__label">Đánh giá</div>
                    </div>
                    <div class="stat-card__bar"></div>
                </div>
                <div class="stat-card stat-card--highlight">
                    <div class="stat-card__icon-wrap">
                        <i class="bi bi-truck"></i>
                    </div>
                    <div class="stat-card__body">
                        <div class="stat-card__text">Toàn quốc</div>
                        <div class="stat-card__label">Giao hàng miễn phí</div>
                    </div>
                    <div class="stat-card__bar"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php include BASE_PATH . '/app/views/layouts/footer.php'; ?>