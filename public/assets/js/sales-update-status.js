document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop().replace('.php', '');
    const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        const linkPage = href.split('/').pop().replace('.php', '');
        if (linkPage === 'update-status' || linkPage === 'status') {
            link.classList.add('active');
        }
    });

    const logoutBtn = document.getElementById('salesLogout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '../../logout.php';
            }
        });
    }

    const form = document.querySelector('.status-form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const orderId = document.querySelector('select[name="order_id"]').value;
            const status = document.querySelector('select[name="status"]').value;
            
            if (!orderId || !status) {
                e.preventDefault();
                alert('Please select both an order and a status');
            }
        });
    }
});
