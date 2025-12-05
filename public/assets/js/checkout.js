/**
 * Checkout Page Interactivity - Fixed Version
 * Seamless integration with CartManager from cart.php
 */

document.addEventListener('DOMContentLoaded', function() {
    console.log('🛒 Checkout Page Initialized');
    initCheckoutPage();
});

function initCheckoutPage() {
    // Debug: Check what's in localStorage
    console.log('=== DEBUG: LocalStorage Contents ===');
    console.log('cart:', localStorage.getItem('cart'));
    console.log('cart_items:', localStorage.getItem('cart_items'));
    console.log('levvie_cart:', localStorage.getItem('levvie_cart'));
    console.log('===================================');
    
    // Load cart data (using CartManager's format)
    loadCartData();
    
    // Initialize form validation
    initFormValidation();
    
    // Initialize payment method selection
    initPaymentMethods();
    
    // Initialize animations
    initCheckoutAnimations();
    
    // Initialize form submission
    initFormSubmission();
}

function loadCartData() {
    // Get cart data using CartManager's format
    let cart = JSON.parse(localStorage.getItem('cart') || '[]');
    
    // If empty, check other possible storage keys for compatibility
    if (cart.length === 0) {
        cart = JSON.parse(localStorage.getItem('cart_items') || '[]');
    }
    
    if (cart.length === 0) {
        cart = JSON.parse(localStorage.getItem('levvie_cart') || '[]');
    }
    
    console.log('Loaded cart items:', cart);
    console.log('Cart length:', cart.length);
    
    if (cart.length === 0) {
        showEmptyCart();
        return;
    }
    
    displayCartItems(cart);
    calculateTotals(cart);
}

function displayCartItems(cart) {
    const container = document.getElementById('checkoutOrderItems');
    const emptyState = document.getElementById('checkoutEmptyState');
    
    if (emptyState) {
        emptyState.style.display = 'none';
    }
    
    container.innerHTML = cart.map((item, index) => {
        // Handle item structure from CartManager
        const itemName = item.name || 'Unknown Item';
        const itemPrice = parseFloat(item.price) || 0;
        const quantity = item.quantity || 1;
        const itemTotal = itemPrice * quantity;
        
        // Handle image - CartManager uses item.image directly
        const imageUrl = item.image || '';
        
        return `
        <div class="checkout-order-item checkout-animated-item" style="--item-index: ${index}">
            ${imageUrl ? `
                <div class="checkout-item-image">
                    <img src="${imageUrl}" alt="${itemName}" onerror="this.onerror=null; this.parentElement.innerHTML='<i class=\"fas fa-utensils\"></i>';">
                </div>
            ` : `
                <div class="checkout-item-image" style="background: var(--neutral-200); display: flex; align-items: center; justify-content: center; color: var(--neutral-500);">
                    <i class="fas fa-utensils"></i>
                </div>
            `}
            <div class="checkout-item-content">
                <div class="checkout-item-name">${escapeHtml(itemName)}</div>
                <div class="checkout-item-details">
                    <span class="checkout-item-quantity">Qty: ${quantity}</span>
                    ${item.note ? `<span class="checkout-item-notes">${escapeHtml(item.note)}</span>` : ''}
                    ${item.category ? `<span class="checkout-item-category">${escapeHtml(item.category)}</span>` : ''}
                </div>
            </div>
            <div class="checkout-item-price">MK${itemTotal.toFixed(2)}</div>
        </div>
        `;
    }).join('');
    
    // Update hidden input with cart data
    const cartDataInput = document.getElementById('cartDataInput');
    if (cartDataInput) {
        cartDataInput.value = JSON.stringify(cart);
        console.log('Cart data stored in hidden input:', cartDataInput.value);
    }
}

