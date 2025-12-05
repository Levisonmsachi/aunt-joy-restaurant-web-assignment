document.addEventListener('DOMContentLoaded', function() {
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileNav = document.getElementById('mobileNav');
    const mobileLogoutBtn = document.getElementById('mobileLogoutBtn');
    const logoutBtn = document.querySelector('.logout-btn');

    if (mobileMenuBtn) {
        mobileMenuBtn.addEventListener('click', function() {
            mobileNav?.classList.toggle('active');
        });
    }

    document.addEventListener('click', function(e) {
        if (mobileNav && !mobileNav.contains(e.target) && !mobileMenuBtn.contains(e.target)) {
            mobileNav.classList.remove('active');
        }
    });

    if (mobileLogoutBtn) {
        mobileLogoutBtn.addEventListener('click', handleLogout);
    }

    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            if (logoutBtn.tagName === 'BUTTON') {
                e.preventDefault();
                handleLogout();
            }
        });
    }

    function handleLogout() {
        showLogoutConfirmation();
    }
    
    function showLogoutConfirmation() {
        const overlay = document.createElement('div');
        overlay.style.cssText = `
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
            animation: fadeIn 0.2s ease-out;
        `;
        
        const popup = document.createElement('div');
        popup.style.cssText = `
            background: white;
            border-radius: 12px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            padding: 32px;
            max-width: 400px;
            width: 90%;
            text-align: center;
            animation: slideUp 0.3s ease-out;
        `;
        
        popup.innerHTML = `
            <div style="margin-bottom: 16px;">
                <i class="fas fa-sign-out-alt" style="font-size: 48px; color: #ef4444; margin-bottom: 16px;"></i>
            </div>
            <h2 style="margin: 0 0 12px 0; font-size: 22px; color: #1f2937; font-weight: 600;">Logout Confirmation</h2>
            <p style="margin: 0 0 24px 0; color: #6b7280; font-size: 14px;">Are you sure you want to logout from your account?</p>
            <div style="display: flex; gap: 12px; justify-content: center;">
                <button id="logoutYes" style="
                    padding: 10px 24px;
                    background: #ef4444;
                    color: white;
                    border: none;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: 500;
                    font-size: 14px;
                    transition: all 0.2s;
                ">Yes, Logout</button>
                <button id="logoutNo" style="
                    padding: 10px 24px;
                    background: #e5e7eb;
                    color: #1f2937;
                    border: none;
                    border-radius: 6px;
                    cursor: pointer;
                    font-weight: 500;
                    font-size: 14px;
                    transition: all 0.2s;
                ">Cancel</button>
            </div>
        `;
        
        overlay.appendChild(popup);
        document.body.appendChild(overlay);
        document.body.style.overflow = 'hidden';
        
        const yesBtn = document.getElementById('logoutYes');
        const noBtn = document.getElementById('logoutNo');
        
        const closePopup = () => {
            overlay.style.animation = 'fadeOut 0.2s ease-in forwards';
            setTimeout(() => {
                overlay.remove();
                document.body.style.overflow = '';
            }, 200);
        };
        
        yesBtn.addEventListener('click', () => {
            window.location.href = '../../logout.php';
        });
        
        noBtn.addEventListener('click', closePopup);
        
        noBtn.addEventListener('mouseover', function() {
            this.style.background = '#d1d5db';
        });
        noBtn.addEventListener('mouseout', function() {
            this.style.background = '#e5e7eb';
        });
        
        yesBtn.addEventListener('mouseover', function() {
            this.style.background = '#dc2626';
        });
        yesBtn.addEventListener('mouseout', function() {
            this.style.background = '#ef4444';
        });
        
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay) {
                closePopup();
            }
        });
        
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                closePopup();
            }
        });
        
        addAnimationStyles();
    }
    
    function addAnimationStyles() {
        if (!document.querySelector('#logout-popup-animations-customer')) {
            const style = document.createElement('style');
            style.id = 'logout-popup-animations-customer';
            style.textContent = `
                @keyframes fadeIn {
                    from { opacity: 0; }
                    to { opacity: 1; }
                }
                
                @keyframes fadeOut {
                    from { opacity: 1; }
                    to { opacity: 0; }
                }
                
                @keyframes slideUp {
                    from {
                        opacity: 0;
                        transform: translateY(20px);
                    }
                    to {
                        opacity: 1;
                        transform: translateY(0);
                    }
                }
            `;
            document.head.appendChild(style);
        }
    }

    setActiveNavLink();
});

function setActiveNavLink() {
    const currentPage = window.location.pathname.split('/').pop().replace('.php', '');
    const navLinks = document.querySelectorAll('.customer-nav .nav-link, .mobile-nav .mobile-nav-link');
    
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        const linkPage = href.split('/').pop().replace('.php', '');
        
        if (linkPage === currentPage) {
            link.classList.add('active');
        } else {
            link.classList.remove('active');
        }
    });
}
