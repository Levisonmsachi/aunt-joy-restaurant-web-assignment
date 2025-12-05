// public-header.js 
// Only handles: mobile menu toggle, cart count, active page highlighting

(function() {
    'use strict';
    
    // Wait for DOM to be ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initHeader);
    } else {
        initHeader();
    }
    
    function initHeader() {
        console.log('🚀 Header initializing...');
        
        // Initialize all features
        setupMobileMenu();
        setupCart();
        highlightActivePage();
        setupScrollEffect();
        
        console.log('✅ Header initialized successfully');
    }
    
    // 1. MOBILE MENU TOGGLE
    function setupMobileMenu() {
        const menuBtn = document.getElementById('mobileMenuBtn');
        const mobileNav = document.getElementById('mobileNav');
        
        if (!menuBtn || !mobileNav) {
            console.warn('Mobile menu elements not found');
            return;
        }
        
        // Toggle menu on button click
        menuBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            mobileNav.classList.toggle('show');
            menuBtn.classList.toggle('active');
            
            // Prevent body scroll when menu is open
            if (mobileNav.classList.contains('show')) {
                document.body.style.overflow = 'hidden';
            } else {
                document.body.style.overflow = '';
            }
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(event) {
            if (!menuBtn.contains(event.target) && !mobileNav.contains(event.target)) {
                mobileNav.classList.remove('show');
                menuBtn.classList.remove('active');
                document.body.style.overflow = '';
            }
        });
        
        // Close menu when clicking a mobile link
        mobileNav.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                mobileNav.classList.remove('show');
                menuBtn.classList.remove('active');
                document.body.style.overflow = '';
            });
        });
    }
    
    // 2. CART FUNCTIONALITY
    function setupCart() {
        const cartCount = document.getElementById('cartCount');
        const cartButton = document.getElementById('cartButton');
        
        // Function to update cart count from localStorage
        function updateCartCount() {
            if (!cartCount) return;
            
            let totalItems = 0;
            
            try {
                // Try to get cart from localStorage
                const cartData = localStorage.getItem('cart') || 
                                localStorage.getItem('cartItems') || 
                                '[]';
                
                const cartItems = JSON.parse(cartData);
                
                if (Array.isArray(cartItems)) {
                    // Sum up quantities
                    totalItems = cartItems.reduce((sum, item) => {
                        return sum + (item.quantity || 1);
                    }, 0);
                }
            } catch (error) {
                console.error('Error reading cart:', error);
                totalItems = 0;
            }
            
            // Update display
            cartCount.textContent = totalItems;
            
            // Visual feedback for empty/non-empty cart
            if (totalItems > 0) {
                cartCount.classList.add('has-items');
            } else {
                cartCount.classList.remove('has-items');
            }
        }
        
        // Cart button click handler
        if (cartButton) {
            cartButton.addEventListener('click', function(e) {
                e.preventDefault();
                
                // Add click animation
                this.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 150);
                
                // Navigate to cart page
                window.location.href = '../customer/cart.php';
            });
        }
        
        // Listen for cart updates from other pages
        window.addEventListener('storage', function(e) {
            if (e.key === 'cart' || e.key === 'cartItems') {
                updateCartCount();
            }
        });
        
        // Also listen for custom events from other scripts
        window.addEventListener('cartUpdated', updateCartCount);
        
        // Initial update
        updateCartCount();
        
        // Set interval to check for cart updates (in case other tabs modify it)
        setInterval(updateCartCount, 1000);
    }
    
    // 3. ACTIVE PAGE HIGHLIGHTING
    function highlightActivePage() {
        const navLinks = document.querySelectorAll('.nav-link, .mobile-nav-link');
        
        if (navLinks.length === 0) {
            console.warn('No navigation links found');
            return;
        }
        
        // Get current page path
        const currentPath = window.location.pathname.toLowerCase();
        const currentPage = currentPath.split('/').pop() || 'homepage.php';
        
        console.log('🔍 Current page detected:', currentPage);
        
        // Determine active page type
        let activePageType = '';
        
        if (currentPage.includes('homepage.php') || currentPage.includes('homepage.php') || currentPage === '') {
            activePageType = 'home';
        } else if (currentPage.includes('menu')) {
            activePageType = 'menu';
        } else if (currentPage.includes('about')) {
            activePageType = 'about';
        } else if (currentPage.includes('contact')) {
            activePageType = 'contact';
        } else if (currentPage.includes('login')) {
            activePageType = 'login';
        } else if (currentPage.includes('register')) {
            activePageType = 'register';
        }
        
        console.log('🎯 Active page type:', activePageType);
        
        // Update all navigation links
        navLinks.forEach(link => {
            // Remove existing active class
            link.classList.remove('active');
            
            // Get the page type from data attribute
            const linkPageType = link.getAttribute('data-page');
            
            // If this link matches the current page type, mark it as active
            if (linkPageType === activePageType) {
                link.classList.add('active');
                console.log('✅ Marked as active:', link.href);
            }
        });
        
        // Also highlight login/register buttons if on those pages
        if (activePageType === 'login' || activePageType === 'register') {
            const authButtons = document.querySelectorAll('.login-btn, .register-btn, .mobile-login-btn, .mobile-register-btn');
            authButtons.forEach(btn => {
                if (btn.href.includes(activePageType)) {
                    btn.classList.add('active');
                }
            });
        }
    }
    
    // 4. SCROLL EFFECT FOR HEADER
    function setupScrollEffect() {
        const header = document.querySelector('.main-header');
        
        if (!header) return;
        
        function checkScroll() {
            if (window.scrollY > 20) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        }
        
        // Initial check
        checkScroll();
        
        // Listen for scroll events (with throttling)
        let scrollTimeout;
        window.addEventListener('scroll', function() {
            if (!scrollTimeout) {
                scrollTimeout = setTimeout(function() {
                    checkScroll();
                    scrollTimeout = null;
                }, 50);
            }
        });
    }
    
    // 5. PUBLIC METHODS FOR OTHER SCRIPTS TO USE
    window.headerManager = {
        refreshCart: function() {
            const cartCount = document.getElementById('cartCount');
            if (cartCount) {
                // Force a cart update
                const event = new CustomEvent('cartUpdated');
                window.dispatchEvent(event);
            }
        },
        
        refreshActivePage: function() {
            highlightActivePage();
        },
        
        toggleMobileMenu: function(show) {
            const menuBtn = document.getElementById('mobileMenuBtn');
            const mobileNav = document.getElementById('mobileNav');
            
            if (menuBtn && mobileNav) {
                if (show !== undefined) {
                    if (show) {
                        mobileNav.classList.add('show');
                        menuBtn.classList.add('active');
                        document.body.style.overflow = 'hidden';
                    } else {
                        mobileNav.classList.remove('show');
                        menuBtn.classList.remove('active');
                        document.body.style.overflow = '';
                    }
                } else {
                    // Toggle if no parameter provided
                    mobileNav.classList.toggle('show');
                    menuBtn.classList.toggle('active');
                    document.body.style.overflow = mobileNav.classList.contains('show') ? 'hidden' : '';
                }
            }
        }
    };
    
})();