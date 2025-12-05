document.addEventListener('DOMContentLoaded', function() {
    const monthlyBtn = document.getElementById('exportMonthlyPDF');
    const bestsellersBtn = document.getElementById('exportBestsellersPDF');

    if (monthlyBtn) {
        monthlyBtn.addEventListener('click', function() {
            window.location.href = 'export-pdf.php?type=monthly';
        });
    }

    if (bestsellersBtn) {
        bestsellersBtn.addEventListener('click', function() {
            window.location.href = 'export-pdf.php?type=bestsellers';
        });
    }
});
