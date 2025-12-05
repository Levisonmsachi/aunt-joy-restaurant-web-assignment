document.addEventListener('DOMContentLoaded', function() {
    const currentPage = window.location.pathname.split('/').pop().replace('.php', '');
    const navLinks = document.querySelectorAll('.sidebar-nav .nav-link');
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        const linkPage = href.split('/').pop().replace('.php', '');
        if (linkPage === 'edit-meal') {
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
        form.addEventListener('submit', validateEditMealForm);
    }
});

function validateEditMealForm(e) {
    const name = document.querySelector('input[name="name"]');
    const price = document.querySelector('input[name="price"]');
    const categoryId = document.querySelector('select[name="category_id"]');
    
    if (!name.value.trim()) {
        alert('Meal name is required');
        e.preventDefault();
        return false;
    }
    
    if (!price.value || parseFloat(price.value) <= 0) {
        alert('Price must be greater than 0');
        e.preventDefault();
        return false;
    }
    
    if (!categoryId.value) {
        alert('Please select a category');
        e.preventDefault();
        return false;
    }
    
    return true;
}