function calculateTotals(cart) {
    console.log('Calculating totals for cart:', cart);
    
    // Calculate subtotal (matching CartManager logic)
    const subtotal = cart.reduce((sum, item) => {
        const price = parseFloat(item.price) || 0;
        const quantity = item.quantity || 1;
        return sum + (price * quantity);
    }, 0);
    
    console.log('Subtotal:', subtotal);
    
    // Delivery fee logic (matching CartManager)
    let delivery = 2000;
    const tax = subtotal * 0.1;
    
    // Check for free delivery (orders over MK2000)
    if (subtotal >= 2000) {
        delivery = 0;
    }
    
    // Check for coupon code for free delivery
    const couponCode = localStorage.getItem('couponCode');
    if (couponCode === 'FREE50') {
        delivery = 0;
    }
    
    // Calculate discount from coupon
    let discount = 0;
    if (couponCode) {
        const validCoupons = {
            'JOY20': 0.2,    // 20% discount
            'WEEKEND25': 0.25 // 25% discount
        };
        
        if (validCoupons[couponCode]) {
            discount = subtotal * validCoupons[couponCode];
        }
    }
    
    const total = subtotal + delivery + tax - discount;
    
    console.log('Calculated values:', { subtotal, delivery, tax, discount, total });
    
    // Update DOM elements
    document.getElementById('checkoutSubtotal').textContent = `MK${subtotal.toFixed(2)}`;
    document.getElementById('checkoutDelivery').textContent = `MK${delivery.toFixed(2)}`;
    document.getElementById('checkoutTax').textContent = `MK${tax.toFixed(2)}`;
    document.getElementById('checkoutTotal').textContent = `MK${total.toFixed(2)}`;
    
    // Enable/disable checkout button based on cart
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    if (placeOrderBtn) {
        placeOrderBtn.disabled = cart.length === 0;
        if (cart.length === 0) {
            placeOrderBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Cart is Empty';
        } else {
            placeOrderBtn.innerHTML = '<i class="fas fa-lock"></i> Place Secure Order';
        }
    }
}

function showEmptyCart() {
    const container = document.getElementById('checkoutOrderItems');
    const placeOrderBtn = document.getElementById('placeOrderBtn');
    
    if (placeOrderBtn) {
        placeOrderBtn.disabled = true;
        placeOrderBtn.innerHTML = '<i class="fas fa-shopping-cart"></i> Cart is Empty';
    }
    
    container.innerHTML = `
        <div class="checkout-empty-state" id="checkoutEmptyState">
            <div class="checkout-empty-icon">
                <div class="checkout-empty-icon-inner">
                    <i class="fas fa-shopping-bag"></i>
                </div>
            </div>
            <h3 class="checkout-empty-title">Your Cart is Empty</h3>
            <p class="checkout-empty-description">Add some delicious meals to get started!</p>
            <a href="cart.php" class="checkout-btn checkout-btn-primary checkout-btn-full">
                <i class="fas fa-shopping-cart"></i>
                Go to Cart
            </a>
        </div>
    `;
    
    // Also update totals to show zeros
    document.getElementById('checkoutSubtotal').textContent = 'MK0.00';
    document.getElementById('checkoutDelivery').textContent = 'MK0.00';
    document.getElementById('checkoutTax').textContent = 'MK0.00';
    document.getElementById('checkoutTotal').textContent = 'MK0.00';
}

function initFormValidation() {
    const form = document.getElementById('checkoutForm');
    const inputs = form.querySelectorAll('input[required], textarea[required]');
    
    inputs.forEach(input => {
        input.addEventListener('blur', function() {
            validateField(this);
        });
        
        input.addEventListener('input', function() {
            clearFieldError(this);
        });
    });
    
    // Real-time phone validation
    const phoneInput = form.querySelector('input[name="customer_phone"]');
    if (phoneInput) {
        phoneInput.addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9+\-\s]/g, '');
        });
    }
}

