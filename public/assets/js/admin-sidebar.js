// Admin Sidebar functionality
class AdminSidebar {
    constructor() {
        this.sidebar = document.querySelector('.adm-sidebar');
        this.toggleBtn = document.querySelector('.adm-sidebar__toggle');
        this.navLinks = document.querySelectorAll('.adm-sidebar__link');
        this.logoutBtn = document.querySelector('.adm-sidebar__logout-btn');
        this.currentPage = this.getCurrentPage();
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.highlightActivePage();
        this.setupMobileNavigation();
        this.addDynamicBadges();
        this.setupUserProfile();
        this.addKeyboardShortcuts();
        this.createModalStyles();
    }
    
    getCurrentPage() {
        const path = window.location.pathname;
        const page = path.split('/').pop().replace('.php', '');
        return page || 'dashboard';
    }
    
    setupEventListeners() {
        // Toggle sidebar
        if (this.toggleBtn) {
            this.toggleBtn.addEventListener('click', () => this.toggleSidebar());
        }
        
        // Logout button
        if (this.logoutBtn) {
            this.logoutBtn.addEventListener('click', (e) => this.handleLogout(e));
        }
        
        // Nav link hover effects
        this.navLinks.forEach(link => {
            link.addEventListener('mouseenter', () => this.animateNavIcon(link));
            link.addEventListener('click', (e) => this.handleNavClick(e, link));
        });
        
        // Window resize
        window.addEventListener('resize', () => this.handleResize());
        
        // Keyboard shortcuts
        document.addEventListener('keydown', (e) => this.handleKeyboardShortcuts(e));
        
        // Handle escape key for modal
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && document.querySelector('.adm-modal--visible')) {
                this.closeModal();
            }
        });
    }
    
    toggleSidebar() {
        this.sidebar.classList.toggle('adm-sidebar--collapsed');
        
        // Save state to localStorage
        const isCollapsed = this.sidebar.classList.contains('adm-sidebar--collapsed');
        localStorage.setItem('admSidebarCollapsed', isCollapsed);
        
        // Update toggle icon
        const toggleIcon = this.toggleBtn.querySelector('.adm-sidebar__toggle-icon');
        if (toggleIcon) {
            toggleIcon.style.transform = isCollapsed ? 'rotate(180deg)' : 'rotate(0)';
        }
        
        // Dispatch custom event
        document.dispatchEvent(new CustomEvent('admSidebarToggle', {
            detail: { collapsed: isCollapsed }
        }));
    }
    
    handleResize() {
        // Auto-collapse on mobile
        if (window.innerWidth <= 1024) {
            this.sidebar.classList.remove('adm-sidebar--collapsed');
            this.sidebar.classList.add('adm-sidebar--expanded');
        } else {
            // Restore saved state
            const wasCollapsed = localStorage.getItem('admSidebarCollapsed') === 'true';
            if (wasCollapsed) {
                this.sidebar.classList.add('adm-sidebar--collapsed');
            }
            this.sidebar.classList.remove('adm-sidebar--expanded');
        }
    }
    
    highlightActivePage() {
        this.navLinks.forEach(link => {
            const page = link.dataset.page;
            
            if (page === this.currentPage) {
                link.classList.add('adm-sidebar__link--active');
                
                // Add visual indicator with animation
                this.createActiveIndicator(link);
            } else {
                link.classList.remove('adm-sidebar__link--active');
            }
        });
    }
    
    createActiveIndicator(link) {
        // Remove existing indicator if any
        const existingIndicator = link.querySelector('.adm-active-indicator');
        if (existingIndicator) existingIndicator.remove();
        
        // Create new indicator
        const indicator = document.createElement('div');
        indicator.className = 'adm-active-indicator';
        indicator.style.cssText = `
            position: absolute;
            top: 50%;
            left: -8px;
            transform: translateY(-50%);
            width: 4px;
            height: 20px;
            background: linear-gradient(to bottom, var(--primary-500), var(--accent-500));
            border-radius: var(--radius-full);
            animation: adm-slideInRight 0.3s ease-out;
        `;
        
        link.appendChild(indicator);
    }
    
    animateNavIcon(link) {
        const icon = link.querySelector('.adm-sidebar__link-icon i');
        if (icon) {
            icon.style.transition = 'transform 0.2s ease';
            icon.style.transform = 'translateX(2px)';
            
            setTimeout(() => {
                icon.style.transform = 'translateX(0)';
            }, 200);
        }
    }
    
    handleNavClick(e, link) {
        // Create ripple effect
        this.createRippleEffect(e, link);
        
        // Add click animation
        link.style.transform = 'scale(0.95)';
        setTimeout(() => {
            link.style.transform = '';
        }, 150);
    }
    
    createRippleEffect(e, element) {
        const ripple = document.createElement('span');
        const rect = element.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.3);
            transform: scale(0);
            animation: adm-ripple 0.6s ease;
            width: ${size}px;
            height: ${size}px;
            top: ${y}px;
            left: ${x}px;
            pointer-events: none;
            z-index: 1;
        `;
        
        element.appendChild(ripple);
        
        // Remove ripple after animation
        setTimeout(() => ripple.remove(), 600);
    }
    
    setupMobileNavigation() {
        if (window.innerWidth <= 768) {
            this.createMobileNavigation();
        }
    }
    
    createMobileNavigation() {
        // Create mobile nav container
        const mobileNav = document.createElement('div');
        mobileNav.className = 'adm-sidebar__mobile-nav';
        
        // Clone main nav links for mobile
        this.navLinks.forEach(link => {
            const mobileLink = link.cloneNode(true);
            mobileLink.addEventListener('click', (e) => {
                e.preventDefault();
                const href = link.getAttribute('href');
                if (href) {
                    window.location.href = href;
                }
            });
            mobileNav.appendChild(mobileLink);
        });
        
        // Add to sidebar
        this.sidebar.appendChild(mobileNav);
        
        // Hide main nav on mobile
        const mainNav = document.querySelector('.adm-sidebar__nav');
        if (mainNav) {
            mainNav.style.display = 'none';
        }
    }
    
    addDynamicBadges() {
        // Add dynamic badges to nav items (example counts)
        const badgeData = {
            'meals': { count: 45, color: 'success' },
            'users': { count: 12, color: 'warning' },
            'categories': { count: 8, color: 'info' },
            'orders': { count: 23, color: 'primary-500' }
        };
        
        this.navLinks.forEach(link => {
            const page = link.dataset.page;
            if (badgeData[page]) {
                const data = badgeData[page];
                const badge = document.createElement('span');
                badge.className = 'adm-sidebar__badge';
                badge.style.cssText = `
                    background: linear-gradient(135deg, var(--${data.color}), 
                        ${data.color === 'primary-500' ? 'var(--accent-500)' : `var(--${data.color}-dark)`});
                `;
                badge.textContent = data.count;
                
                const linkText = link.querySelector('.adm-sidebar__link-text');
                if (linkText) {
                    linkText.appendChild(badge);
                }
            }
        });
    }
    
    setupUserProfile() {
        // Add user profile functionality
        const userProfile = document.querySelector('.adm-sidebar__user-profile');
        if (userProfile) {
            userProfile.addEventListener('click', () => {
                this.toggleUserDropdown(userProfile);
            });
        }
        
        // Create user dropdown
        this.createUserDropdown();
    }
    
    createUserDropdown() {
        const userProfile = document.querySelector('.adm-sidebar__user-profile');
        if (!userProfile) return;
        
        const dropdown = document.createElement('div');
        dropdown.className = 'adm-dropdown';
        dropdown.innerHTML = `
            <div class="adm-dropdown__content">
                <a href="../admin/profile.php" class="adm-dropdown__item">
                    <i class="fas fa-user-circle"></i>
                    <span>My Profile</span>
                </a>
                <a href="../admin/settings.php" class="adm-dropdown__item">
                    <i class="fas fa-cog"></i>
                    <span>Settings</span>
                </a>
                <div class="adm-dropdown__divider"></div>
                <button class="adm-dropdown__item adm-dropdown__item--logout">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>Logout</span>
                </button>
            </div>
        `;
        
        // Add styles
        dropdown.style.cssText = `
            position: absolute;
            bottom: 100%;
            left: 0;
            right: 0;
            background: var(--neutral-800);
            border-radius: var(--radius-lg);
            margin: var(--space-2);
            padding: var(--space-2) 0;
            opacity: 0;
            visibility: hidden;
            transform: translateY(10px);
            transition: all var(--transition-normal);
            box-shadow: var(--shadow-2xl);
            border: 1px solid var(--glass-border);
            z-index: 1001;
        `;
        
        userProfile.appendChild(dropdown);
        
        // Show/hide dropdown
        userProfile.addEventListener('mouseenter', () => {
            dropdown.style.opacity = '1';
            dropdown.style.visibility = 'visible';
            dropdown.style.transform = 'translateY(0)';
        });
        
        userProfile.addEventListener('mouseleave', () => {
            dropdown.style.opacity = '0';
            dropdown.style.visibility = 'hidden';
            dropdown.style.transform = 'translateY(10px)';
        });
        
        // Handle dropdown logout
        const dropdownLogout = dropdown.querySelector('.adm-dropdown__item--logout');
        if (dropdownLogout) {
            dropdownLogout.addEventListener('click', (e) => {
                e.stopPropagation();
                this.handleLogout(e);
                dropdown.style.opacity = '0';
                dropdown.style.visibility = 'hidden';
            });
        }
    }
    
    toggleUserDropdown(userProfile) {
        const dropdown = userProfile.querySelector('.adm-dropdown');
        if (dropdown) {
            const isVisible = dropdown.style.visibility === 'visible';
            dropdown.style.opacity = isVisible ? '0' : '1';
            dropdown.style.visibility = isVisible ? 'hidden' : 'visible';
            dropdown.style.transform = isVisible ? 'translateY(10px)' : 'translateY(0)';
        }
    }
    
    addKeyboardShortcuts() {
        // Add keyboard shortcuts
        this.keyboardShortcuts = {
            'Escape': () => this.toggleSidebar(),
            '1': () => this.navigateTo('dashboard'),
            '2': () => this.navigateTo('meals'),
            '3': () => this.navigateTo('categories'),
            '4': () => this.navigateTo('users'),
            'n': (e) => {
                if (e.ctrlKey || e.metaKey) {
                    e.preventDefault();
                    this.navigateTo('add-meal');
                }
            },
            'l': (e) => {
                if (e.ctrlKey || e.metaKey) {
                    e.preventDefault();
                    this.handleLogout(e);
                }
            }
        };
    }
    
    handleKeyboardShortcuts(e) {
        const action = this.keyboardShortcuts[e.key];
        if (action) {
            action(e);
        }
    }
    
    navigateTo(page) {
        const link = document.querySelector(`.adm-sidebar__link[data-page="${page}"]`);
        if (link) {
            const href = link.getAttribute('href');
            if (href) {
                window.location.href = href;
            }
        }
    }
    
    handleLogout(e) {
        e.preventDefault();
        e.stopPropagation();
        
        // Show logout confirmation modal
        this.showLogoutModal();
    }
    
    showLogoutModal() {
        // Create modal if it doesn't exist
        let modal = document.querySelector('.adm-modal');
        if (!modal) {
            modal = this.createLogoutModal();
        }
        
        // Show modal
        modal.classList.add('adm-modal--visible');
        
        // Add backdrop click to close
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                this.closeModal();
            }
        });
    }
    
    createLogoutModal() {
        const modal = document.createElement('div');
        modal.className = 'adm-modal';
        modal.innerHTML = `
            <div class="adm-modal__content">
                <div class="adm-modal__icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h3 class="adm-modal__title">Confirm Logout</h3>
                <p class="adm-modal__message">
                    Are you sure you want to logout from the admin panel?<br>
                    You will need to login again to access the dashboard.
                </p>
                <div class="adm-modal__actions">
                    <button class="adm-modal__btn adm-modal__btn--cancel" id="admModalCancel">
                        Cancel
                    </button>
                    <button class="adm-modal__btn adm-modal__btn--confirm" id="admModalConfirm">
                        Logout
                    </button>
                </div>
            </div>
        `;
        
        document.body.appendChild(modal);
        
        // Add event listeners
        modal.querySelector('#admModalCancel').addEventListener('click', () => this.closeModal());
        modal.querySelector('#admModalConfirm').addEventListener('click', () => {
            this.performLogout();
        });
        
        return modal;
    }
    
    closeModal() {
        const modal = document.querySelector('.adm-modal');
        if (modal) {
            modal.classList.remove('adm-modal--visible');
            
            // Remove after animation
            setTimeout(() => {
                if (!modal.classList.contains('adm-modal--visible')) {
                    modal.style.display = 'none';
                }
            }, 300);
        }
    }
    
    performLogout() {
        // Add loading state to logout button
        const confirmBtn = document.querySelector('#admModalConfirm');
        const originalText = confirmBtn.textContent;
        confirmBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Logging out...';
        confirmBtn.disabled = true;
        
        // Simulate logout process
        setTimeout(() => {
            // Redirect to logout page
            window.location.href = '../../logout.php';
        }, 1000);
    }
    
    createModalStyles() {
        // Add additional styles for modal and animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes adm-ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
            
            @keyframes adm-slideInRight {
                from {
                    transform: translateY(-50%) translateX(-20px);
                    opacity: 0;
                }
                to {
                    transform: translateY(-50%) translateX(0);
                    opacity: 1;
                }
            }
            
            .adm-active-indicator {
                position: absolute;
                top: 50%;
                left: -8px;
                transform: translateY(-50%);
                width: 4px;
                height: 20px;
                background: linear-gradient(to bottom, var(--primary-500), var(--accent-500));
                border-radius: var(--radius-full);
                animation: adm-slideInRight 0.3s ease-out;
            }
            
            .adm-dropdown__content {
                display: flex;
                flex-direction: column;
                gap: 2px;
            }
            
            .adm-dropdown__item {
                display: flex;
                align-items: center;
                gap: var(--space-3);
                padding: var(--space-3) var(--space-4);
                color: var(--neutral-300);
                text-decoration: none;
                transition: all var(--transition-fast);
                border: none;
                background: none;
                width: 100%;
                text-align: left;
                cursor: pointer;
                font-family: inherit;
                font-size: 0.875rem;
            }
            
            .adm-dropdown__item:hover {
                background: rgba(255, 255, 255, 0.05);
                color: white;
                padding-left: var(--space-5);
            }
            
            .adm-dropdown__item i {
                width: 20px;
                text-align: center;
                font-size: 1rem;
            }
            
            .adm-dropdown__divider {
                height: 1px;
                background: var(--neutral-700);
                margin: var(--space-2) 0;
            }
            
            .adm-dropdown__item--logout {
                color: var(--error);
            }
            
            .adm-dropdown__item--logout:hover {
                background: rgba(244, 67, 54, 0.1) !important;
            }
            
            .fa-spin {
                animation: adm-spin 1s linear infinite;
                margin-right: var(--space-2);
            }
            
            @keyframes adm-spin {
                0% { transform: rotate(0deg); }
                100% { transform: rotate(360deg); }
            }
        `;
        
        document.head.appendChild(style);
    }
}

// Initialize sidebar when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const adminSidebar = new AdminSidebar();
    
    // Load saved sidebar state
    const savedState = localStorage.getItem('admSidebarCollapsed');
    if (savedState === 'true') {
        adminSidebar.sidebar.classList.add('adm-sidebar--collapsed');
    }
    
    // Handle mobile on load
    adminSidebar.handleResize();
});

// Export for module usage
if (typeof module !== 'undefined' && module.exports) {
    module.exports = AdminSidebar;
}