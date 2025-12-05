// private-header.js - Fixed mobile toggle
(function() {
    'use strict';
    
    class HeaderManager {
        constructor() {
            this.cartCount = 0;
            this.storageKeys = ['cart', 'cart_items', 'levvie_cart'];
            this.init();
        }
        
        init() {
            console.log('🚀 Customer Header initializing...');
            this.setupMobileMenu();
            this.highlightActivePage();
            this.setupLogout();
            this.updateCartCount();
            this.setupStorageListener();
            console.log('✅ Customer Header initialized successfully');
        }
        
        // MOBILE MENU TOGGLE - FIXED VERSION
        setupMobileMenu() {
            const menuBtn = document.getElementById('mobileMenuBtn');
            const mobileNav = document.getElementById('mobileNav');
            
            if (!menuBtn || !mobileNav) {
                console.error('Mobile menu elements not found!');
                return;
            }
            
            console.log('Mobile menu elements found');
            
            // Click handler for menu button
            menuBtn.addEventListener('click', (e) => {
                e.preventDefault();
                e.stopPropagation();
                
                console.log('Menu button clicked');
                
                // Toggle menu visibility
                const isVisible = mobileNav.classList.contains('show');
                
                if (isVisible) {
                    // Close menu
                    this.closeMobileMenu();
                } else {
                    // Open menu
                    this.openMobileMenu();
                }
            });
            
            // Close menu when clicking on links
            mobileNav.querySelectorAll('a, .mobile-logout-btn').forEach(item => {
                item.addEventListener('click', () => {
                    this.closeMobileMenu();
                });
            });
            
            // Close menu when clicking outside
            document.addEventListener('click', (e) => {
                if (mobileNav.classList.contains('show') && 
                    !mobileNav.contains(e.target) && 
                    !menuBtn.contains(e.target)) {
                    this.closeMobileMenu();
                }
            });
            
            // Close menu on escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && mobileNav.classList.contains('show')) {
                    this.closeMobileMenu();
                }
            });
        }
        
        openMobileMenu() {
            const menuBtn = document.getElementById('mobileMenuBtn');
            const mobileNav = document.getElementById('mobileNav');
            
            if (menuBtn && mobileNav) {
                mobileNav.classList.add('show');
                menuBtn.classList.add('active');
                document.body.style.overflow = 'hidden';
                console.log('Mobile menu opened');
            }
        }
        
        closeMobileMenu() {
            const menuBtn = document.getElementById('mobileMenuBtn');
            const mobileNav = document.getElementById('mobileNav');
            
            if (menuBtn && mobileNav) {
                mobileNav.classList.remove('show');
                menuBtn.classList.remove('active');
                document.body.style.overflow = '';
                console.log('Mobile menu closed');
            }
        }
        
        highlightActivePage() {
            const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');
            
            if (navLinks.length === 0) return;
            
            const currentPath = window.location.pathname.toLowerCase();
            const currentPage = currentPath.split('/').pop() || 'dashboard.php';
            
            let activePageType = '';
            if (currentPage.includes('dashboard')) activePageType = 'dashboard';
            else if (currentPage.includes('menu')) activePageType = 'menu';
            else if (currentPage.includes('cart')) activePageType = 'cart';
            else if (currentPage.includes('order-history')) activePageType = 'orders';
            else if (currentPage.includes('profile')) activePageType = 'profile';
            else if (currentPage.includes('settings')) activePageType = 'settings';
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                const linkPageType = link.getAttribute('data-page');
                if (linkPageType === activePageType) {
                    link.classList.add('active');
                }
            });
        }
        
        setupLogout() {
            const logoutBtn = document.getElementById('logoutBtn');
            const mobileLogoutBtn = document.getElementById('mobileLogoutBtn');
            
            const handleLogout = () => {
                this.showLogoutConfirmation();
            };
            
            if (logoutBtn) logoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                handleLogout();
            });
            if (mobileLogoutBtn) mobileLogoutBtn.addEventListener('click', (e) => {
                e.preventDefault();
                handleLogout();
            });
        }
        
        showLogoutConfirmation() {
            const overlay = document.createElement('div');
            overlay.className = 'logout-confirmation-overlay';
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
            popup.className = 'logout-confirmation-popup';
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
                    <button id="logoutConfirmYes" style="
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
                    <button id="logoutConfirmNo" style="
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
            
            const yesBtn = document.getElementById('logoutConfirmYes');
            const noBtn = document.getElementById('logoutConfirmNo');
            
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
        }
        
        setupStorageListener() {
            window.addEventListener('storage', (e) => {
                if (this.storageKeys.includes(e.key)) {
                    this.updateCartCount();
                }
            });
            
            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) {
                    this.updateCartCount();
                }
            });
        }
        
        getCartFromStorage() {
            for (const key of this.storageKeys) {
                try {
                    const data = localStorage.getItem(key);
                    if (data) {
                        const cart = JSON.parse(data);
                        if (Array.isArray(cart) && cart.length > 0) {
                            return cart;
                        }
                    }
                } catch (error) {
                    console.warn(`Error parsing ${key}:`, error);
                }
            }
            return [];
        }
        
        calculateTotalItems(cart) {
            if (!Array.isArray(cart) || cart.length === 0) return 0;
            
            return cart.reduce((total, item) => {
                return total + (parseInt(item.quantity) || 1);
            }, 0);
        }
        
        updateCartCount() {
            const cart = this.getCartFromStorage();
            const totalItems = this.calculateTotalItems(cart);
            
            if (this.cartCount !== totalItems) {
                this.cartCount = totalItems;
                this.updateCartBadges();
            }
        }
        
        updateCartBadges() {
            const desktopBadge = document.getElementById('cartBadge');
            const mobileBadge = document.getElementById('mobileCartBadge');
            
            if (desktopBadge) {
                desktopBadge.textContent = this.cartCount;
                desktopBadge.style.display = this.cartCount > 0 ? 'flex' : 'none';
            }
            
            if (mobileBadge) {
                mobileBadge.textContent = this.cartCount;
                mobileBadge.style.display = this.cartCount > 0 ? 'flex' : 'none';
            }
        }
        
        refreshCart() {
            this.updateCartCount();
        }
        
        getCartCount() {
            return this.cartCount;
        }
    }
    
    // Add animations CSS
    function addAnimationStyles() {
        if (!document.querySelector('#logout-popup-animations')) {
            const style = document.createElement('style');
            style.id = 'logout-popup-animations';
            style.textContent = `
                @keyframes fadeIn {
                    from {
                        opacity: 0;
                    }
                    to {
                        opacity: 1;
                    }
                }
                
                @keyframes fadeOut {
                    from {
                        opacity: 1;
                    }
                    to {
                        opacity: 0;
                    }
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
    
    // Initialize
    function initHeader() {
        addAnimationStyles();
        window.HeaderManager = new HeaderManager();
        
        // Auto-refresh cart
        setTimeout(() => window.HeaderManager.refreshCart(), 100);
        setInterval(() => window.HeaderManager.refreshCart(), 5000);
    }
    
    // Start when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeader);
    } else {
        initHeader();
    }
    
})();