function validateField(field) {
    const value = field.value.trim();
    const fieldName = field.getAttribute('name');
    let isValid = true;
    let errorMessage = '';
    
    if (!value) {
        isValid = false;
        errorMessage = 'This field is required';
    } else if (fieldName === 'customer_email' && !isValidEmail(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid email address';
    } else if (fieldName === 'customer_phone' && !isValidPhone(value)) {
        isValid = false;
        errorMessage = 'Please enter a valid phone number';
    }
    
    if (!isValid) {
        showFieldError(field, errorMessage);
    } else {
        clearFieldError(field);
    }
    
    return isValid;
}

function isValidEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

function isValidPhone(phone) {
    const phoneRegex = /^[\d\s\-\+\(\)]{10,20}$/;
    return phoneRegex.test(phone);
}

function showFieldError(field, message) {
    clearFieldError(field);
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'checkout-field-error';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
    errorDiv.style.cssText = `
        color: var(--error);
        font-size: 0.875rem;
        margin-top: 4px;
        display: flex;
        align-items: center;
        gap: 6px;
    `;
    
    field.parentNode.appendChild(errorDiv);
    field.style.borderColor = 'var(--error)';
}

function clearFieldError(field) {
    const errorDiv = field.parentNode.querySelector('.checkout-field-error');
    if (errorDiv) {
        errorDiv.remove();
    }
    field.style.borderColor = '';
}

function initPaymentMethods() {
    const paymentOptions = document.querySelectorAll('.checkout-payment-input');
    
    paymentOptions.forEach(option => {
        option.addEventListener('change', function() {
            // Update visual selection
            paymentOptions.forEach(opt => {
                const label = opt.closest('.checkout-payment-option').querySelector('.checkout-payment-label');
                label.style.borderColor = '';
                label.style.background = '';
            });
            
            const selectedLabel = this.closest('.checkout-payment-option').querySelector('.checkout-payment-label');
            selectedLabel.style.borderColor = 'var(--primary-500)';
            selectedLabel.style.background = 'var(--primary-50)';
        });
    });
}

function initCheckoutAnimations() {
    // Add scroll animations with Intersection Observer
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('checkout-animated');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all animated cards
    document.querySelectorAll('.checkout-animated-card, .checkout-animated-item').forEach(card => {
        observer.observe(card);
    });
    
    // Add hover effects
    document.querySelectorAll('.checkout-payment-label').forEach(label => {
        label.addEventListener('mouseenter', () => {
            if (!label.querySelector('.checkout-payment-input').checked) {
                label.style.transform = 'translateY(-2px)';
            }
        });
        
        label.addEventListener('mouseleave', () => {
            if (!label.querySelector('.checkout-payment-input').checked) {
                label.style.transform = '';
            }
        });
    });
}

function initFormSubmission() {
    const form = document.getElementById('checkoutForm');
    const submitBtn = document.getElementById('placeOrderBtn');
    
    form.addEventListener('submit', async function(e) {
        e.preventDefault();
        
        console.log('Form submission started');
        
        // Validate all required fields
        const requiredFields = form.querySelectorAll('input[required], textarea[required]');
        let isValid = true;
        
        requiredFields.forEach(field => {
            if (!validateField(field)) {
                isValid = false;
            }
        });
        
        if (!isValid) {
            showToast('Please fill in all required fields correctly', 'error');
            return;
        }
        
        // Check cart is not empty (using CartManager's format)
        let cart = JSON.parse(localStorage.getItem('cart') || '[]');
        
        if (cart.length === 0) {
            showToast('Your cart is empty. Please add items to your cart first.', 'error');
            
            // Update cart data input
            const cartDataInput = document.getElementById('cartDataInput');
            if (cartDataInput) {
                cartDataInput.value = '[]';
            }
            
            return;
        }
        
        // Ensure cart data is in the hidden input
        const cartDataInput = document.getElementById('cartDataInput');
        if (cartDataInput) {
            cartDataInput.value = JSON.stringify(cart);
            console.log('Cart data to submit:', cartDataInput.value);
        }
        
        // Show loading state
        const originalContent = submitBtn.innerHTML;
        submitBtn.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            <span>Processing Order...</span>
        `;
        submitBtn.disabled = true;
        
        try {
            // Submit form
            const formData = new FormData(form);
            
            // Log what we're sending
            console.log('Form data being submitted:', {
                customer_name: form.customer_name.value,
                customer_email: form.customer_email.value,
                customer_phone: form.customer_phone.value,
                delivery_address: form.delivery_address.value,
                cart_data: cartDataInput ? cartDataInput.value : '[]'
            });
            
            const response = await fetch('', {
                method: 'POST',
                body: formData
            });
            
            // Check if the response was successful
            if (response.ok) {
                // Clear cart and coupon
                localStorage.removeItem('cart');
                localStorage.removeItem('couponCode');
                
                // Also clear other possible storage keys
                localStorage.removeItem('cart_items');
                localStorage.removeItem('levvie_cart');
                sessionStorage.removeItem('cart');
                sessionStorage.removeItem('cart_items');
                sessionStorage.removeItem('levvie_cart');
                
                console.log('Cart cleared after successful order');
                
                // Show success message
                showToast('Order placed successfully! Redirecting...', 'success');
                
                // The server should redirect to order-success.php
                // If for some reason it doesn't, redirect manually
                setTimeout(() => {
                    window.location.href = 'order-success.php';
                }, 1500);
            } else {
                // Handle server errors
                const text = await response.text();
                console.error('Server error response:', text);
                
                // Try to parse error from response
                let errorMessage = 'Failed to place order. Please try again.';
                if (text.includes('cart is empty')) {
                    errorMessage = 'Your cart is empty. Please add items before placing an order.';
                } else if (text.includes('fill in all required fields')) {
                    errorMessage = 'Please fill in all required fields.';
                }
                
                throw new Error(errorMessage);
            }
            
        } catch (error) {
            console.error('Order submission error:', error);
            submitBtn.innerHTML = originalContent;
            submitBtn.disabled = false;
            showToast(error.message || 'Failed to place order. Please try again.', 'error');
        }
    });
}

// Helper function to escape HTML
function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Toast notification system
function showToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let container = document.querySelector('.checkout-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'checkout-toast-container';
        container.style.cssText = `
            position: fixed;
            top: 100px;
            right: 20px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 10px;
        `;
        document.body.appendChild(container);
    }
    
    // Create toast
    const toast = document.createElement('div');
    toast.className = `checkout-toast checkout-toast-${type}`;
    toast.style.cssText = `
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        background: white;
        border-radius: 12px;
        box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
        animation: checkout-toastIn 0.3s ease-out;
        max-width: 350px;
        border-left: 4px solid;
        border-left-color: ${getToastColor(type)};
    `;
    
    toast.innerHTML = `
        <i class="fas ${getToastIcon(type)} checkout-toast-icon"></i>
        <span class="checkout-toast-message">${message}</span>
        <button class="checkout-toast-close">&times;</button>
    `;
    
    // Add to container
    container.appendChild(toast);
    
    // Add close functionality
    const closeBtn = toast.querySelector('.checkout-toast-close');
    closeBtn.addEventListener('click', () => {
        toast.style.animation = 'checkout-toastOut 0.3s ease-out forwards';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 300);
    });
    
    // Auto-remove after 4 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.style.animation = 'checkout-toastOut 0.3s ease-out forwards';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 300);
        }
    }, 4000);
    
    // Add toast animations if not already added
    if (!document.querySelector('#checkout-toast-styles')) {
        const style = document.createElement('style');
        style.id = 'checkout-toast-styles';
        style.textContent = `
            @keyframes checkout-toastIn {
                from {
                    opacity: 0;
                    transform: translateX(100%);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
            
            @keyframes checkout-toastOut {
                from {
                    opacity: 1;
                    transform: translateX(0);
                }
                to {
                    opacity: 0;
                    transform: translateX(100%);
                }
            }
            
            .checkout-toast-icon {
                font-size: 18px;
                flex-shrink: 0;
            }
            
            .checkout-toast-success .checkout-toast-icon { color: var(--success); }
            .checkout-toast-error .checkout-toast-icon { color: var(--error); }
            .checkout-toast-info .checkout-toast-icon { color: var(--info); }
            
            .checkout-toast-message {
                flex: 1;
                font-size: 14px;
                font-weight: 500;
                color: var(--neutral-800);
            }
            
            .checkout-toast-close {
                background: none;
                border: none;
                font-size: 20px;
                color: var(--neutral-500);
                cursor: pointer;
                padding: 0;
                width: 24px;
                height: 24px;
                display: flex;
                align-items: center;
                justify-content: center;
            }
        `;
        document.head.appendChild(style);
    }
}

function getToastIcon(type) {
    switch (type) {
        case 'success': return 'fa-check-circle';
        case 'error': return 'fa-exclamation-circle';
        default: return 'fa-info-circle';
    }
}

function getToastColor(type) {
    switch (type) {
        case 'success': return 'var(--success)';
        case 'error': return 'var(--error)';
        default: return 'var(--info)';
    }
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { initCheckoutPage, loadCartData, showEmptyCart };
}