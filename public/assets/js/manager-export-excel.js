document.addEventListener('DOMContentLoaded', function() {
    const monthlyBtn = document.getElementById('exportMonthly');
    const bestsellersBtn = document.getElementById('exportBestsellers');

    if (monthlyBtn) {
        monthlyBtn.addEventListener('click', function() {
            window.location.href = 'export-excel.php?type=monthly';
        });
    }

    if (bestsellersBtn) {
        bestsellersBtn.addEventListener('click', function() {
            window.location.href = 'export-excel.php?type=bestsellers';
        });
    }
});
