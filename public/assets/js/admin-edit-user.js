document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop().replace('.php', '');
    const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        const linkPage = href.split('/').pop().replace('.php', '');
        if (linkPage === 'edit-user') {
            link.classList.add('active');
        }
    });

    const logoutBtn = document.getElementById('adminLogout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault();
            if (confirm('Are you sure you want to logout?')) {
                window.location.href = '../../logout.php';
            }
        });
    }

    const form = document.querySelector('.form');
    if (form) {
        form.addEventListener('submit', validateEditUserForm);
    }
});

function validateEditUserForm(e) {
    const fullName = document.querySelector('input[name="full_name"]');
    const email = document.querySelector('input[name="email"]');
    const phone = document.querySelector('input[name="phone"]');
    
    if (!fullName.value.trim()) {
        alert('Full name is required');
        e.preventDefault();
        return false;
    }
    
    if (!email.value.includes('@')) {
        alert('Valid email is required');
        e.preventDefault();
        return false;
    }
    
    if (!phone.value.trim()) {
        alert('Phone is required');
        e.preventDefault();
        return false;
    }
    
    return true;
}
