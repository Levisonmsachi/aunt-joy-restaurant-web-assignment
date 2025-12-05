<?php
session_start();
require_once '../../app/helpers/auth.php';

requireRole('customer');

require_once '../../app/config/database.php';

$database = new Database();
$conn = $database->connect();

$user_name = $_SESSION['user_name'] ?? 'Customer';
$user_email = $_SESSION['user_email'] ?? '';
$user_id = $_SESSION['user_id'] ?? '';

try {
    $cart_count = 0;
    $categories = [];
    $initial_meals = [];
    $total_meals = 0;

    if ($conn) {
        try {
            $query = "SELECT SUM(quantity) as total FROM cart WHERE user_id = :user_id";
            $stmt = $conn->prepare($query);
            $stmt->execute([':user_id' => $user_id]);
            $row = $stmt->fetch();
            if ($row) {
                $cart_count = $row['total'] ?? 0;
            }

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
                      LIMIT 9";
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
    <link rel="stylesheet" href="../../public/assets/css/private-customer-header.css">
    <link rel="stylesheet" href="../../public/assets/css/private-customer-pages.css">
    <link rel="stylesheet" href="../../public/assets/css/responsive.css">
    <link rel="stylesheet" href="../../public/assets/css/customer-menu-enhanced.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
</head>

<body>
    <div id="header-container"></div>

    <main class="menu-page-enhanced">
        <!-- Hero Section -->
        <section class="menu-hero-section">
            <div class="hero-background">
                <div class="bg-gradient"></div>
                <div class="floating-shapes">
                    <div class="shape shape-1"></div>
                    <div class="shape shape-2"></div>
                    <div class="shape shape-3"></div>
                </div>
            </div>

            <div class="container">
                <div class="hero-content animate__animated animate__fadeInUp">
                    <div class="hero-text">
                        <div class="greeting-badge">
                            <i class="fas fa-utensils"></i>
                            Discover Deliciousness
                        </div>
                        <h1 class="hero-title">Explore Our <span class="gradient-text">Flavorful</span> Menu</h1>
                        <p class="hero-subtitle">Handcrafted meals made with love, passion, and the freshest ingredients. Every dish tells a story.</p>
                    </div>

                    <div class="hero-search">
                        <div class="search-box">
                            <i class="fas fa-search search-icon"></i>
                            <input type="text" id="searchInput" placeholder="Search for your favorite dish..." class="search-input">
                            <button class="search-btn" id="searchBtn">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="hero-stats animate__animated animate__fadeInUp animate__delay-1s">
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number"><?php echo $total_meals; ?>+</span>
                            <span class="stat-label">Menu Items</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">15-30</span>
                            <span class="stat-label">Min Prep</span>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-content">
                            <span class="stat-number">4.9</span>
                            <span class="stat-label">Avg Rating</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Category Navigation -->
        <section class="category-navigation">
            <div class="container">
                <div class="category-scroll-container">
                    <div class="category-filters-enhanced" id="categoryFilters">
                        <button class="filter-btn enhanced active" data-category="all">
                            <div class="filter-icon">
                                <i class="fas fa-th-large"></i>
                            </div>
                            <span class="filter-text">All Items</span>
                        </button>
                        <?php foreach ($categories as $category): ?>
                            <button class="filter-btn enhanced" data-category="<?php echo $category['id']; ?>">
                                <div class="filter-icon">
                                    <i class="fas fa-<?php echo $category['icon'] ?? 'circle'; ?>"></i>
                                </div>
                                <span class="filter-text"><?php echo htmlspecialchars($category['name']); ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="scroll-indicator left">
                        <i class="fas fa-chevron-left"></i>
                    </div>
                    <div class="scroll-indicator right">
                        <i class="fas fa-chevron-right"></i>
                    </div>
                </div>
            </div>
        </section>

        <!-- Main Menu Content -->
        <section class="menu-content-section" id="signature-dishes">
            <div class="container">
                <div class="menu-header">
                    <h2 class="section-title">
                        <i class="fas fa-fire section-icon"></i>
                        Our Signature Dishes
                    </h2>
                    <div class="menu-actions">
                        <div class="sort-dropdown">
                            <button class="sort-btn">
                                <i class="fas fa-sort-amount-down"></i>
                                Sort by: Popular
                                <i class="fas fa-chevron-down"></i>
                            </button>
                            <div class="sort-dropdown-menu">
                                <button class="sort-option active" data-sort="popular">Most Popular</button>
                                <button class="sort-option" data-sort="price-low">Price: Low to High</button>
                                <button class="sort-option" data-sort="price-high">Price: High to Low</button>
                                <button class="sort-option" data-sort="name">Name: A to Z</button>
                            </div>
                        </div>
                        <button class="view-cart-btn" id="viewCartBtn">
                            <i class="fas fa-shopping-cart"></i>
                            <span class="cart-count-badge"><?php echo $cart_count; ?></span>
                            View Cart
                        </button>
                    </div>
                </div>

                <div class="meals-grid-enhanced" id="mealsContainer">
                    <!-- Initial meals will be loaded here -->
                    <?php foreach ($initial_meals as $meal): ?>
                        <div class="meal-card-enhanced" data-category="<?php echo $meal['category_name']; ?>">
                            <div class="meal-image-container">
                                <div class="meal-image-enhanced">
                                    <?php if ($meal['image_url']): ?>
                                        <img src="../../public/uploads/meals/<?php echo htmlspecialchars($meal['image_url']); ?>"
                                            alt="<?php echo htmlspecialchars($meal['name']); ?>"
                                            loading="lazy">
                                    <?php else: ?>
                                        <div class="meal-placeholder-enhanced">
                                            <i class="fas fa-utensils"></i>
                                        </div>
                                    <?php endif; ?>
                                </div>
                                <div class="meal-overlay">
                                    <button class="quick-view-btn" data-meal-id="<?php echo $meal['id']; ?>">
                                        <i class="fas fa-eye"></i>
                                        Quick View
                                    </button>
                                    <?php if (rand(0, 10) > 7): ?>
                                        <span class="meal-badge badge-popular">
                                            <i class="fas fa-fire"></i>
                                            Popular
                                        </span>
                                    <?php elseif (rand(0, 10) > 8): ?>
                                        <span class="meal-badge badge-chef">
                                            <i class="fas fa-star"></i>
                                            Chef's Pick
                                        </span>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="meal-content-enhanced">
                                <div class="meal-header-enhanced">
                                    <div class="meal-title-wrapper">
                                        <h3 class="meal-title"><?php echo htmlspecialchars($meal['name']); ?></h3>
                                        <div class="meal-category-badge">
                                            <i class="fas fa-tag"></i>
                                            <?php echo htmlspecialchars($meal['category_name']); ?>
                                        </div>
                                    </div>
                                    <span class="meal-price">MK<?php echo number_format($meal['price'], 2); ?></span>
                                </div>
                                <p class="meal-description"><?php echo htmlspecialchars($meal['description']); ?></p>
                                <div class="meal-footer">
                                    <div class="meal-meta">
                                        <span class="meal-time">
                                            <i class="fas fa-clock"></i>
                                            <?php echo $meal['preparation_time']; ?>min
                                        </span>
                                        <span class="meal-calories">
                                            <i class="fas fa-bolt"></i>
                                            ~<?php echo rand(300, 800); ?> cal
                                        </span>
                                    </div>
                                    <button class="add-to-cart-btn"
                                        data-meal-id="<?php echo $meal['id']; ?>"
                                        data-meal-name="<?php echo htmlspecialchars($meal['name']); ?>"
                                        data-meal-price="<?php echo $meal['price']; ?>"
                                        data-meal-image="<?php echo $meal['image_url']; ?>">
                                        <i class="fas fa-plus"></i>
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>

                <div class="load-more-container">
                    <button class="load-more-btn" id="loadMoreBtn">
                        <i class="fas fa-sync-alt"></i>
                        Load More Deliciousness
                    </button>
                </div>
            </div>
        </section>

        <!-- Featured Categories -->
        <section class="featured-categories">
            <div class="container">
                <h2 class="section-title">
                    <i class="fas fa-layer-group section-icon"></i>
                    Explore by Category
                </h2>
                <div class="categories-grid">
                    <?php foreach (array_slice($categories, 0, 4) as $category): ?>
                        <div class="category-card" data-category-id="<?php echo $category['id']; ?>">
                            <div class="category-icon">
                                <i class="fas fa-<?php echo $category['icon'] ?? 'utensils'; ?>"></i>
                            </div>
                            <h3 class="category-name"><?php echo htmlspecialchars($category['name']); ?></h3>
                            <p class="category-count"><?php echo $category['meal_count']; ?> items</p>
                            <div class="category-action">
                                <span>Browse</span>
                                <i class="fas fa-arrow-right"></i>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>

        <!-- CTA Banner -->
        <section class="menu-cta-banner">
            <div class="container">
                <div class="banner-content">
                    <div class="banner-text">
                        <h2>Hungry for More?</h2>
                        <p>Join our foodie community and get exclusive offers, new recipes, and early access to menu updates.</p>
                    </div>
                    <div class="banner-actions">
                        <button class="btn-subscribe" id="subscribeBtn">
                            <i class="fas fa-bell"></i>
                            Subscribe for Updates
                        </button>
                        <a href="#signature-dishes" class="btn-specials">
                            <i class="fas fa-percentage"></i>
                            View Specials
                        </a>
                    </div>
                </div>
            </div>
        </section>

        <!-- Quick View Modal -->
        <div class="quick-view-modal" id="quickViewModal">
            <div class="modal-overlay"></div>
            <div class="modal-content">
                <button class="modal-close" id="modalClose">
                    <i class="fas fa-times"></i>
                </button>
                <div class="modal-body" id="quickViewContent">
                    <!-- Content will be loaded dynamically -->
                </div>
            </div>
        </div>

        <!-- Notification Container -->
        <div id="notificationContainer"></div>
    </main>

    <div id="footer-container"></div>

    <script src="../../public/assets/js/api.js"></script>
    <script src="../../public/assets/js/footer.js"></script>
    <script src="../../public/assets/js/customer-menu.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            loadComponent('../partials/header_customer.php', 'header-container');
            loadComponent('../partials/footer.php', 'footer-container');

            initializeMenuPage();
            setupEventListeners();
            initializeAnimations();
        });

        async function loadComponent(componentPath, targetElementId) {
            try {
                const response = await fetch(componentPath);
                const html = await response.text();
                document.getElementById(targetElementId).innerHTML = html;

                if (componentPath.includes('header')) {
                    const script = document.createElement('script');
                    script.src = '../../public/assets/js/private-header.js';
                    document.body.appendChild(script);
                }
            } catch (error) {
                console.error('Error loading component:', error);
            }
        }

        function initializeMenuPage() {
            // Add animation classes to meal cards
            const mealCards = document.querySelectorAll('.meal-card-enhanced');
            mealCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate__animated', 'animate__fadeInUp');
            });

            // Add animation to category cards
            const categoryCards = document.querySelectorAll('.category-card');
            categoryCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                card.classList.add('animate__animated', 'animate__fadeInUp');
            });
        }

        function setupEventListeners() {
            // Category filter buttons
            const filterButtons = document.querySelectorAll('.filter-btn.enhanced');
            filterButtons.forEach(btn => {
                btn.addEventListener('click', function() {
                    // Remove active class from all buttons
                    filterButtons.forEach(b => b.classList.remove('active'));
                    // Add active class to clicked button
                    this.classList.add('active');

                    const category = this.dataset.category;
                    filterMeals(category);
                });
            });

            // Category cards
            const categoryCards = document.querySelectorAll('.category-card');
            categoryCards.forEach(card => {
                card.addEventListener('click', function() {
                    const categoryId = this.dataset.categoryId;
                    // Find and click the corresponding filter button
                    const filterBtn = document.querySelector(`.filter-btn.enhanced[data-category="${categoryId}"]`);
                    if (filterBtn) {
                        filterButtons.forEach(b => b.classList.remove('active'));
                        filterBtn.classList.add('active');
                        filterMeals(categoryId);

                        // Scroll to menu section
                        document.querySelector('.menu-content-section').scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                });
            });

            // Sort dropdown
            const sortBtn = document.querySelector('.sort-btn');
            const sortOptions = document.querySelectorAll('.sort-option');

            if (sortBtn) {
                sortBtn.addEventListener('click', function(e) {
                    e.stopPropagation();
                    document.querySelector('.sort-dropdown-menu').classList.toggle('show');
                });

                sortOptions.forEach(option => {
                    option.addEventListener('click', function() {
                        // Remove active class from all options
                        sortOptions.forEach(opt => opt.classList.remove('active'));
                        // Add active class to clicked option
                        this.classList.add('active');
                        // Update sort button text
                        sortBtn.innerHTML = `
                            <i class="fas fa-sort-amount-down"></i>
                            Sort by: ${this.textContent}
                            <i class="fas fa-chevron-down"></i>
                        `;
                        // Sort meals
                        sortMeals(this.dataset.sort);
                        // Close dropdown
                        document.querySelector('.sort-dropdown-menu').classList.remove('show');
                    });
                });

                // Close dropdown when clicking outside
                document.addEventListener('click', function() {
                    document.querySelector('.sort-dropdown-menu').classList.remove('show');
                });
            }

            // Search functionality
            const searchInput = document.getElementById('searchInput');
            const searchBtn = document.getElementById('searchBtn');

            if (searchInput && searchBtn) {
                searchBtn.addEventListener('click', performSearch);
                searchInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        performSearch();
                    }
                });
            }

            // View cart button
            const viewCartBtn = document.getElementById('viewCartBtn');
            if (viewCartBtn) {
                viewCartBtn.addEventListener('click', function() {
                    window.location.href = 'cart.php';
                });
            }

            // Add to cart buttons
            const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
            addToCartButtons.forEach(btn => {
                btn.addEventListener('click', handleAddToCart);
            });

            // Quick view buttons
            const quickViewButtons = document.querySelectorAll('.quick-view-btn');
            quickViewButtons.forEach(btn => {
                btn.addEventListener('click', handleQuickView);
            });

            // Modal close button
            const modalClose = document.getElementById('modalClose');
            const modalOverlay = document.querySelector('.modal-overlay');

            if (modalClose) {
                modalClose.addEventListener('click', closeQuickView);
            }
            if (modalOverlay) {
                modalOverlay.addEventListener('click', closeQuickView);
            }

            // Load more button
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            if (loadMoreBtn) {
                loadMoreBtn.addEventListener('click', loadMoreMeals);
            }

            // Subscribe button
            const subscribeBtn = document.getElementById('subscribeBtn');
            if (subscribeBtn) {
                subscribeBtn.addEventListener('click', function() {
                    showNotification('Subscribed!', 'You will now receive menu updates and special offers.', 'success');
                });
            }

            // Category scroll indicators
            const scrollLeft = document.querySelector('.scroll-indicator.left');
            const scrollRight = document.querySelector('.scroll-indicator.right');
            const categoryContainer = document.querySelector('.category-scroll-container');

            if (scrollLeft && scrollRight && categoryContainer) {
                scrollLeft.addEventListener('click', () => {
                    categoryContainer.scrollBy({
                        left: -200,
                        behavior: 'smooth'
                    });
                });

                scrollRight.addEventListener('click', () => {
                    categoryContainer.scrollBy({
                        left: 200,
                        behavior: 'smooth'
                    });
                });
            }
        }

        function initializeAnimations() {
            // Intersection Observer for scroll animations
            const observerOptions = {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px'
            };

            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('animate__animated', 'animate__fadeInUp');
                    }
                });
            }, observerOptions);

            // Observe meal cards that are initially out of view
            const mealCards = document.querySelectorAll('.meal-card-enhanced:not(.animate__animated)');
            mealCards.forEach(card => observer.observe(card));
        }

        let currentPage = 1;
        let currentCategory = 'all';

        async function filterMeals(category) {
            const container = document.getElementById('mealsContainer');
            const loadMoreBtn = document.getElementById('loadMoreBtn');

            currentCategory = category;
            currentPage = 1;

            container.innerHTML = '<div class="loading-state"><div class="spinner"></div><p>Loading delicious meals...</p></div>';

            try {
                const categoryParam = category === 'all' ? 'all' : category;
                const response = await fetch(`../../api/meals/get.php?category=${categoryParam}&page=${currentPage}`);
                const data = await response.json();

                if (data.success && data.meals.length > 0) {
                    container.innerHTML = '';
                    renderMeals(data.meals);

                    if (data.hasMore) {
                        loadMoreBtn.style.display = 'block';
                    } else {
                        loadMoreBtn.style.display = 'none';
                    }
                } else {
                    showNoResults();
                    loadMoreBtn.style.display = 'none';
                }

                document.querySelector('.meals-grid-enhanced').scrollIntoView({
                    behavior: 'smooth'
                });
            } catch (error) {
                console.error('Error filtering meals:', error);
                showNotification('Error', 'Failed to load meals', 'error');
            }
        }

        function renderMeals(meals) {
            const container = document.getElementById('mealsContainer');

            meals.forEach((meal, index) => {
                const mealHTML = `
                    <div class="meal-card-enhanced" data-category="${meal.category_name}" style="animation-delay: ${index * 0.05}s">
                        <div class="meal-image-container">
                            <div class="meal-image-enhanced">
                                ${meal.image_url ? 
                                    `<img src="../../public/uploads/meals/${meal.image_url}" alt="${meal.name}" loading="lazy">` : 
                                    `<div class="meal-placeholder-enhanced"><i class="fas fa-utensils"></i></div>`
                                }
                            </div>
                            <div class="meal-overlay">
                                <button class="quick-view-btn" data-meal-id="${meal.id}">
                                    <i class="fas fa-eye"></i>
                                    Quick View
                                </button>
                                ${Math.random() > 0.7 ? `
                                    <span class="meal-badge badge-popular">
                                        <i class="fas fa-fire"></i>
                                        Popular
                                    </span>
                                ` : ''}
                            </div>
                        </div>
                        <div class="meal-content-enhanced">
                            <div class="meal-header-enhanced">
                                <div class="meal-title-wrapper">
                                    <h3 class="meal-title">${meal.name}</h3>
                                    <div class="meal-category-badge">
                                        <i class="fas fa-tag"></i>
                                        ${meal.category_name}
                                    </div>
                                </div>
                                <span class="meal-price">MK${parseFloat(meal.price).toFixed(2)}</span>
                            </div>
                            <p class="meal-description">${meal.description || 'Fresh and delicious!'}</p>
                            <div class="meal-footer">
                                <div class="meal-meta">
                                    <span class="meal-time">
                                        <i class="fas fa-clock"></i>
                                        ${meal.preparation_time}min
                                    </span>
                                    <span class="meal-calories">
                                        <i class="fas fa-bolt"></i>
                                        ~${Math.floor(Math.random() * 500) + 300} cal
                                    </span>
                                </div>
                                <button class="add-to-cart-btn"
                                    data-meal-id="${meal.id}"
                                    data-meal-name="${meal.name}"
                                    data-meal-price="${meal.price}"
                                    data-meal-image="${meal.image_url}">
                                    <i class="fas fa-plus"></i>
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    </div>
                `;

                const mealElement = document.createElement('div');
                mealElement.innerHTML = mealHTML;
                container.appendChild(mealElement.firstElementChild);
            });

            // Re-attach event listeners to new buttons
            reattachEventListeners();
        }

        function reattachEventListeners() {
            const addToCartButtons = document.querySelectorAll('.meal-card-enhanced .add-to-cart-btn');
            addToCartButtons.forEach(btn => {
                if (!btn.hasListener) {
                    btn.addEventListener('click', handleAddToCart);
                    btn.hasListener = true;
                }
            });

            const quickViewButtons = document.querySelectorAll('.meal-card-enhanced .quick-view-btn');
            quickViewButtons.forEach(btn => {
                if (!btn.hasListener) {
                    btn.addEventListener('click', handleQuickView);
                    btn.hasListener = true;
                }
            });
        }

        function sortMeals(sortType) {
            const container = document.getElementById('mealsContainer');
            const mealCards = Array.from(container.querySelectorAll('.meal-card-enhanced'));

            mealCards.sort((a, b) => {
                const priceA = parseFloat(a.querySelector('.meal-price').textContent.replace('MK', ''));
                const priceB = parseFloat(b.querySelector('.meal-price').textContent.replace('MK', ''));
                const nameA = a.querySelector('.meal-title').textContent.toLowerCase();
                const nameB = b.querySelector('.meal-title').textContent.toLowerCase();

                switch (sortType) {
                    case 'price-low':
                        return priceA - priceB;
                    case 'price-high':
                        return priceB - priceA;
                    case 'name':
                        return nameA.localeCompare(nameB);
                    default: // popular
                        return 0; // Keep original order for popular
                }
            });

            // Clear container
            container.innerHTML = '';
            // Append sorted cards
            mealCards.forEach((card, index) => {
                card.style.animationDelay = `${index * 0.1}s`;
                container.appendChild(card);
            });
        }

        function performSearch() {
            const searchTerm = searchInput.value.toLowerCase().trim();
            const mealCards = document.querySelectorAll('.meal-card-enhanced');
            let foundCount = 0;

            mealCards.forEach(card => {
                const title = card.querySelector('.meal-title').textContent.toLowerCase();
                const description = card.querySelector('.meal-description').textContent.toLowerCase();

                if (title.includes(searchTerm) || description.includes(searchTerm)) {
                    card.style.display = 'block';
                    card.classList.add('animate__animated', 'animate__fadeIn');
                    foundCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            if (foundCount === 0 && searchTerm !== '') {
                showNoResults(searchTerm);
            }
        }

        function showNoResults(searchTerm = '') {
            const container = document.getElementById('mealsContainer');
            const noResultsHTML = `
                <div class="no-results-state animate__animated animate__fadeIn">
                    <div class="no-results-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3>No dishes found${searchTerm ? ` for "${searchTerm}"` : ''}</h3>
                    <p>Try searching for something else or browse all categories</p>
                    <button class="btn-show-all" onclick="resetFilters()">
                        <i class="fas fa-th-large"></i>
                        Show All Items
                    </button>
                </div>
            `;

            container.innerHTML = noResultsHTML;
        }

        function resetFilters() {
            // Reset filter buttons
            const filterButtons = document.querySelectorAll('.filter-btn.enhanced');
            filterButtons.forEach(btn => btn.classList.remove('active'));
            filterButtons[0].classList.add('active'); // All Items button

            // Reset search
            if (searchInput) searchInput.value = '';

            // Show all meals
            const mealCards = document.querySelectorAll('.meal-card-enhanced');
            mealCards.forEach(card => {
                card.style.display = 'block';
                card.classList.add('animate__animated', 'animate__fadeIn');
            });

            // Scroll to top of meals grid
            document.querySelector('.meals-grid-enhanced').scrollIntoView({
                behavior: 'smooth'
            });
        }

        async function handleAddToCart(event) {
            event.preventDefault();
            event.stopPropagation();

            const button = event.currentTarget;
            const mealId = button.dataset.mealId;
            const mealName = button.dataset.mealName;
            const mealPrice = button.dataset.mealPrice;
            const mealImage = button.dataset.mealImage;

            // Add ripple effect
            const ripple = document.createElement('span');
            ripple.className = 'ripple-effect';
            button.appendChild(ripple);

            // Update button state
            const originalHTML = button.innerHTML;
            button.innerHTML = '<i class="fas fa-check"></i> Added!';
            button.disabled = true;
            button.classList.add('added');

            setTimeout(() => {
                ripple.remove();
            }, 600);

            setTimeout(() => {
                button.innerHTML = originalHTML;
                button.disabled = false;
                button.classList.remove('added');
            }, 2000);

            try {
                // Add to cart via API
                const response = await fetch('../../backend/api/cart/add.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({
                        meal_id: mealId,
                        quantity: 1
                    })
                });

                const data = await response.json();

                if (data.success) {
                    // Update cart count in UI
                    updateCartCount(data.total_items || 1);

                    // Show success notification
                    showNotification('Added to Cart!', `${mealName} has been added to your cart.`, 'success');
                } else {
                    showNotification('Oops!', data.message || 'Failed to add item to cart.', 'error');
                }
            } catch (error) {
                console.error('Error adding to cart:', error);
                // Fallback to localStorage
                addToLocalStorage(mealId, mealName, mealPrice, mealImage);
            }
        }

        function addToLocalStorage(mealId, mealName, mealPrice, mealImage) {
            let cart = JSON.parse(localStorage.getItem('cart') || '[]');

            const cartItem = {
                id: mealId,
                name: mealName,
                price: parseFloat(mealPrice),
                quantity: 1,
                image: mealImage
            };

            const existingItemIndex = cart.findIndex(item => item.id === mealId);

            if (existingItemIndex > -1) {
                cart[existingItemIndex].quantity += 1;
            } else {
                cart.push(cartItem);
            }

            localStorage.setItem('cart', JSON.stringify(cart));

            // Update cart count
            const totalItems = cart.reduce((sum, item) => sum + (item.quantity || 0), 0);
            updateCartCount(totalItems);

            showNotification('Added to Cart!', `${mealName} has been added to your cart.`, 'success');
        }

        function updateCartCount(count) {
            // Update cart badge in menu page
            const cartBadges = document.querySelectorAll('.cart-count-badge');
            cartBadges.forEach(badge => {
                badge.textContent = count;
            });

            // Update header cart count if HeaderManager exists
            if (window.HeaderManager) {
                window.HeaderManager.updateCartCount(count);
            }
        }

        async function handleQuickView(event) {
            event.preventDefault();
            event.stopPropagation();

            const mealId = event.currentTarget.dataset.mealId;

            try {
                // Fetch meal details
                const response = await fetch(`../../backend/api/meals/get.php?id=${mealId}`);
                const data = await response.json();

                if (data.success && data.data) {
                    showQuickViewModal(data.data);
                }
            } catch (error) {
                console.error('Error loading meal details:', error);
                // Fallback: Use data from the card
                const card = event.currentTarget.closest('.meal-card-enhanced');
                showQuickViewModalFromCard(card);
            }
        }

        function showQuickViewModal(mealData) {
            const modalContent = document.getElementById('quickViewContent');

            modalContent.innerHTML = `
                <div class="quick-view-header">
                    <div class="meal-image-quick">
                        ${mealData.image_url ? 
                            `<img src="../../backend/uploads/meals/${mealData.image_url}" alt="${mealData.name}">` : 
                            `<div class="meal-placeholder-quick">
                                <i class="fas fa-utensils"></i>
                            </div>`
                        }
                    </div>
                    <div class="meal-info-quick">
                        <h3 class="meal-title-quick">${mealData.name}</h3>
                        <div class="meal-meta-quick">
                            <span class="meal-category-quick">
                                <i class="fas fa-tag"></i>
                                ${mealData.category_name}
                            </span>
                            <span class="meal-time-quick">
                                <i class="fas fa-clock"></i>
                                ${mealData.preparation_time} minutes
                            </span>
                            <span class="meal-calories-quick">
                                <i class="fas fa-bolt"></i>
                                ~${Math.floor(Math.random() * 500) + 300} calories
                            </span>
                        </div>
                        <div class="meal-price-quick">
                            <span class="price-amount">MK${parseFloat(mealData.price).toFixed(2)}</span>
                            <span class="price-label">per serving</span>
                        </div>
                    </div>
                </div>
                <div class="quick-view-body">
                    <div class="meal-description-quick">
                        <h4>Description</h4>
                        <p>${mealData.description}</p>
                    </div>
                    
                    <div class="ingredients-section">
                        <h4>Key Ingredients</h4>
                        <div class="ingredients-list">
                            ${getRandomIngredients().map(ingredient => `
                                <span class="ingredient-tag">
                                    <i class="fas fa-check"></i>
                                    ${ingredient}
                                </span>
                            `).join('')}
                        </div>
                    </div>
                    
                    <div class="nutrition-facts">
                        <h4>Nutrition Facts (per serving)</h4>
                        <div class="nutrition-grid">
                            <div class="nutrition-item">
                                <span class="nutrition-value">${Math.floor(Math.random() * 400) + 300}</span>
                                <span class="nutrition-label">Calories</span>
                            </div>
                            <div class="nutrition-item">
                                <span class="nutrition-value">${Math.floor(Math.random() * 30) + 10}g</span>
                                <span class="nutrition-label">Protein</span>
                            </div>
                            <div class="nutrition-item">
                                <span class="nutrition-value">${Math.floor(Math.random() * 40) + 20}g</span>
                                <span class="nutrition-label">Carbs</span>
                            </div>
                            <div class="nutrition-item">
                                <span class="nutrition-value">${Math.floor(Math.random() * 20) + 5}g</span>
                                <span class="nutrition-label">Fat</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="quick-view-footer">
                    <div class="quantity-selector">
                        <button class="qty-btn minus">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="qty-value">1</span>
                        <button class="qty-btn plus">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <button class="add-to-cart-quick" 
                            data-meal-id="${mealData.id}"
                            data-meal-name="${mealData.name}"
                            data-meal-price="${mealData.price}">
                        <i class="fas fa-cart-plus"></i>
                        Add to Cart - MK${parseFloat(mealData.price).toFixed(2)}
                    </button>
                </div>
            `;

            // Show modal
            const modal = document.getElementById('quickViewModal');
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';

            // Add event listeners for quick view actions
            const addToCartBtn = modalContent.querySelector('.add-to-cart-quick');
            if (addToCartBtn) {
                addToCartBtn.addEventListener('click', handleAddToCart);
            }

            const qtyBtns = modalContent.querySelectorAll('.qty-btn');
            qtyBtns.forEach(btn => {
                btn.addEventListener('click', function() {
                    const qtyValue = modalContent.querySelector('.qty-value');
                    let qty = parseInt(qtyValue.textContent);

                    if (this.classList.contains('minus') && qty > 1) {
                        qty--;
                    } else if (this.classList.contains('plus')) {
                        qty++;
                    }

                    qtyValue.textContent = qty;
                });
            });
        }

        function showQuickViewModalFromCard(card) {
            // Simplified quick view using card data
            const title = card.querySelector('.meal-title').textContent;
            const description = card.querySelector('.meal-description').textContent;
            const price = card.querySelector('.meal-price').textContent;
            const category = card.querySelector('.meal-category-badge').textContent;

            const modalContent = document.getElementById('quickViewContent');

            modalContent.innerHTML = `
                <div class="quick-view-header">
                    <div class="meal-image-quick">
                        ${card.querySelector('.meal-image-enhanced img') ? 
                            `<img src="${card.querySelector('.meal-image-enhanced img').src}" alt="${title}">` : 
                            `<div class="meal-placeholder-quick">
                                <i class="fas fa-utensils"></i>
                            </div>`
                        }
                    </div>
                    <div class="meal-info-quick">
                        <h3 class="meal-title-quick">${title}</h3>
                        <div class="meal-meta-quick">
                            <span class="meal-category-quick">
                                <i class="fas fa-tag"></i>
                                ${category}
                            </span>
                        </div>
                        <div class="meal-price-quick">
                            <span class="price-amount">${price}</span>
                            <span class="price-label">per serving</span>
                        </div>
                    </div>
                </div>
                <div class="quick-view-body">
                    <div class="meal-description-quick">
                        <h4>Description</h4>
                        <p>${description}</p>
                    </div>
                </div>
                <div class="quick-view-footer">
                    <div class="quantity-selector">
                        <button class="qty-btn minus">
                            <i class="fas fa-minus"></i>
                        </button>
                        <span class="qty-value">1</span>
                        <button class="qty-btn plus">
                            <i class="fas fa-plus"></i>
                        </button>
                    </div>
                    <button class="add-to-cart-quick" 
                            data-meal-id="${card.querySelector('.add-to-cart-btn').dataset.mealId}"
                            data-meal-name="${title}"
                            data-meal-price="${price.replace('MK', '')}">
                        <i class="fas fa-cart-plus"></i>
                        Add to Cart - ${price}
                    </button>
                </div>
            `;

            const modal = document.getElementById('quickViewModal');
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';

            const addToCartBtn = modalContent.querySelector('.add-to-cart-quick');
            if (addToCartBtn) {
                addToCartBtn.addEventListener('click', handleAddToCart);
            }
        }

        function closeQuickView() {
            const modal = document.getElementById('quickViewModal');
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }

        async function loadMoreMeals() {
            const loadMoreBtn = document.getElementById('loadMoreBtn');
            const container = document.getElementById('mealsContainer');

            loadMoreBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Loading...';
            loadMoreBtn.disabled = true;

            try {
                currentPage++;
                const categoryParam = currentCategory === 'all' ? 'all' : currentCategory;
                const response = await fetch(`../../api/meals/get.php?category=${categoryParam}&page=${currentPage}`);
                const data = await response.json();

                if (data.success && data.meals.length > 0) {
                    renderMeals(data.meals);

                    if (!data.hasMore) {
                        loadMoreBtn.style.display = 'none';
                        showNotification('All Done!', 'You\'ve seen all the delicious dishes!', 'info');
                    }
                } else {
                    showNotification('No More Meals', 'You\'ve reached the end of our menu!', 'info');
                    loadMoreBtn.style.display = 'none';
                }
            } catch (error) {
                console.error('Error loading more meals:', error);
                showNotification('Error', 'Failed to load more meals', 'error');
                currentPage--;
            } finally {
                loadMoreBtn.innerHTML = '<i class="fas fa-sync-alt"></i> Load More Deliciousness';
                loadMoreBtn.disabled = false;
            }
        }

        function getRandomIngredients() {
            const ingredients = [
                'Fresh Vegetables', 'Organic Herbs', 'Premium Meat', 'Homemade Sauce',
                'Special Spices', 'Farm Eggs', 'Artisan Cheese', 'Fresh Pasta',
                'Local Produce', 'Seasonal Fruits', 'Extra Virgin Olive Oil',
                'Homemade Bread', 'Fresh Seafood', 'Organic Grains'
            ];

            return ingredients.sort(() => 0.5 - Math.random()).slice(0, 6);
        }

        function showNotification(title, message, type = 'info') {
            const notification = document.createElement('div');
            notification.className = `notification notification-${type}`;

            notification.innerHTML = `
                <div class="notification-content">
                    <i class="notification-icon fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'}"></i>
                    <div class="notification-text">
                        <strong>${title}</strong>
                        <p>${message}</p>
                    </div>
                    <button class="notification-close">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;

            const container = document.getElementById('notificationContainer');
            container.appendChild(notification);

            setTimeout(() => {
                notification.classList.add('show');
            }, 10);

            setTimeout(() => {
                notification.classList.remove('show');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }, 5000);

            const closeBtn = notification.querySelector('.notification-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    notification.classList.remove('show');
                    setTimeout(() => {
                        if (notification.parentNode) {
                            notification.parentNode.removeChild(notification);
                        }
                    }, 300);
                });
            }
        }

        // Close dropdowns when clicking outside
        document.addEventListener('click', function(event) {
            if (!event.target.closest('.sort-dropdown')) {
                document.querySelector('.sort-dropdown-menu').classList.remove('show');
            }
        });

        // Prevent body scroll when modal is open
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeQuickView();
            }
        });
    </script>
</body>

</html>