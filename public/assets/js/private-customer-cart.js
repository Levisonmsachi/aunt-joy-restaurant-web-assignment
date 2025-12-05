// Enhanced Cart Manager - Google Material Design
class CartManager {
    constructor() {
        this.cart = JSON.parse(localStorage.getItem('cart') || '[]');
        this.couponCode = localStorage.getItem('couponCode') || null;
        this.discount = 0;
        this.lastCouponNotificationTime = 0;
        this.pendingDeleteIndex = null;
        this.init();
    }

    init() {
        this.renderCart();
        this.calculateTotals();
        this.setupEventListeners();
        this.updateCartBadge();
    }

    renderCart() {
        const container = document.getElementById('cartItemsDisplay');
        if (!container) return;

        if (this.cart.length === 0) {
            this.displayEmptyCart();
            return;
        }

        container.innerHTML = `
            <div class="cart-items-list-enhanced">
                ${this.cart.map((item, index) => this.renderCartItem(item, index)).join('')}
            </div>
        `;

        this.setupCartItemListeners();
    }

    renderCartItem(item, index) {
        return `
            <div class="cart-item-enhanced animate__animated animate__fadeIn" data-index="${index}">
                <div class="cart-item-image">
                    ${item.image ? 
                        `<img src="${item.image}" alt="${item.name}" loading="lazy">` : 
                        `<div class="cart-item-placeholder">
                            <i class="fas fa-utensils"></i>
                        </div>`
                    }
                </div>
                <div class="cart-item-details">
                    <div class="cart-item-header">
                        <h3 class="cart-item-title">${item.name}</h3>
                        <span class="cart-item-category">${item.category || 'Main Course'}</span>
                    </div>
                    <div class="cart-item-price">MK${parseFloat(item.price).toFixed(2)}</div>
                </div>
                <div class="cart-item-controls">
                    <div class="quantity-controls">
                        <button class="quantity-btn decrease" data-index="${index}">−</button>
                        <input type="number" value="${item.quantity}" readonly class="quantity-input">
                        <button class="quantity-btn increase" data-index="${index}">+</button>
                    </div>
                    <div class="cart-item-total">MK${(parseFloat(item.price) * item.quantity).toFixed(2)}</div>
                    <div class="cart-item-actions">
                        <button class="cart-item-action-btn btn-remove" data-index="${index}" title="Remove item">
                            <i class="fas fa-trash"></i>
                        </button>
                        <button class="cart-item-action-btn btn-save" data-index="${index}" title="Save for later">
                            <i class="fas fa-heart"></i>
                        </button>
                        <button class="cart-item-action-btn btn-note" data-index="${index}" title="Add note">
                            <i class="fas fa-edit"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
    }

    displayEmptyCart() {
        const container = document.getElementById('cartItemsDisplay');
        container.innerHTML = `
            <div class="empty-cart-enhanced">
                <div class="empty-cart-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3>Your cart is feeling lonely</h3>
                <p>Add some delicious items to get started!</p>
                <a href="menu.php" class="btn-checkout" style="width: 200px;">
                    <i class="fas fa-utensils"></i>
                    Browse Menu
                </a>
            </div>
        `;

        // Update summary to show empty state
        this.updateEmptySummary();
    }

    updateEmptySummary() {
        document.getElementById('subtotal').textContent = 'MK0.00';
        document.getElementById('delivery').textContent = 'MK0.00';
        document.getElementById('tax').textContent = 'MK0.00';
        document.getElementById('discount').textContent = '-MK0.00';
        document.getElementById('total').textContent = 'MK0.00';
        document.getElementById('item-count').textContent = '0';
        document.getElementById('prep-time').textContent = '0';
        document.getElementById('delivery-progress').style.width = '0%';
        document.getElementById('delivery-amount').textContent = 'MK0 / MK2000';
        document.getElementById('checkoutBtn').disabled = true;
        document.getElementById('checkoutBtn').style.opacity = '0.5';
    }

    setupCartItemListeners() {
        // Quantity buttons
        document.querySelectorAll('.quantity-btn.decrease').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = parseInt(e.target.dataset.index);
                this.decreaseQuantity(index);
            });
        });

        document.querySelectorAll('.quantity-btn.increase').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = parseInt(e.target.dataset.index);
                this.increaseQuantity(index);
            });
        });

        // Action buttons
        document.querySelectorAll('.btn-remove').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = parseInt(e.target.dataset.index);
                this.removeItem(index);
            });
        });

        document.querySelectorAll('.btn-save').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = parseInt(e.target.dataset.index);
                this.saveForLater(index);
            });
        });

        document.querySelectorAll('.btn-note').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const index = parseInt(e.target.dataset.index);
                this.addNote(index);
            });
        });
    }

    setupEventListeners() {
        // Clear cart button
        const clearCartBtn = document.getElementById('clearCartBtn');
        if (clearCartBtn) {
            clearCartBtn.addEventListener('click', () => this.showClearCartModal());
        }

        // Checkout button
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) {
            checkoutBtn.addEventListener('click', () => this.proceedToCheckout());
        }

        // Refresh summary button
        const refreshBtn = document.getElementById('refreshSummary');
        if (refreshBtn) {
            refreshBtn.addEventListener('click', () => this.calculateTotals());
        }

        // Apply coupon button
        const applyCouponBtn = document.getElementById('applyCouponBtn');
        if (applyCouponBtn) {
            applyCouponBtn.addEventListener('click', () => this.showCouponModal());
        }

        // Coupon modal
        this.setupCouponModal();

        // Clear cart modal
        this.setupClearCartModal();

        // Delete item modal
        this.setupDeleteItemModal();
    }

    setupClearCartModal() {
        const modal = document.getElementById('clearCartModal');
        const closeBtn = document.getElementById('closeClearCartModal');
        const cancelBtn = document.getElementById('cancelClearCart');
        const confirmBtn = document.getElementById('confirmClearCart');

        if (closeBtn) {
            closeBtn.addEventListener('click', () => this.hideClearCartModal());
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => this.hideClearCartModal());
        }

        if (confirmBtn) {
            confirmBtn.addEventListener('click', () => this.confirmClearCart());
        }

        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.hideClearCartModal();
                }
            });
        }
    }

    showClearCartModal() {
        const modal = document.getElementById('clearCartModal');
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    hideClearCartModal() {
        const modal = document.getElementById('clearCartModal');
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
    }

    confirmClearCart() {
        this.clearCart();
        this.hideClearCartModal();
    }

    setupDeleteItemModal() {
        const modal = document.getElementById('deleteItemModal');
        const closeBtn = document.getElementById('closeDeleteItemModal');
        const cancelBtn = document.getElementById('cancelDeleteItem');
        const confirmBtn = document.getElementById('confirmDeleteItem');

        if (closeBtn) {
            closeBtn.addEventListener('click', () => this.hideDeleteItemModal());
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => this.hideDeleteItemModal());
        }

        if (confirmBtn) {
            confirmBtn.addEventListener('click', () => this.confirmDeleteItem());
        }

        if (modal) {
            modal.addEventListener('click', (e) => {
                if (e.target === modal) {
                    this.hideDeleteItemModal();
                }
            });
        }
    }

    showDeleteItemModal(itemName) {
        const modal = document.getElementById('deleteItemModal');
        const nameElement = document.getElementById('deleteItemName');
        if (nameElement) {
            nameElement.textContent = itemName;
        }
        if (modal) {
            modal.classList.add('show');
            document.body.style.overflow = 'hidden';
        }
    }

    hideDeleteItemModal() {
        const modal = document.getElementById('deleteItemModal');
        if (modal) {
            modal.classList.remove('show');
            document.body.style.overflow = '';
        }
        this.pendingDeleteIndex = null;
    }

    confirmDeleteItem() {
        if (this.pendingDeleteIndex !== null) {
            const removedItem = this.cart[this.pendingDeleteIndex];
            this.cart.splice(this.pendingDeleteIndex, 1);
            this.saveCart();
            this.renderCart();
            this.calculateTotals();
            this.showNotification(`${removedItem.name} removed from cart`, 'success');
            this.hideDeleteItemModal();
        }
    }

    setupCouponModal() {
        const modal = document.getElementById('couponModal');
        const closeBtn = document.getElementById('closeCouponModal');
        const cancelBtn = document.getElementById('cancelCoupon');
        const applyBtn = document.getElementById('applyCoupon');

        if (closeBtn) {
            closeBtn.addEventListener('click', () => this.hideCouponModal());
        }

        if (cancelBtn) {
            cancelBtn.addEventListener('click', () => this.hideCouponModal());
        }

        if (applyBtn) {
            applyBtn.addEventListener('click', () => this.applyCoupon());
        }

        // Suggestion buttons
        document.querySelectorAll('.suggestion-btn').forEach(btn => {
            btn.addEventListener('click', (e) => {
                const code = e.currentTarget.dataset.code;
                document.getElementById('couponCode').value = code;
            });
        });

        // Close modal when clicking outside
        modal.addEventListener('click', (e) => {
            if (e.target === modal) {
                this.hideCouponModal();
            }
        });
    }

    showCouponModal() {
        const modal = document.getElementById('couponModal');
        modal.classList.add('show');
        document.body.style.overflow = 'hidden';
    }

    hideCouponModal() {
        const modal = document.getElementById('couponModal');
        modal.classList.remove('show');
        document.body.style.overflow = '';
    }

    applyCoupon() {
        const code = document.getElementById('couponCode').value.trim();
        
        if (!code) {
            this.showNotification('Please enter a coupon code', 'error');
            return;
        }

        // Prevent rapid multiple clicks
        const now = Date.now();
        if (now - this.lastCouponNotificationTime < 2000) { // 2 second cooldown
            console.log('Coupon notification cooldown active');
            return;
        }

        // Simulate coupon validation
        const validCoupons = {
            'JOY20': 0.2, // 20% discount
            'FREE50': 'freeDelivery', // Free delivery
            'WEEKEND25': 0.25 // 25% discount
        };

        if (validCoupons[code]) {
            this.couponCode = code;
            localStorage.setItem('couponCode', code);
            
            let message = '';
            if (typeof validCoupons[code] === 'number') {
                this.discount = validCoupons[code];
                message = `🎉 Coupon "${code}" applied successfully! ${this.discount * 100}% discount has been added to your order.`;
            } else if (validCoupons[code] === 'freeDelivery') {
                this.discount = 'freeDelivery';
                message = `🚚 Coupon "${code}" applied successfully! Free delivery has been activated for your order.`;
            }
            
            // Update cooldown timer
            this.lastCouponNotificationTime = now;
            
            // Show ONLY ONE enhanced coupon notification (not regular notification)
            this.showCouponSuccessNotification(message, code);
            
            this.hideCouponModal();
            this.calculateTotals();
            
            // Animate the discount line in summary
            this.animateDiscountApplied();
        } else {
            // For errors, show regular error notification
            this.showNotification(`❌ Coupon code "${code}" is invalid. Please try another code.`, 'error');
        }
    }

    // Special coupon success notification (only shows one)
    showCouponSuccessNotification(message, couponCode) {
        // Remove any existing coupon notifications first
        this.removeExistingCouponNotifications();
        
        const notification = document.createElement('div');
        notification.className = 'notification-success coupon-notification';
        notification.dataset.couponCode = couponCode; // Mark it as a coupon notification
        
        notification.innerHTML = `
            <div class="notification-content">
                <i class="notification-icon fas fa-trophy"></i>
                <div class="notification-text">
                    <p class="coupon-message">${message}</p>
                    <small class="coupon-code-display">Code: <strong>${couponCode}</strong></small>
                </div>
                <button class="notification-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        const container = document.getElementById('notification-container') || document.body;
        container.appendChild(notification);
        
        // Add special animation for coupon notification
        setTimeout(() => {
            notification.classList.add('show');
            notification.classList.add('coupon-celebration');
        }, 10);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            if (notification.parentNode) {
                notification.classList.remove('show');
                setTimeout(() => {
                    if (notification.parentNode) {
                        notification.parentNode.removeChild(notification);
                    }
                }, 300);
            }
        }, 5000);
        
        // Close button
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

    // Remove any existing coupon notifications to prevent duplicates
    removeExistingCouponNotifications() {
        const container = document.getElementById('notification-container') || document.body;
        const existingCouponNotifications = container.querySelectorAll('.coupon-notification');
        existingCouponNotifications.forEach(notification => {
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        });
    }

    // Animate discount applied
    animateDiscountApplied() {
        const discountElement = document.getElementById('discount');
        if (discountElement) {
            discountElement.style.transition = 'all 0.5s ease';
            discountElement.style.transform = 'scale(1.2)';
            discountElement.style.color = 'var(--cart-success)';
            
            setTimeout(() => {
                discountElement.style.transform = 'scale(1)';
            }, 500);
        }
    }

    increaseQuantity(index) {
        if (this.cart[index]) {
            this.cart[index].quantity += 1;
            this.saveCart();
            this.renderCart();
            this.calculateTotals();
            this.animateButton('increase', index);
            this.showNotification('Quantity increased', 'success');
        }
    }

    decreaseQuantity(index) {
        if (this.cart[index] && this.cart[index].quantity > 1) {
            this.cart[index].quantity -= 1;
            this.saveCart();
            this.renderCart();
            this.calculateTotals();
            this.animateButton('decrease', index);
            this.showNotification('Quantity decreased', 'success');
        }
    }

    removeItem(index) {
        if (this.cart[index]) {
            this.pendingDeleteIndex = index;
            this.showDeleteItemModal(this.cart[index].name);
        }
    }

    saveForLater(index) {
        const item = this.cart[index];
        let savedItems = JSON.parse(localStorage.getItem('savedItems') || '[]');
        savedItems.push(item);
        localStorage.setItem('savedItems', JSON.stringify(savedItems));
        
        this.cart.splice(index, 1);
        this.saveCart();
        this.renderCart();
        this.calculateTotals();
        
        this.showNotification(`${item.name} saved for later`, 'success');
    }

    addNote(index) {
        const note = prompt('Add a note for this item (e.g., extra spicy, no onions):');
        if (note !== null) {
            this.cart[index].note = note;
            this.saveCart();
            this.showNotification('Note added to item', 'success');
        }
    }

    clearCart() {
        if (this.cart.length === 0) {
            this.showNotification('Your cart is already empty', 'info');
            return;
        }

        this.cart = [];
        this.saveCart();
        this.renderCart();
        this.calculateTotals();
        this.showNotification('Cart cleared successfully', 'success');
    }

    addToCart(itemId, itemName, itemPrice, category = 'Main Course', image = '') {
        const existingItemIndex = this.cart.findIndex(item => item.id === itemId);
        
        if (existingItemIndex > -1) {
            this.cart[existingItemIndex].quantity += 1;
        } else {
            this.cart.push({
                id: itemId,
                name: itemName,
                price: parseFloat(itemPrice),
                quantity: 1,
                category: category,
                image: image
            });
        }
        
        this.saveCart();
        this.renderCart();
        this.calculateTotals();
        this.showNotification(`${itemName} added to cart`, 'success');
    }

    calculateTotals() {
        if (this.cart.length === 0) {
            this.updateEmptySummary();
            return;
        }

        const subtotal = this.cart.reduce((sum, item) => sum + (parseFloat(item.price) * item.quantity), 0);
        let delivery = 2000;
        const tax = subtotal * 0.1;
        let discountAmount = 0;

        // Apply coupon discount
        if (this.couponCode) {
            if (this.discount === 'freeDelivery') {
                delivery = 0;
            } else if (typeof this.discount === 'number') {
                discountAmount = subtotal * this.discount;
            }
        }

        // Free delivery for orders over 2000
        if (subtotal >= 2000) {
            delivery = 0;
        }

        const total = subtotal + delivery + tax - discountAmount;

        // Update display
        document.getElementById('subtotal').textContent = `MK${subtotal.toFixed(2)}`;
        document.getElementById('delivery').textContent = `MK${delivery.toFixed(2)}`;
        document.getElementById('tax').textContent = `MK${tax.toFixed(2)}`;
        document.getElementById('discount').textContent = `-MK${discountAmount.toFixed(2)}`;
        document.getElementById('total').textContent = `MK${total.toFixed(2)}`;
        document.getElementById('item-count').textContent = this.cart.length;
        
        // Calculate preparation time (estimate 10 minutes per item)
        const prepTime = this.cart.length * 10;
        document.getElementById('prep-time').textContent = prepTime;

        // Update delivery progress
        const deliveryProgress = Math.min((subtotal / 2000) * 100, 100);
        document.getElementById('delivery-progress').style.width = `${deliveryProgress}%`;
        document.getElementById('delivery-amount').textContent = `MK${subtotal.toFixed(2)} / MK2000`;

        // Update cart badge
        this.updateCartBadge();
        
        // Enable/disable checkout button
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) {
            checkoutBtn.disabled = this.cart.length === 0;
            checkoutBtn.style.opacity = this.cart.length === 0 ? '0.5' : '1';
        }
    }

    updateCartBadge() {
        const totalItems = this.cart.reduce((sum, item) => sum + item.quantity, 0);
        
        // Update cart count badge
        const cartBadge = document.getElementById('cart-count-badge');
        if (cartBadge) {
            cartBadge.textContent = totalItems;
        }
        
        // Update header cart count if HeaderManager exists
        if (window.HeaderManager) {
            window.HeaderManager.updateCartCount(totalItems);
        }
        
        // Update cart stat
        const itemCount = document.getElementById('item-count');
        if (itemCount) {
            itemCount.textContent = totalItems;
        }
    }

    saveCart() {
        localStorage.setItem('cart', JSON.stringify(this.cart));
    }

    proceedToCheckout() {
        if (this.cart.length === 0) {
            this.showNotification('Your cart is empty. Add items before checkout.', 'error');
            return;
        }
        
        // Add animation before redirecting
        const checkoutBtn = document.getElementById('checkoutBtn');
        if (checkoutBtn) {
            checkoutBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
            checkoutBtn.disabled = true;
            
            setTimeout(() => {
                window.location.href = 'checkout.php';
            }, 1000);
        } else {
            window.location.href = 'checkout.php';
        }
    }

    animateButton(type, index) {
        const button = document.querySelector(`.quantity-btn.${type}[data-index="${index}"]`);
        if (button) {
            button.style.transform = 'scale(1.2)';
            setTimeout(() => {
                button.style.transform = '';
            }, 300);
        }
    }

    // Regular notification system (for non-coupon notifications)
    showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `notification-${type}`;
        
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            info: 'info-circle'
        };
        
        notification.innerHTML = `
            <div class="notification-content">
                <i class="notification-icon fas fa-${icons[type] || 'info-circle'}"></i>
                <div class="notification-text">
                    <p>${message}</p>
                </div>
                <button class="notification-close">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        `;
        
        const container = document.getElementById('notification-container') || document.body;
        container.appendChild(notification);
        
        // Animate in
        setTimeout(() => {
            notification.classList.add('show');
        }, 10);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.classList.remove('show');
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 5000);
        
        // Close button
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
}

// Initialize cart manager when page loads
document.addEventListener('DOMContentLoaded', function() {
    window.cartManager = new CartManager();
});

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = CartManager;
}