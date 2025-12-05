// Menu functionality with Professional Animations
class MenuManager {
    constructor() {
        this.meals = [];
        this.filteredMeals = [];
        this.categories = [];
        this.currentCategory = 'all';
        this.searchTerm = '';
        this.currentPage = 1;
        this.mealsPerPage = 9;
        this.isLoading = false;
        this.hasMore = true;
        this.observer = null;
        this.init();
    }

    async init() {
        await this.loadMeals();
        this.setupEventListeners();
        this.setupIntersectionObserver();
        this.renderMeals();
    }

    // Load meals from API
    async loadMeals() {
        this.showLoading(true);
        
        try {
            // Simulate API delay for better UX
            await new Promise(resolve => setTimeout(resolve, 1000));
            
            const response = await fetch('../../backend/api/meals/get-meals.php');
            const data = await response.json();
            
            if (data.success) {
                this.meals = data.data;
                this.filteredMeals = [...this.meals];
                this.extractCategories();
                this.renderCategories();
                this.showLoading(false);
            } else {
                console.error('Failed to load meals:', data.message);
                this.showLoading(false);
                this.showError('Failed to load meals. Please try again.');
            }
        } catch (error) {
            console.error('Error loading meals:', error);
            this.showLoading(false);
            this.showError('Network error. Please check your connection.');
        }
    }

    // Extract unique categories from meals
    extractCategories() {
        const categoryMap = new Map();
        
        this.meals.forEach(meal => {
            if (meal.category_name && !categoryMap.has(meal.category_id)) {
                categoryMap.set(meal.category_id, {
                    id: meal.category_id,
                    name: meal.category_name,
                    icon: this.getCategoryIcon(meal.category_name)
                });
            }
        });
        
        this.categories = Array.from(categoryMap.values());
    }

    // Get Font Awesome icon for category
    getCategoryIcon(categoryName) {
        const iconMap = {
            'main': 'fas fa-utensils',
            'soup': 'fas fa-bowl-food',
            'appetizer': 'fas fa-plate-wheat',
            'starter': 'fas fa-appetizer',
            'snack': 'fas fa-cookie',
            'drink': 'fas fa-martini-glass-citrus',
            'beverage': 'fas fa-coffee',
            'dessert': 'fas fa-ice-cream',
            'sweet': 'fas fa-cake-candles',
            'rice': 'fas fa-bowl-rice',
            'chicken': 'fas fa-drumstick-bite',
            'beef': 'fas fa-cow',
            'fish': 'fas fa-fish',
            'seafood': 'fas fa-shrimp',
            'vegetarian': 'fas fa-leaf',
            'vegan': 'fas fa-seedling',
            'breakfast': 'fas fa-egg',
            'lunch': 'fas fa-burger',
            'dinner': 'fas fa-moon'
        };

        const lowerCategory = categoryName.toLowerCase();
        for (const [key, icon] of Object.entries(iconMap)) {
            if (lowerCategory.includes(key)) {
                return icon;
            }
        }
        
        return 'fas fa-utensils'; // Default icon
    }

    // Get food icon for meal placeholder
    getFoodIcon(categoryName) {
        const iconMap = {
            'main': 'fas fa-utensils',
            'soup': 'fas fa-bowl-food',
            'appetizer': 'fas fa-plate-wheat',
            'snack': 'fas fa-cookie',
            'drink': 'fas fa-martini-glass-citrus',
            'dessert': 'fas fa-ice-cream',
            'rice': 'fas fa-bowl-rice',
            'chicken': 'fas fa-drumstick-bite',
            'beef': 'fas fa-cow',
            'fish': 'fas fa-fish',
            'vegetarian': 'fas fa-leaf'
        };
        
        const lowerCategory = categoryName.toLowerCase();
        for (const [key, icon] of Object.entries(iconMap)) {
            if (lowerCategory.includes(key)) {
                return icon;
            }
        }
        
        return 'fas fa-utensils';
    }

