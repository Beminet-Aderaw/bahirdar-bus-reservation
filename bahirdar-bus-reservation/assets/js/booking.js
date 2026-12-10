document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.search-panel input[type="date"], .filter-form input[type="date"]').forEach(function (field) {
        field.min = new Date().toISOString().slice(0, 10);
    });
});
