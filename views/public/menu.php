<?php
// Database connection for menu display
require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$categories = [];
$initial_meals = [];
$total_meals = 0;

try {
    if ($conn) {
        try {
            $query = "SELECT c.id, c.name, COUNT(m.id) as meal_count 
                      FROM categories c 
                      LEFT JOIN meals m ON c.id = m.category_id AND m.is_available = 1 
                      GROUP BY c.id, c.name 
                      ORDER BY c.name ASC";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $categories = $stmt->fetchAll();

            $query = "SELECT COUNT(*) as total FROM meals WHERE is_available = 1";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $countRow = $stmt->fetch();
            $total_meals = $countRow['total'] ?? 0;

            $query = "SELECT m.id, m.name, m.description, m.price, m.image_url, m.preparation_time, 
                             c.name as category_name
                      FROM meals m
                      LEFT JOIN categories c ON m.category_id = c.id
                      WHERE m.is_available = 1
                      ORDER BY m.created_at DESC
                      LIMIT 12";
            $stmt = $conn->prepare($query);
            $stmt->execute();
            $initial_meals = $stmt->fetchAll();
        } catch (PDOException $e) {
            error_log('Menu Query Error: ' . $e->getMessage());
        }
    }
} catch (Exception $e) {
    error_log('Menu Error: ' . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu - Aunt Joy's Kitchen</title>
    <link rel="stylesheet" href="../../public/assets/css/public-style.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body>
    <!-- Header will be loaded here dynamically -->
    <div id="header-container"></div>

    <main class="menu-page">
        <!-- Menu Header -->
        <section class="menu-header">
            <div class="container">
                <h1 class="page-title">Our Delicious Menu</h1>
                <p class="page-subtitle">Fresh meals made with love, delivered to your doorstep</p>

                <!-- Search Bar -->
                <div class="search-section">
                    <div class="search-box">
                        <input type="text" id="searchInput" placeholder="Search for meals..." class="search-input">
                        <button class="search-btn">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>

                <!-- Category Filters -->
                <div class="category-filters" id="categoryFilters">
                    <button class="category-filter active" data-category="all">
                        <i class="fas fa-th-large"></i>
                        All
                    </button>
                    <?php foreach ($categories as $category): ?>
                        <button class="category-filter" data-category="<?php echo $category['id']; ?>">
                            <i class="fas fa-circle"></i>
                            <?php echo htmlspecialchars($category['name']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- Menu Grid -->
        <section class="menu-section">
            <div class="container">
                <?php if (count($initial_meals) > 0): ?>
                    <div class="menu-grid" id="menuGrid">
                        <?php foreach ($initial_meals as $meal): ?>
                            <div class="meal-card" data-category="<?php echo htmlspecialchars($meal['category_name']); ?>" data-meal-id="<?php echo $meal['id']; ?>">
                                <div class="meal-image">
                                    <?php if ($meal['image_url']): ?>
                                        <img src="../../public/uploads/meals/<?php echo htmlspecialchars($meal['image_url']); ?>"
                                            alt="<?php echo htmlspecialchars($meal['name']); ?>"
                                            loading="lazy">
                                    <?php else: ?>
                                        <div class="meal-placeholder">
                                            <i class="fas fa-utensils"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="meal-content">
                                    <div class="meal-header">
                                        <h3 class="meal-title"><?php echo htmlspecialchars($meal['name']); ?></h3>
                                        <span class="meal-price">MK<?php echo number_format($meal['price'], 2); ?></span>
                                    </div>
                                    <p class="meal-description"><?php echo htmlspecialchars($meal['description']); ?></p>
                                    <div class="meal-details">
                                        <span class="meal-category"><?php echo htmlspecialchars($meal['category_name']); ?></span>
                                        <span class="meal-time">
                                            <i class="fas fa-clock"></i>
                                            <?php echo $meal['preparation_time']; ?>min
                                        </span>
                                    </div>
                                    <div class="meal-actions">
                                        <button class="btn btn-primary add-to-cart-btn" 
                                                data-meal-id="<?php echo $meal['id']; ?>"
                                                data-meal-name="<?php echo htmlspecialchars($meal['name']); ?>"
                                                data-meal-price="<?php echo $meal['price']; ?>"
                                                data-meal-category="<?php echo htmlspecialchars($meal['category_name']); ?>">
                                            <i class="fas fa-plus"></i>
                                            Add to Cart
                                        </button>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php else: ?>
                    <!-- No Results Message -->
                    <div class="no-results" id="noResults">
                        <div class="no-results-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h3>No meals found</h3>
                        <p>Try adjusting your search or filters</p>
                        <button class="btn btn-primary" id="clearFiltersBtn">
                            <i class="fas fa-times"></i>
                            Clear Filters
                        </button>
                    </div>
                <?php endif; ?>

                <!-- Load More Button -->
                <?php if ($total_meals > count($initial_meals)): ?>
                    <div class="load-more-container" id="loadMoreContainer">
                        <button class="btn btn-outline" id="loadMoreBtn">
                            <i class="fas fa-sync-alt"></i>
                            Load More Meals
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </section>
    </main>

    <!-- Footer will be loaded here dynamically -->
    <div id="footer-container"></div>

    <!-- JavaScript Files -->
    <script src="../../public/assets/js/public-header.js"></script>
    <script src="../../public/assets/js/public-footer.js"></script>

    <!-- Load Components & Menu Functionality -->
    <script>
        // Load header and footer components
        async function loadComponent(componentPath, targetElementId) {
            try {
                const response = await fetch(componentPath);
                const html = await response.text();
                document.getElementById(targetElementId).innerHTML = html;

                if (componentPath.includes('header')) {
                    const script = document.createElement('script');
                    script.src = '../../public/assets/js/public-header.js';
                    document.body.appendChild(script);
                }
            } catch (error) {
                console.error('Error loading component:', error);
            }
        }

        // Menu Manager for Public Pages
        class PublicMenuManager {
            constructor() {
                this.currentPage = 2;
                this.mealsPerPage = 12;
                this.isLoading = false;
                this.hasMore = <?php echo ($total_meals > 12) ? 'true' : 'false'; ?>;
                this.currentCategory = 'all';
                this.searchTerm = '';
                this.init();
            }

            init() {
                this.setupEventListeners();
                this.setupCategoryFilters();
                this.setupSearchFunctionality();
            }

            setupEventListeners() {
                const loadMoreBtn = document.getElementById('loadMoreBtn');
                if (loadMoreBtn) {
                    loadMoreBtn.addEventListener('click', () => this.loadMoreMeals());
                }

                const clearFiltersBtn = document.getElementById('clearFiltersBtn');
                if (clearFiltersBtn) {
                    clearFiltersBtn.addEventListener('click', () => this.clearFilters());
                }

                this.setupAddToCartListeners();
            }

            setupCategoryFilters() {
                const categoryButtons = document.querySelectorAll('.category-filter');
                categoryButtons.forEach(button => {
                    button.addEventListener('click', (e) => {
                        e.preventDefault();
                        categoryButtons.forEach(btn => btn.classList.remove('active'));
                        button.classList.add('active');
                        this.currentCategory = button.getAttribute('data-category');
                        this.currentPage = 2;
                        
                        console.log('🔍 Filter clicked - Category:', this.currentCategory, 'Button text:', button.textContent.trim());
                        
                        this.filterMeals();
                    });
                });
            }

            setupSearchFunctionality() {
                const searchInput = document.getElementById('searchInput');
                if (searchInput) {
                    let searchTimeout;
                    searchInput.addEventListener('input', (e) => {
                        clearTimeout(searchTimeout);
                        searchTimeout = setTimeout(() => {
                            this.searchTerm = e.target.value;
                            this.currentPage = 1;
                            this.filterMeals();
                        }, 300);
                    });
                }
            }

            filterMeals() {
                const menuGrid = document.getElementById('menuGrid');
                const meals = menuGrid ? Array.from(menuGrid.querySelectorAll('.meal-card')) : [];
                
                let visibleCount = 0;
                
                meals.forEach(meal => {
                    const mealName = meal.querySelector('.meal-title')?.textContent.toLowerCase() || '';
                    const mealDesc = meal.querySelector('.meal-description')?.textContent.toLowerCase() || '';
                    const mealCategoryElement = meal.querySelector('.meal-category');
                    const mealCategoryName = mealCategoryElement?.textContent?.toLowerCase().trim() || '';
                    
                    let matchesCategory = true;
                    if (this.currentCategory !== 'all') {
                        const selectedBtn = document.querySelector(`.category-filter.active`);
                        const selectedCategoryText = selectedBtn ? selectedBtn.textContent.trim().toLowerCase() : '';
                        
                        if (selectedCategoryText && selectedCategoryText !== 'all') {
                            matchesCategory = mealCategoryName === selectedCategoryText;
                        }
                    }
                    
                    const matchesSearch = this.searchTerm === '' ||
                                         mealName.includes(this.searchTerm.toLowerCase()) ||
                                         mealDesc.includes(this.searchTerm.toLowerCase());
                    
                    const shouldDisplay = matchesCategory && matchesSearch;
                    meal.style.display = shouldDisplay ? 'block' : 'none';
                    if (shouldDisplay) visibleCount++;
                });
                
                console.log('✅ Filter applied - Visible meals:', visibleCount, 'Search term:', this.searchTerm, 'Category:', this.currentCategory);

                this.updateLoadMoreButton();
            }

            async loadMoreMeals() {
                if (this.isLoading || !this.hasMore) return;

                this.isLoading = true;
                const loadMoreBtn = document.getElementById('loadMoreBtn');
                
                if (loadMoreBtn) {
                    loadMoreBtn.classList.add('loading');
                    loadMoreBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Loading...';
                }

                try {
                    let categoryParam = 'all';
                    if (this.currentCategory !== 'all') {
                        categoryParam = this.currentCategory;
                    }
                    
                    console.log('📥 Loading more meals - Page:', this.currentPage, 'Category:', categoryParam);
                    
                    const response = await fetch(`../../api/meals/get.php?page=${this.currentPage}&category=${categoryParam}`);
                    const data = await response.json();

                    if (data.success && data.meals && data.meals.length > 0) {
                        this.appendMeals(data.meals);
                        this.hasMore = data.hasMore;
                        this.currentPage++;
                        
                        console.log('📦 Loaded', data.meals.length, 'meals. Has more:', this.hasMore);

                        this.setupAddToCartListeners();
                        this.updateLoadMoreButton();
                    } else {
                        console.log('⚠️ No meals returned or error');
                        this.hasMore = false;
                        this.updateLoadMoreButton();
                    }
                } catch (error) {
                    console.error('❌ Error loading more meals:', error);
                    this.showNotification('Failed to load more meals', 'error');
                } finally {
                    this.isLoading = false;
                    if (loadMoreBtn) {
                        loadMoreBtn.classList.remove('loading');
                        loadMoreBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Load More Meals';
                    }
                }
            }

            appendMeals(meals) {
                const menuGrid = document.getElementById('menuGrid');
                if (!menuGrid) return;

                meals.forEach((meal, index) => {
                    const mealCard = document.createElement('div');
                    mealCard.className = 'meal-card';
                    mealCard.setAttribute('data-category', meal.category_name);
                    mealCard.setAttribute('data-category-name', meal.category_name);
                    mealCard.setAttribute('data-meal-id', meal.id);
                    
                    const imageUrl = meal.image_url ? 
                        (meal.image_url.startsWith('http') || meal.image_url.startsWith('/') ? 
                            meal.image_url : 
                            `../../public/uploads/meals/${meal.image_url}`) : 
                        'placeholder';

                    mealCard.innerHTML = `
                        <div class="meal-image">
                            ${meal.image_url ? 
                                `<img src="${imageUrl}" alt="${meal.name}" loading="lazy">` : 
                                `<div class="meal-placeholder">
                                    <i class="fas fa-utensils"></i>
                                </div>`
                            }
                        </div>
                        <div class="meal-content">
                            <div class="meal-header">
                                <h3 class="meal-title">${meal.name}</h3>
                                <span class="meal-price">MK${parseFloat(meal.price).toFixed(2)}</span>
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
                    `;

                    menuGrid.appendChild(mealCard);
                });
            }

            setupAddToCartListeners() {
                const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
                
                addToCartButtons.forEach(button => {
                    if (!button.hasListener) {
                        button.addEventListener('click', (e) => {
                            e.preventDefault();
                            
                            const mealId = button.getAttribute('data-meal-id');
                            const mealName = button.getAttribute('data-meal-name');
                            const mealPrice = button.getAttribute('data-meal-price');
                            const mealCategory = button.getAttribute('data-meal-category');
                            
                            this.addToCart(mealId, mealName, mealPrice, mealCategory, button);
                        });
                        button.hasListener = true;
                    }
                });
            }

            addToCart(mealId, mealName, mealPrice, category, button) {
                button.classList.add('added');
                button.innerHTML = '<i class="fas fa-check"></i> Added!';
                
                setTimeout(() => {
                    button.classList.remove('added');
                    button.innerHTML = '<i class="fas fa-plus"></i> Add to Cart';
                }, 2000);

                let cart = JSON.parse(localStorage.getItem('cart') || '[]');
                
                const cartItem = {
                    id: mealId,
                    name: mealName,
                    price: parseFloat(mealPrice),
                    quantity: 1,
                    category: category,
                    image: ''
                };

                const existingIndex = cart.findIndex(item => item.id === mealId);
                if (existingIndex > -1) {
                    cart[existingIndex].quantity += 1;
                } else {
                    cart.push(cartItem);
                }

                localStorage.setItem('cart', JSON.stringify(cart));

                if (window.HeaderManager) {
                    const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
                    window.HeaderManager.updateCartCount(totalItems);
                }

                this.showNotification(`${mealName} added to cart!`, 'success');
            }

            updateLoadMoreButton() {
                const loadMoreContainer = document.getElementById('loadMoreContainer');
                if (loadMoreContainer) {
                    loadMoreContainer.style.display = this.hasMore ? 'block' : 'none';
                }
            }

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

            showNotification(message, type = 'success') {
                const notification = document.createElement('div');
                notification.className = `menu-notification notification-${type}`;
                notification.style.cssText = `
                    position: fixed;
                    top: 100px;
                    right: 20px;
                    padding: 12px 20px;
                    border-radius: 8px;
                    color: white;
                    z-index: 10000;
                    animation: slideInRight 0.3s ease-out;
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    font-weight: 500;
                    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
                    max-width: 400px;
                    backdrop-filter: blur(10px);
                    background: ${type === 'success' ? '#10b981' : '#ef4444'};
                `;

                const icon = type === 'success' ? 'fas fa-check-circle' : 'fas fa-exclamation-circle';
                notification.innerHTML = `<i class="${icon}"></i> <span>${message}</span>`;
                
                document.body.appendChild(notification);

                setTimeout(() => {
                    notification.style.animation = 'slideOutRight 0.3s ease-in forwards';
                    setTimeout(() => notification.remove(), 300);
                }, 4000);
            }
        }

        // Initialize when DOM is ready
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('../partials/header.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');
            
            // Initialize public menu manager
            window.menuManager = new PublicMenuManager();
        });
    </script>
</body>

</html>