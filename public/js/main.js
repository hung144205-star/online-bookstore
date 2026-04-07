// Custom JavaScript for BookStore

document.addEventListener('DOMContentLoaded', function() {
    // Confirm delete actions
    const deleteForms = document.querySelectorAll('form[onsubmit^="return confirm"]');
    deleteForms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!confirm('Bạn có chắc chắn muốn xóa không?')) {
                e.preventDefault();
            }
        });
    });

    // Auto-submit filter forms
    const sortSelect = document.getElementById('sort');
    const orderSelect = document.getElementById('order');
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            this.form.submit();
        });
    }
    if (orderSelect) {
        orderSelect.addEventListener('change', function() {
            this.form.submit();
        });
    }

    // Status filter submit
    const statusFilter = document.querySelector('select[name="status"]');
    if (statusFilter) {
        statusFilter.addEventListener('change', function() {
            this.form.submit();
        });
    }
});