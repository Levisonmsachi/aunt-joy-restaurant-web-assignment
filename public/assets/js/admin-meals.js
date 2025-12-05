//  Modern Admin Meals Management
class AdminMealsManager {
    constructor() {
        this.table = document.querySelector('.adm-mls-table');
        this.deleteButtons = document.querySelectorAll('.adm-mls-btn--delete');
        this.searchInput = null;
        this.filters = {};
        this.currentFilter = 'all';
        
        this.init();
    }
    
    init() {
        this.setupEventListeners();
        this.setupSearch();
        this.setupFilters();
        this.enhanceTable();
        this.setupKeyboardShortcuts();
        this.setupResponsiveTable();
        this.updateDateTime();
        this.createParticles();
        
        // Update time every minute
        setInterval(() => this.updateDateTime(), 60000);
    }
    
    setupEventListeners() {
        // Delete buttons
        this.deleteButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                const mealId = e.currentTarget.dataset.id;
                this.deleteMeal(mealId, e.currentTarget);
            });
        });
        
        // Edit buttons hover effect
        const editButtons = document.querySelectorAll('.adm-mls-btn--edit');
        editButtons.forEach(btn => {
            btn.addEventListener('mouseenter', () => {
                btn.style.transform = 'rotate(-5deg)';
            });
            btn.addEventListener('mouseleave', () => {
                btn.style.transform = '';
            });
        });
        
        // Row hover effects
        if (this.table) {
            const rows = this.table.querySelectorAll('tbody tr');
            rows.forEach((row, index) => {
                // Add staggered animation delay
                row.style.animationDelay = `${index * 0.05}s`;
                
                // Add click effect
                row.addEventListener('click', (e) => {
                    if (!e.target.closest('.adm-mls-btn')) {
                        this.highlightRow(row);
                    }
                });
                
                // Add data labels for responsive
                this.addDataLabels(row);
            });
        }
        
        // Close modal on outside click
        const modal = document.getElementById('admMlsModal');
        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.hideModal();
                }
            });
        }
        
        // Listen for sidebar toggle
        document.addEventListener('admSidebarToggle', (e) => {
            const main = document.querySelector('.adm-mls-main');
            if (e.detail.collapsed) {
                main.style.marginLeft = '80px';
                main.style.maxWidth = 'calc(100vw - 80px)';
            } else {
                main.style.marginLeft = '280px';
                main.style.maxWidth = 'calc(100vw - 280px)';
            }
        });
    }
    
    setupSearch() {
        // Create search input if it doesn't exist
        const cardActions = document.querySelector('.adm-mls-card__actions');
        if (cardActions && !this.searchInput) {
            const searchContainer = document.createElement('div');
            searchContainer.className = 'adm-mls-search';
            searchContainer.innerHTML = `
                <div class="adm-mls-search__container">
                    <i class="fas fa-search"></i>
                    <input type="text" class="adm-mls-search__input" placeholder="Search meals...">
                </div>
            `;
            cardActions.prepend(searchContainer);
            
            this.searchInput = searchContainer.querySelector('.adm-mls-search__input');
            
            // Add search functionality with debounce
            let searchTimeout;
            this.searchInput.addEventListener('input', (e) => {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.performSearch(e.target.value);
                }, 300);
            });
        }
    }
    
    setupFilters() {
        // Create filter buttons
        const filterContainer = document.createElement('div');
        filterContainer.className = 'adm-mls-filters';
        filterContainer.innerHTML = `
            <div class="adm-mls-filters__container">
                <button class="adm-mls-filter-btn active" data-filter="all">All</button>
                <button class="adm-mls-filter-btn" data-filter="available">Available</button>
                <button class="adm-mls-filter-btn" data-filter="featured">Featured</button>
                <button class="adm-mls-filter-btn" data-filter="unavailable">Unavailable</button>
            </div>
        `;
        
        const cardActions = document.querySelector('.adm-mls-card__actions');
        if (cardActions) {
            cardActions.appendChild(filterContainer);
            
            // Add filter functionality
            const filterButtons = filterContainer.querySelectorAll('.adm-mls-filter-btn');
            filterButtons.forEach(btn => {
                btn.addEventListener('click', (e) => {
                    filterButtons.forEach(b => b.classList.remove('active'));
                    e.currentTarget.classList.add('active');
                    this.currentFilter = e.currentTarget.dataset.filter;
                    this.applyFilter(this.currentFilter);
                });
            });
        }
    }
    
    enhanceTable() {
        if (!this.table) return;
        
        // Add row numbers
        const rows = this.table.querySelectorAll('tbody tr');
        rows.forEach((row, index) => {
            const firstCell = row.querySelector('td:first-child');
            if (firstCell) {
                const numberSpan = document.createElement('span');
                numberSpan.className = 'adm-mls-row-number';
                numberSpan.textContent = (index + 1).toString().padStart(2, '0');
                numberSpan.style.cssText = `
                    display: inline-flex;
                    align-items: center;
                    justify-content: center;
                    width: 24px;
                    height: 24px;
                    background: var(--neutral-100);
                    border-radius: var(--radius-full);
                    font-size: 0.75rem;
                    font-weight: var(--font-weight-bold);
                    color: var(--neutral-600);
                    margin-right: var(--space-3);
                `;
                firstCell.insertBefore(numberSpan, firstCell.firstChild);
            }
        });
    }
    
    addDataLabels(row) {
        if (window.innerWidth > 768) return;
        
        const cells = row.querySelectorAll('td');
        const headers = ['#', 'Meal Details', 'Category', 'Price', 'Status', 'Featured', 'Created', 'Actions'];
        
        cells.forEach((cell, index) => {
            if (index < headers.length - 1) { // Skip actions column
                cell.setAttribute('data-label', headers[index]);
            }
        });
    }
    
    setupResponsiveTable() {
        window.addEventListener('resize', () => {
            if (window.innerWidth <= 768) {
                const rows = document.querySelectorAll('.adm-mls-table tbody tr');
                rows.forEach(row => this.addDataLabels(row));
            } else {
                const cells = document.querySelectorAll('.adm-mls-table td');
                cells.forEach(cell => {
                    cell.removeAttribute('data-label');
                });
            }
        });
    }
    
    setupKeyboardShortcuts() {
        document.addEventListener('keydown', (e) => {
            // Ctrl/Cmd + F to focus search
            if ((e.ctrlKey || e.metaKey) && e.key === 'f') {
                e.preventDefault();
                if (this.searchInput) {
                    this.searchInput.focus();
                }
            }
            
            // Escape to close modal
            if (e.key === 'Escape') {
                this.hideModal();
            }
            
            // Ctrl/Cmd + N to add new meal
            if ((e.ctrlKey || e.metaKey) && e.key === 'n') {
                e.preventDefault();
                window.location.href = 'add-meal.php';
            }
        });
    }
    
    updateDateTime() {
        const dateElement = document.getElementById('admMlsDate');
        if (!dateElement) return;
        
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            hour12: true
        };
        const today = new Date();
        dateElement.textContent = today.toLocaleDateString('en-US', options);
    }
    
    createParticles() {
        const container = document.getElementById('admMlsParticles');
        if (!container) return;
        
        const particleCount = 15;
        
        for (let i = 0; i < particleCount; i++) {
            const particle = document.createElement('div');
            particle.classList.add('adm-particle');
            
            // Random size between 2px and 8px
            const size = Math.random() * 6 + 2;
            particle.style.width = `${size}px`;
            particle.style.height = `${size}px`;
            
            // Random position
            particle.style.left = `${Math.random() * 100}%`;
            particle.style.top = `${Math.random() * 100}%`;
            
            // Random color from primary palette
            const colors = ['#ff9800', '#ffb300', '#ffc107', '#ffd54f', '#fff176'];
            particle.style.background = colors[Math.floor(Math.random() * colors.length)];
            
            // Random animation
            particle.style.animation = `adm-mls-particle-float ${Math.random() * 20 + 10}s infinite linear`;
            particle.style.animationDelay = `${Math.random() * 20}s`;
            
            // Random opacity
            particle.style.opacity = `${Math.random() * 0.3 + 0.1}`;
            
            container.appendChild(particle);
        }
        
        // Add particle animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes adm-mls-particle-float {
                0% {
                    transform: translateY(100vh) rotate(0deg);
                    opacity: 0;
                }
                10% {
                    opacity: 0.3;
                }
                90% {
                    opacity: 0.3;
                }
                100% {
                    transform: translateY(-100px) rotate(360deg);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
    
    performSearch(query) {
        if (!this.table) return;
        
        const rows = this.table.querySelectorAll('tbody tr');
        const searchTerm = query.toLowerCase().trim();
        
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            const shouldShow = searchTerm === '' || text.includes(searchTerm);
            row.style.display = shouldShow ? '' : 'none';
            
            if (shouldShow) {
                row.style.animation = 'adm-mls-row-appear 0.3s ease-out';
            }
        });
        
        // Apply current filter after search
        if (this.currentFilter !== 'all') {
            this.applyFilter(this.currentFilter);
        }
    }
    
    applyFilter(filter) {
        if (!this.table) return;
        
        const rows = this.table.querySelectorAll('tbody tr');
        const searchTerm = this.searchInput ? this.searchInput.value.toLowerCase().trim() : '';
        
        rows.forEach(row => {
            if (row.style.display === 'none') return;
            
            let shouldShow = true;
            
            if (searchTerm !== '') {
                const text = row.textContent.toLowerCase();
                if (!text.includes(searchTerm)) {
                    row.style.display = 'none';
                    return;
                }
            }
            
            switch (filter) {
                case 'all':
                    shouldShow = true;
                    break;
                    
                case 'available':
                    const availableBadge = row.querySelector('.adm-mls-badge--active');
                    shouldShow = availableBadge !== null;
                    break;
                    
                case 'featured':
                    const featuredBadge = row.querySelector('.adm-mls-badge--featured');
                    shouldShow = featuredBadge !== null;
                    break;
                    
                case 'unavailable':
                    const unavailableBadge = row.querySelector('.adm-mls-badge--inactive');
                    const notFeaturedBadge = !row.querySelector('.adm-mls-badge--featured');
                    shouldShow = unavailableBadge !== null && notFeaturedBadge;
                    break;
            }
            
            row.style.display = shouldShow ? '' : 'none';
            
            if (shouldShow) {
                row.style.animation = 'adm-mls-row-appear 0.3s ease-out';
            }
        });
    }
    
    highlightRow(row) {
        // Remove previous highlights
        const previousHighlight = document.querySelector('.adm-mls-row-highlight');
        if (previousHighlight) {
            previousHighlight.classList.remove('adm-mls-row-highlight');
        }
        
        // Add highlight to current row
        row.classList.add('adm-mls-row-highlight');
        
        // Add highlight style
        const highlightStyle = document.querySelector('#adm-mls-highlight-style');
        if (!highlightStyle) {
            const style = document.createElement('style');
            style.id = 'adm-mls-highlight-style';
            style.textContent = `
                .adm-mls-row-highlight {
                    background: linear-gradient(135deg, rgba(255, 152, 0, 0.1), rgba(255, 193, 7, 0.05)) !important;
                    position: relative;
                }
                
                .adm-mls-row-highlight::before {
                    content: '';
                    position: absolute;
                    left: 0;
                    top: 0;
                    bottom: 0;
                    width: 4px;
                    background: linear-gradient(to bottom, var(--primary-500), var(--accent-500));
                    border-radius: 2px;
                }
            `;
            document.head.appendChild(style);
        }
        
        // Remove highlight after 3 seconds
        setTimeout(() => {
            row.classList.remove('adm-mls-row-highlight');
        }, 3000);
    }
    
    deleteMeal(mealId, button) {
        // Create confirmation modal
        this.showDeleteModal(mealId, button);
    }
    
    showDeleteModal(mealId, button) {
        const modal = document.getElementById('admMlsModal');
        const modalContent = document.getElementById('admMlsModalContent');
        
        if (!modal || !modalContent) return;
        
        modalContent.innerHTML = `
            <div class="adm-mls-modal__icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h3 class="adm-mls-modal__title">Delete Meal</h3>
            <p class="adm-mls-modal__message">
                Are you sure you want to delete this meal? This action cannot be undone.
                All associated data will be permanently removed from the system.
            </p>
            <div class="adm-mls-modal__actions">
                <button class="adm-mls-modal__btn adm-mls-modal__btn--cancel" id="admMlsCancelBtn">
                    Cancel
                </button>
                <button class="adm-mls-modal__btn adm-mls-modal__btn--confirm" id="admMlsConfirmBtn">
                    Delete Meal
                </button>
            </div>
        `;
        
        modal.classList.add('adm-mls-modal--visible');
        
        // Add event listeners to modal buttons
        const cancelBtn = document.getElementById('admMlsCancelBtn');
        const confirmBtn = document.getElementById('admMlsConfirmBtn');
        
        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => this.hideModal());
        }
        
        if (confirmBtn) {
            confirmBtn.addEventListener('click', () => {
                this.confirmDeleteMeal(mealId, button);
                this.hideModal();
            });
        }
    }
    
    confirmDeleteMeal(mealId, button) {
        this.showLoading();
        
        fetch(`/aunt-joy-restaurant/api/meals/delete.php?id=${mealId}`, {
            method: 'DELETE',
            headers: {
                'Content-Type': 'application/json'
            }
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            this.hideLoading();
            
            if (data.success) {
                // Show success message
                this.showSuccessMessage('Meal deleted successfully!');
                
                // Remove row from table with animation
                const row = button.closest('tr');
                if (row) {
                    row.style.opacity = '0';
                    row.style.transform = 'translateX(-100%)';
                    setTimeout(() => {
                        row.remove();
                        
                        // Update row numbers
                        this.updateRowNumbers();
                        
                        // Update stats
                        this.updateStats();
                    }, 300);
                }
            } else {
                this.showErrorMessage(data.message || 'Error deleting meal');
            }
        })
        .catch(error => {
            this.hideLoading();
            console.error('Error:', error);
            this.showErrorMessage('Network error. Please try again.');
        });
    }
    
    viewMealDetails(mealId) {
        this.showLoading();
        
        fetch(`/aunt-joy-restaurant/api/meals/get.php?id=${mealId}`)
            .then(response => response.json())
            .then(data => {
                this.hideLoading();
                
                if (data.success) {
                    this.showMealDetailsModal(data.meal);
                } else {
                    this.showErrorMessage('Failed to load meal details');
                }
            })
            .catch(error => {
                this.hideLoading();
                console.error('Error:', error);
                this.showErrorMessage('Network error. Please try again.');
            });
    }
    
    showMealDetailsModal(meal) {
        const modal = document.getElementById('admMlsModal');
        const modalContent = document.getElementById('admMlsModalContent');
        
        if (!modal || !modalContent) return;
        
        modalContent.innerHTML = `
            <div class="adm-mls-modal__header">
                <h3 class="adm-mls-modal__title">${meal.name}</h3>
                <button class="adm-mls-modal__close" onclick="adminMealsManager.hideModal()">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="adm-mls-modal__body">
                ${meal.image_url ? `
                <div class="adm-mls-modal__image">
                    <img src="${meal.image_url}" alt="${meal.name}">
                </div>
                ` : ''}
                <div class="adm-mls-modal__details">
                    <div class="adm-mls-modal__detail-row">
                        <span class="adm-mls-modal__label">Description:</span>
                        <span class="adm-mls-modal__value">${meal.description}</span>
                    </div>
                    <div class="adm-mls-modal__detail-row">
                        <span class="adm-mls-modal__label">Price:</span>
                        <span class="adm-mls-modal__value">MK ${parseFloat(meal.price).toFixed(2)}</span>
                    </div>
                    <div class="adm-mls-modal__detail-row">
                        <span class="adm-mls-modal__label">Category:</span>
                        <span class="adm-mls-modal__value">${meal.category_name || 'Uncategorized'}</span>
                    </div>
                    <div class="adm-mls-modal__detail-row">
                        <span class="adm-mls-modal__label">Status:</span>
                        <span class="adm-mls-badge ${meal.is_available ? 'adm-mls-badge--active' : 'adm-mls-badge--inactive'}">
                            ${meal.is_available ? 'Available' : 'Unavailable'}
                        </span>
                    </div>
                    <div class="adm-mls-modal__detail-row">
                        <span class="adm-mls-modal__label">Featured:</span>
                        <span class="adm-mls-badge ${meal.is_featured ? 'adm-mls-badge--featured' : 'adm-mls-badge--inactive'}">
                            ${meal.is_featured ? 'Featured' : 'Regular'}
                        </span>
                    </div>
                    <div class="adm-mls-modal__detail-row">
                        <span class="adm-mls-modal__label">Created:</span>
                        <span class="adm-mls-modal__value">${new Date(meal.created_at).toLocaleDateString()}</span>
                    </div>
                </div>
            </div>
            <div class="adm-mls-modal__footer">
                <a href="edit-meal.php?id=${meal.id}" class="adm-mls-btn adm-mls-btn--primary">
                    <i class="fas fa-edit"></i>
                    Edit Meal
                </a>
            </div>
        `;
        
        modal.classList.add('adm-mls-modal--visible');
        
        // Add modal styles
        const modalStyle = document.createElement('style');
        modalStyle.textContent = `
            .adm-mls-modal__header {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: var(--space-4);
                padding-bottom: var(--space-3);
                border-bottom: 1px solid var(--neutral-200);
            }
            
            .adm-mls-modal__close {
                background: transparent;
                border: none;
                font-size: 1.25rem;
                color: var(--neutral-500);
                cursor: pointer;
                transition: color var(--transition-fast);
                width: 36px;
                height: 36px;
                display: flex;
                align-items: center;
                justify-content: center;
                border-radius: var(--radius-full);
            }
            
            .adm-mls-modal__close:hover {
                color: var(--error-500);
                background: var(--error-50);
            }
            
            .adm-mls-modal__body {
                margin-bottom: var(--space-6);
            }
            
            .adm-mls-modal__image {
                width: 100%;
                height: 200px;
                border-radius: var(--radius-lg);
                overflow: hidden;
                margin-bottom: var(--space-4);
            }
            
            .adm-mls-modal__image img {
                width: 100%;
                height: 100%;
                object-fit: cover;
            }
            
            .adm-mls-modal__details {
                display: flex;
                flex-direction: column;
                gap: var(--space-3);
            }
            
            .adm-mls-modal__detail-row {
                display: flex;
                align-items: center;
                justify-content: space-between;
                padding: var(--space-2) 0;
                border-bottom: 1px solid var(--neutral-100);
            }
            
            .adm-mls-modal__label {
                font-weight: var(--font-weight-medium);
                color: var(--neutral-700);
                font-size: 0.875rem;
            }
            
            .adm-mls-modal__value {
                color: var(--neutral-900);
                font-weight: var(--font-weight-medium);
                text-align: right;
                flex: 1;
                margin-left: var(--space-4);
            }
            
            .adm-mls-modal__footer {
                display: flex;
                justify-content: flex-end;
                padding-top: var(--space-4);
                border-top: 1px solid var(--neutral-200);
            }
        `;
        document.head.appendChild(modalStyle);
    }
    
    showSuccessMessage(message) {
        this.showMessage(message, 'success');
    }
    
    showErrorMessage(message) {
        this.showMessage(message, 'error');
    }
    
    showMessage(message, type) {
        const messageDiv = document.createElement('div');
        messageDiv.className = `adm-mls-message adm-mls-message--${type}`;
        messageDiv.innerHTML = `
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'exclamation-circle'}"></i>
            <span>${message}</span>
        `;
        
        document.body.appendChild(messageDiv);
        
        // Add message styles
        const messageStyle = document.createElement('style');
        messageStyle.textContent = `
            .adm-mls-message {
                position: fixed;
                top: 20px;
                right: 20px;
                padding: var(--space-4) var(--space-6);
                border-radius: var(--radius-lg);
                display: flex;
                align-items: center;
                gap: var(--space-3);
                box-shadow: var(--shadow-xl);
                z-index: 10000;
                animation: adm-mls-message-slide 0.3s ease-out;
                max-width: 400px;
            }
            
            .adm-mls-message--success {
                background: var(--success-50);
                color: var(--success-700);
                border: 2px solid var(--success-100);
            }
            
            .adm-mls-message--error {
                background: var(--error-50);
                color: var(--error-700);
                border: 2px solid var(--error-100);
            }
            
            @keyframes adm-mls-message-slide {
                from {
                    transform: translateX(100%);
                    opacity: 0;
                }
                to {
                    transform: translateX(0);
                    opacity: 1;
                }
            }
        `;
        document.head.appendChild(messageStyle);
        
        // Remove message after 3 seconds
        setTimeout(() => {
            messageDiv.style.animation = 'adm-mls-message-slide 0.3s ease-out reverse';
            setTimeout(() => messageDiv.remove(), 300);
        }, 3000);
    }
    
    showLoading() {
        const loading = document.getElementById('admMlsLoading');
        if (loading) {
            loading.classList.add('adm-mls-loading--visible');
        }
    }
    
    hideLoading() {
        const loading = document.getElementById('admMlsLoading');
        if (loading) {
            loading.classList.remove('adm-mls-loading--visible');
        }
    }
    
    hideModal() {
        const modal = document.getElementById('admMlsModal');
        if (modal) {
            modal.classList.remove('adm-mls-modal--visible');
        }
    }
    
    updateRowNumbers() {
        const rows = document.querySelectorAll('.adm-mls-table tbody tr');
        rows.forEach((row, index) => {
            const numberSpan = row.querySelector('.adm-mls-row-number');
            if (numberSpan) {
                numberSpan.textContent = (index + 1).toString().padStart(2, '0');
            }
        });
    }
    
    updateStats() {
        const totalMeals = document.querySelectorAll('.adm-mls-table tbody tr:not([style*="display: none"])').length;
        const statNumber = document.querySelector('.adm-mls-stat-card__number');
        if (statNumber) {
            // Add animation
            statNumber.style.transform = 'scale(1.1)';
            setTimeout(() => {
                statNumber.textContent = totalMeals.toLocaleString();
                statNumber.style.transform = 'scale(1)';
            }, 150);
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.adminMealsManager = new AdminMealsManager();
    
    // Global function for inline onclick handlers
    window.viewMealDetails = function(mealId) {
        if (window.adminMealsManager) {
            window.adminMealsManager.viewMealDetails(mealId);
        }
    };
});