    // Render category filters
    renderCategories() {
        const container = document.getElementById('categoryFilters');
        if (!container) return;

        let html = `
            <button class="category-filter active" data-category="all">
                <i class="fas fa-th-large"></i>
                All
            </button>
        `;
        
        this.categories.forEach(category => {
            html += `
                <button class="category-filter" data-category="${category.id}">
                    <i class="${category.icon}"></i>
                    ${category.name}
                </button>
            `;
        });
        
        container.innerHTML = html;
        
        // Re-attach event listeners
        this.setupCategoryListeners();
    }

    // Render meals grid with animations
    renderMeals() {
        const container = document.getElementById('menuGrid');
        const noResults = document.getElementById('noResults');
        const loadMoreContainer = document.getElementById('loadMoreContainer');
        
        if (!container) return;

        // Calculate paginated meals
        const startIndex = 0;
        const endIndex = this.currentPage * this.mealsPerPage;
        const paginatedMeals = this.filteredMeals.slice(startIndex, endIndex);
        this.hasMore = endIndex < this.filteredMeals.length;

        if (paginatedMeals.length === 0 && !this.isLoading) {
            container.style.display = 'none';
            if (noResults) noResults.style.display = 'block';
            if (loadMoreContainer) loadMoreContainer.style.display = 'none';
            return;
        }

        if (noResults) noResults.style.display = 'none';
        container.style.display = 'grid';

        let html = '';
        
        paginatedMeals.forEach((meal, index) => {
            const animationDelay = (index % this.mealsPerPage) * 0.1;
            html += `
                <div class="meal-card scroll-in" 
                     data-meal-id="${meal.id}"
                     style="animation-delay: ${animationDelay}s">
                    <div class="meal-image">
                        ${meal.image_url ? 
                            `<img src="../../backend/uploads/meals/${meal.image_url}" alt="${meal.name}" loading="lazy">` : 
                            `<div class="meal-placeholder">
                                <i class="${this.getFoodIcon(meal.category_name)}"></i>
                            </div>`
                        }
                    </div>
                    <div class="meal-content">
                        <div class="meal-header">
                            <h3 class="meal-title">${meal.name}</h3>
                            <span class="meal-price">MK${meal.price}</span>
                        </div>
                        <p class="meal-description">${meal.description}</p>
                        <div class="meal-details">
                            <span class="meal-category">${meal.category_name}</span>
                            <span class="meal-time">
                                <i class="fas fa-clock"></i>
                                ${meal.preparation_time}min
                            </span>
                        </div>
                        <div class="meal-actions">
                            <button class="btn btn-primary add-to-cart-btn" 
                                    data-meal-id="${meal.id}"
                                    data-meal-name="${meal.name}"
                                    data-meal-price="${meal.price}"
                                    data-meal-category="${meal.category_name}">
                                <i class="fas fa-plus"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });
        
        container.innerHTML = html;
        
        // Show/hide load more button
        if (loadMoreContainer) {
            loadMoreContainer.style.display = this.hasMore ? 'block' : 'none';
        }
        
        // Re-attach event listeners to add-to-cart buttons
        this.setupAddToCartListeners();
        
        // Setup intersection observer for new cards
        this.setupCardObservers();
    }

    // Filter meals based on category and search
    filterMeals() {
        this.currentPage = 1;
        
        this.filteredMeals = this.meals.filter(meal => {
            const matchesCategory = this.currentCategory === 'all' || meal.category_id == this.currentCategory;
            const matchesSearch = meal.name.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                                 meal.description.toLowerCase().includes(this.searchTerm.toLowerCase()) ||
                                 meal.category_name.toLowerCase().includes(this.searchTerm.toLowerCase());
            
            return matchesCategory && matchesSearch;
        });
        
        this.renderMeals();
    }

    // Load more meals for infinite scroll
    loadMoreMeals() {
        if (this.isLoading || !this.hasMore) return;
        
        this.isLoading = true;
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        
        if (loadMoreBtn) {
            loadMoreBtn.classList.add('loading');
            loadMoreBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Loading...';
        }
        
        // Simulate loading delay
        setTimeout(() => {
            this.currentPage++;
            this.renderMeals();
            this.isLoading = false;
            
            if (loadMoreBtn) {
                loadMoreBtn.classList.remove('loading');
                loadMoreBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Load More Meals';
            }
        }, 800);
    }

    // Setup event listeners
    setupEventListeners() {
        // Search input
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.searchTerm = e.target.value;
                    this.filterMeals();
                }, 300);
            });
        }

        // Search button
        const searchBtn = document.querySelector('.search-btn');
        if (searchBtn) {
            searchBtn.addEventListener('click', () => {
                this.filterMeals();
            });
        }

        // Enter key in search
        if (searchInput) {
            searchInput.addEventListener('keypress', (e) => {
                if (e.key === 'Enter') {
                    this.filterMeals();
                }
            });
        }

        // Load more button
        const loadMoreBtn = document.getElementById('loadMoreBtn');
        if (loadMoreBtn) {
            loadMoreBtn.addEventListener('click', () => {
                this.loadMoreMeals();
            });
        }

        // Clear filters button
        const clearFiltersBtn = document.getElementById('clearFiltersBtn');
        if (clearFiltersBtn) {
            clearFiltersBtn.addEventListener('click', () => {
                this.clearFilters();
            });
        }

        // Scroll event for parallax effects
        window.addEventListener('scroll', () => {
            this.handleScroll();
        });
    }

    // Setup category filter listeners
    setupCategoryListeners() {
        const categoryButtons = document.querySelectorAll('.category-filter');
        
        categoryButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Update active state
                categoryButtons.forEach(btn => btn.classList.remove('active'));
                button.classList.add('active');
                
                // Add click animation
                button.style.transform = 'scale(0.95)';
                setTimeout(() => {
                    button.style.transform = '';
                }, 150);
                
                // Update current category and filter
                this.currentCategory = button.getAttribute('data-category');
                this.filterMeals();
            });
        });
    }

    // Setup add to cart listeners
    setupAddToCartListeners() {
        const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
        
        addToCartButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                e.preventDefault();
                
                const mealId = button.getAttribute('data-meal-id');
                const mealName = button.getAttribute('data-meal-name');
                const mealPrice = button.getAttribute('data-meal-price');
                const mealCategory = button.getAttribute('data-meal-category');
                
                this.addToCart(mealId, mealName, mealPrice, mealCategory, button);
            });
        });
    }

    // Add item to cart with animation
    addToCart(mealId, mealName, mealPrice, category = 'main', button) {
        // Add success animation to button
        button.classList.add('added');
        button.innerHTML = '<i class="fas fa-check"></i> Added!';
        
        // Create success animation
        const successAnim = document.createElement('div');
        successAnim.className = 'add-to-cart-success';
        successAnim.innerHTML = '<i class="fas fa-check"></i> Added!';
        button.parentElement.appendChild(successAnim);
        
        // Remove animations after delay
        setTimeout(() => {
            button.classList.remove('added');
            button.innerHTML = '<i class="fas fa-plus"></i> Add to Cart';
            successAnim.remove();
        }, 2000);
        
        // Get current cart from localStorage
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        
        // Use consistent data structure
        const cartItem = {
            id: mealId,
            name: mealName,
            price: parseFloat(mealPrice),
            quantity: 1,
            category: category,
            image: ''
        };
        
        // Check if item already in cart
        const existingItemIndex = cart.findIndex(item => item.id === mealId);
        
        if (existingItemIndex > -1) {
            // Update quantity
            cart[existingItemIndex].quantity += 1;
        } else {
            // Add new item
            cart.push(cartItem);
        }
        
        // Save back to localStorage
        localStorage.setItem('cart', JSON.stringify(cart));
        
        // Update cart count in header
        if (window.HeaderManager) {
            const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
            window.HeaderManager.updateCartCount(totalItems);
        }
        
        // Show success message
        this.showSuccessMessage(`${mealName} added to cart!`);
        
        console.log('🛒 Item added to cart:', cartItem);
    }

    // Setup intersection observer for scroll animations
    setupIntersectionObserver() {
        this.observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                }
            });
        }, {
            threshold: 0.1,
            rootMargin: '50px'
        });
    }

    // Setup card observers for scroll animations
    setupCardObservers() {
        const mealCards = document.querySelectorAll('.meal-card');
        mealCards.forEach(card => {
            this.observer.observe(card);
        });
    }

    // Handle scroll events for parallax
    handleScroll() {
        const scrolled = window.pageYOffset;
        const parallaxElements = document.querySelectorAll('.meal-card');
        
        parallaxElements.forEach((card, index) => {
            const speed = 0.03 + (index % 3) * 0.01;
            const yPos = -(scrolled * speed);
            card.style.transform = `translateY(${yPos}px)`;
        });
    }

    // Show loading state
    showLoading(show) {
        const loadingContainer = document.getElementById('loadingContainer');
        const menuGrid = document.getElementById('menuGrid');
        
        if (loadingContainer) {
            loadingContainer.style.display = show ? 'block' : 'none';
        }
        if (menuGrid && !show) {
            menuGrid.style.display = 'grid';
        }
    }

    // Show error message
    showError(message) {
        this.showNotification(message, 'error');
    }

    // Clear all filters
    clearFilters() {
        this.searchTerm = '';
        this.currentCategory = 'all';
        this.currentPage = 1;
        
        const searchInput = document.getElementById('searchInput');
        if (searchInput) searchInput.value = '';
        
        const categoryButtons = document.querySelectorAll('.category-filter');
        categoryButtons.forEach(btn => btn.classList.remove('active'));
        if (categoryButtons[0]) categoryButtons[0].classList.add('active');
        
        this.filterMeals();
    }

    // Show success message
    showSuccessMessage(message) {
        this.showNotification(message, 'success');
    }

    // Show notification
    showNotification(message, type = 'success') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.menu-notification');
        existingNotifications.forEach(notification => notification.remove());

        const notification = document.createElement('div');
        notification.className = `menu-notification notification-${type}`;
        
        const icons = {
            success: 'fas fa-check-circle',
            error: 'fas fa-exclamation-circle',
            warning: 'fas fa-exclamation-triangle'
        };
        
        notification.innerHTML = `
            <i class="notification-icon ${icons[type] || icons.success}"></i>
            <span class="notification-message">${message}</span>
        `;
        
        // Add styles
        notification.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            padding: 12px 20px;
            border-radius: var(--radius-lg);
            color: white;
            z-index: 10000;
            animation: slideInRight 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 8px;
            font-weight: var(--font-weight-medium);
            box-shadow: var(--shadow-lg);
            max-width: 400px;
            backdrop-filter: blur(10px);
        `;
        
        const backgrounds = {
            success: 'var(--success)',
            error: 'var(--error)',
            warning: 'var(--warning)'
        };
        
        notification.style.background = backgrounds[type] || backgrounds.success;
        
        document.body.appendChild(notification);
        
        // Auto remove after 4 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.style.animation = 'slideOutRight 0.3s ease-in forwards';
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }
        }, 4000);
        
        // Click to dismiss
        notification.addEventListener('click', () => {
            if (notification.parentNode) {
                notification.parentNode.removeChild(notification);
            }
        });
    }
}

// Initialize menu when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.menuManager = new MenuManager();
});

// Add CSS animations for notifications
if (!document.querySelector('#menu-notification-styles')) {
    const style = document.createElement('style');
    style.id = 'menu-notification-styles';
    style.textContent = `
        @keyframes slideInRight {
            from {
                opacity: 0;
                transform: translateX(100%);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }
        
        @keyframes slideOutRight {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(100%);
            }
        }
        
        .btn-outline {
            background: transparent;
            border: 2px solid var(--primary-500);
            color: var(--primary-600);
        }
        
        .btn-outline:hover {
            background: var(--primary-500);
            color: white;
        }
    `;
    document.head.appendChild(style);
}

console.log('📦 menu.js loaded successfully');