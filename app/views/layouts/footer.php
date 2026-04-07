    </main>

    <footer>
        <div class="container">
            <div class="row">
                <div class="col-12 text-center">
                    <p class="mb-1">&copy; 2026 BookStore</p>
                    <p class="text-muted">Đơn giản. Tinh tế. Đọc sách mỗi ngày.</p>
                </div>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="<?= e(url('/public/js/main.js')) ?>"></script>

    <!-- Animated counter for stats section -->
    <script>
        (function() {
            function animateCounters() {
                document.querySelectorAll('.stat-card__number[data-target]').forEach(function(el) {
                    var target = parseInt(el.getAttribute('data-target'), 10);
                    if (isNaN(target) || target === 0) return;
                    var start = 0;
                    var duration = 1400;
                    var startTime = null;

                    function step(timestamp) {
                        if (!startTime) startTime = timestamp;
                        var progress = Math.min((timestamp - startTime) / duration, 1);
                        var eased = 1 - Math.pow(1 - progress, 3);
                        el.textContent = Math.floor(eased * target).toLocaleString('vi-VN');
                        if (progress < 1) requestAnimationFrame(step);
                        else el.textContent = target.toLocaleString('vi-VN');
                    }
                    requestAnimationFrame(step);
                });
            }

            var statsSection = document.querySelector('.stats-section');
            if (statsSection && 'IntersectionObserver' in window) {
                var observer = new IntersectionObserver(function(entries) {
                    if (entries[0].isIntersecting) {
                        animateCounters();
                        observer.disconnect();
                    }
                }, {
                    threshold: 0.3
                });
                observer.observe(statsSection);
            } else if (statsSection) {
                animateCounters();
            }
        })();
    </script>
    </body>

    </html>