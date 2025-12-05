/**
 * Levvie Order History - Premium Interactive Experience
 * Google-Level Stunning Design System
 */

document.addEventListener('DOMContentLoaded', function() {
    initLevvieOrderHistory();
});

function initLevvieOrderHistory() {
    console.log('🚀 Levvie Order History Initialized');
    
    // Initialize all components
    initLevvieFilters();
    initLevvieModals();
    initLevvieViewDetails();
    initLevvieCancelOrders();
    initLevvieAlerts();
    initLevvieAnimations();
    initLevvieSorting();
    initLevvieLoadMore();
    initLevvieInteractions();
    
    // Initialize smooth scroll
    initLevvieSmoothScroll();
}

function initLevvieFilters() {
    console.log('🎛️ Initializing filters...');
    
    const statusFilters = document.querySelectorAll('.levvie-status-filter');
    const applyDateBtn = document.getElementById('levvieApplyDateFilter');
    const sortSelect = document.getElementById('levvieSortSelect');
    const clearFiltersBtn = document.getElementById('levvieClearFilters');
    
    // Status filters with ripple effect
    statusFilters.forEach(filter => {
        filter.addEventListener('click', function(e) {
            // Create ripple effect
            createRippleEffect(e, this);
            
            // Update active state
            statusFilters.forEach(f => f.classList.remove('levvie-active'));
            this.classList.add('levvie-active');
            
            // Filter orders
            const status = this.dataset.status;
            levvieFilterOrdersByStatus(status);
            
            // Add haptic feedback on mobile
            if ('vibrate' in navigator) {
                navigator.vibrate(10);
            }
        });
    });
    
    // Date filter
    if (applyDateBtn) {
        applyDateBtn.addEventListener('click', function(e) {
            createRippleEffect(e, this);
            
            const startDate = document.getElementById('levvieStartDate').value;
            const endDate = document.getElementById('levvieEndDate').value;
            
            if (startDate && endDate) {
                levvieFilterOrdersByDate(startDate, endDate);
                levvieShowToast('Date filter applied', 'success');
            } else {
                levvieShowToast('Please select both start and end dates', 'warning');
            }
        });
    }
    
    // Sort filter
    if (sortSelect) {
        sortSelect.addEventListener('change', function() {
            levvieSortOrders(this.value);
            levvieShowToast(`Sorted by ${this.options[this.selectedIndex].text}`, 'info');
        });
    }
    
    // Clear filters
    if (clearFiltersBtn) {
        clearFiltersBtn.addEventListener('click', function(e) {
            createRippleEffect(e, this);
            levvieClearFilters();
            levvieShowToast('Filters cleared', 'info');
        });
    }
}

function levvieFilterOrdersByStatus(status) {
    const orderCards = document.querySelectorAll('.levvie-order-card');
    const filteredCards = [];
    
    orderCards.forEach(card => {
        const cardStatus = card.dataset.status;
        
        if (!status || cardStatus === status) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0) scale(1)';
                card.style.animation = 'levvie-cardAppear 0.4s ease-out';
            }, 10);
            filteredCards.push(card);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px) scale(0.95)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 400);
        }
    });
    
    // Animate filtered cards sequentially
    filteredCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.05}s`;
    });
    
    // Check empty state
    setTimeout(levvieCheckEmptyState, 450);
}

function levvieFilterOrdersByDate(startDate, endDate) {
    const orderCards = document.querySelectorAll('.levvie-order-card');
    const start = new Date(startDate);
    const end = new Date(endDate);
    end.setHours(23, 59, 59, 999);
    const filteredCards = [];
    
    orderCards.forEach(card => {
        const orderDate = new Date(card.dataset.date);
        
        if (orderDate >= start && orderDate <= end) {
            card.style.display = 'block';
            setTimeout(() => {
                card.style.opacity = '1';
                card.style.transform = 'translateY(0) scale(1)';
            }, 10);
            filteredCards.push(card);
        } else {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px) scale(0.95)';
            setTimeout(() => {
                card.style.display = 'none';
            }, 400);
        }
    });
    
    // Animate filtered cards
    filteredCards.forEach((card, index) => {
        card.style.animationDelay = `${index * 0.05}s`;
    });
    
    setTimeout(levvieCheckEmptyState, 450);
}

function levvieSortOrders(sortBy) {
    const container = document.getElementById('levvieOrdersContainer');
    const orderCards = Array.from(document.querySelectorAll('.levvie-order-card:not([style*="display: none"]'));
    
    // Sort cards
    orderCards.sort((a, b) => {
        switch (sortBy) {
            case 'newest':
                return new Date(b.dataset.date) - new Date(a.dataset.date);
            case 'oldest':
                return new Date(a.dataset.date) - new Date(b.dataset.date);
            case 'total_high':
                return parseFloat(b.dataset.total) - parseFloat(a.dataset.total);
            case 'total_low':
                return parseFloat(a.dataset.total) - parseFloat(b.dataset.total);
            default:
                return 0;
        }
    });
    
    // Reorder with animation
    orderCards.forEach((card, index) => {
        container.appendChild(card);
        card.style.transition = 'transform 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
        card.style.transitionDelay = `${index * 0.05}s`;
        card.style.transform = `translateY(${index * 5}px)`;
        
        setTimeout(() => {
            card.style.transform = 'translateY(0)';
        }, 10);
    });
}

function levvieCheckEmptyState() {
    const visibleOrders = document.querySelectorAll('.levvie-order-card:not([style*="display: none"])');
    const emptyState = document.querySelector('.levvie-empty-state');
    
    if (visibleOrders.length === 0) {
        if (!emptyState) {
            const ordersContainer = document.getElementById('levvieOrdersContainer');
            const filterState = document.querySelector('.levvie-status-filter.levvie-active')?.textContent || 'All';
            
            ordersContainer.innerHTML = `
                <div class="levvie-empty-state levvie-empty-state-filtered">
                    <div class="levvie-empty-icon">
                        <div class="levvie-empty-icon-inner">
                            <i class="fas fa-search"></i>
                        </div>
                    </div>
                    <h3 class="levvie-empty-title">No Orders Found</h3>
                    <p class="levvie-empty-description">
                        No orders match your <strong>"${filterState}"</strong> filter.
                        Try adjusting your filters to see more results.
                    </p>
                    <button class="levvie-btn levvie-btn-outline levvie-btn-icon levvie-clear-filters-empty" id="levvieClearFiltersEmpty">
                        <i class="fas fa-times levvie-btn-icon"></i>
                        <span class="levvie-btn-text">Clear All Filters</span>
                    </button>
                </div>
            `;
            
            document.getElementById('levvieClearFiltersEmpty').addEventListener('click', function() {
                levvieClearFilters();
                levvieShowToast('Filters cleared', 'success');
            });
        }
    } else if (emptyState && emptyState.parentNode === document.getElementById('levvieOrdersContainer')) {
        emptyState.style.opacity = '0';
        emptyState.style.transform = 'translateY(20px)';
        setTimeout(() => {
            emptyState.remove();
        }, 300);
    }
}

function levvieClearFilters() {
    // Reset status filter
    document.querySelectorAll('.levvie-status-filter').forEach(filter => {
        filter.classList.remove('levvie-active');
        if (filter.dataset.status === '') {
            filter.classList.add('levvie-active');
        }
    });
    
    // Reset date inputs
    document.getElementById('levvieStartDate').value = '';
    document.getElementById('levvieEndDate').value = '';
    
    // Reset sort
    document.getElementById('levvieSortSelect').value = 'newest';
    
    // Show all orders with animation
    const orderCards = document.querySelectorAll('.levvie-order-card');
    orderCards.forEach((card, index) => {
        card.style.display = 'block';
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px) scale(0.95)';
        
        setTimeout(() => {
            card.style.opacity = '1';
            card.style.transform = 'translateY(0) scale(1)';
            card.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
            card.style.transitionDelay = `${index * 0.05}s`;
        }, 10);
    });
    
    // Clear empty state
    const emptyState = document.querySelector('.levvie-empty-state');
    if (emptyState) {
        emptyState.remove();
    }
}

function initLevvieViewDetails() {
    console.log('👁️ Initializing view details...');
    
    const viewButtons = document.querySelectorAll('.levvie-view-details');
    
    viewButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            createRippleEffect(e, this);
            const orderId = this.dataset.orderId;
            levvieShowOrderDetails(orderId);
        });
    });
}

async function levvieShowOrderDetails(orderId) {
    try {
        // Show loading state
        const modalBody = document.getElementById('levvieModalBody');
        modalBody.innerHTML = `
            <div class="levvie-modal-loading">
                <div class="levvie-modal-spinner"></div>
                <p>Loading order details...</p>
            </div>
        `;
        
        // Show modal
        const modal = document.getElementById('levvieOrderDetailsModal');
        modal.classList.add('show');
        
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 500));
        
        // Get order data from card
        const orderCard = document.querySelector(`[data-order-id="${orderId}"]`)?.closest('.levvie-order-card');
        if (!orderCard) throw new Error('Order not found');
        
        const orderData = {
            id: orderCard.querySelector('.levvie-order-id-text')?.textContent.replace('#', '').trim() || '000000',
            date: orderCard.querySelector('.levvie-order-date-text')?.textContent || 'Unknown date',
            time: orderCard.querySelector('.levvie-order-time-text')?.textContent || '',
            timeAgo: orderCard.querySelector('.levvie-order-time-ago-text')?.textContent || '',
            status: orderCard.querySelector('.levvie-order-status-text')?.textContent.trim() || 'pending',
            total: orderCard.querySelector('.levvie-total-value')?.textContent || '0.00',
            delivery: orderCard.querySelector('.levvie-summary-value:nth-child(2)')?.textContent || 'Pickup',
            payment: orderCard.querySelector('.levvie-summary-value:nth-child(3)')?.textContent || 'Cash',
            items: []
        };
        
        // Get order items
        orderCard.querySelectorAll('.levvie-order-item').forEach(item => {
            orderData.items.push({
                name: item.querySelector('.levvie-item-name')?.textContent || 'Unknown Item',
                quantity: parseInt(item.querySelector('.levvie-item-quantity')?.textContent.replace('Qty: ', '') || 1),
                price: parseFloat(item.querySelector('.levvie-item-price')?.textContent.replace('MK ', '').replace(',', '') || 0),
                notes: item.querySelector('.levvie-notes-text')?.textContent || ''
            });
        });
        
        // Calculate subtotal
        const subtotal = orderData.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const deliveryFee = 500.00;
        const total = subtotal + deliveryFee;
        
        // Populate modal with beautiful design
        modalBody.innerHTML = `
            <div class="levvie-order-details">
                <div class="levvie-details-header">
                    <div class="levvie-order-detail-id">
                        <i class="fas fa-hashtag"></i>
                        <span>Order #${orderData.id}</span>
                    </div>
                    <div class="levvie-order-detail-status ${orderData.status.toLowerCase()}">
                        ${orderData.status}
                    </div>
                </div>
                
                <div class="levvie-details-section">
                    <h4 class="levvie-section-title">
                        <i class="fas fa-info-circle"></i>
                        Order Information
                    </h4>
                    <div class="levvie-details-grid">
                        <div class="levvie-detail-item">
                            <div class="levvie-detail-label">
                                <i class="fas fa-calendar"></i>
                                Date & Time
                            </div>
                            <div class="levvie-detail-value">
                                <div>${orderData.date} ${orderData.time}</div>
                                <small class="levvie-detail-hint">${orderData.timeAgo}</small>
                            </div>
                        </div>
                        <div class="levvie-detail-item">
                            <div class="levvie-detail-label">
                                <i class="fas fa-map-marker-alt"></i>
                                Delivery Address
                            </div>
                            <div class="levvie-detail-value">${orderData.delivery}</div>
                        </div>
                        <div class="levvie-detail-item">
                            <div class="levvie-detail-label">
                                <i class="fas fa-credit-card"></i>
                                Payment Method
                            </div>
                            <div class="levvie-detail-value">${orderData.payment}</div>
                        </div>
                    </div>
                </div>
                
                <div class="levvie-details-section">
                    <div class="levvie-section-header">
                        <h4 class="levvie-section-title">
                            <i class="fas fa-utensils"></i>
                            Order Items (${orderData.items.length})
                        </h4>
                    </div>
                    <div class="levvie-items-table">
                        ${orderData.items.map((item, index) => `
                            <div class="levvie-table-row" style="animation-delay: ${index * 0.05}s">
                                <div class="levvie-table-cell levvie-cell-item">
                                    <div class="levvie-item-name">${item.name}</div>
                                    ${item.notes ? `<div class="levvie-item-notes-sm">${item.notes}</div>` : ''}
                                </div>
                                <div class="levvie-table-cell levvie-cell-quantity">${item.quantity}x</div>
                                <div class="levvie-table-cell levvie-cell-price">MK ${item.price.toFixed(2)}</div>
                                <div class="levvie-table-cell levvie-cell-total">MK ${(item.price * item.quantity).toFixed(2)}</div>
                            </div>
                        `).join('')}
                    </div>
                </div>
                
                <div class="levvie-details-section">
                    <h4 class="levvie-section-title">
                        <i class="fas fa-file-invoice-dollar"></i>
                        Order Summary
                    </h4>
                    <div class="levvie-summary-table">
                        <div class="levvie-summary-row">
                            <span class="levvie-summary-label">Subtotal</span>
                            <span class="levvie-summary-value">MK ${subtotal.toFixed(2)}</span>
                        </div>
                        <div class="levvie-summary-row">
                            <span class="levvie-summary-label">Delivery Fee</span>
                            <span class="levvie-summary-value">MK ${deliveryFee.toFixed(2)}</span>
                        </div>
                        <div class="levvie-summary-row levvie-summary-total">
                            <span class="levvie-summary-label">Total Amount</span>
                            <span class="levvie-summary-value">MK ${total.toFixed(2)}</span>
                        </div>
                    </div>
                </div>
                
                <div class="levvie-order-actions-modal">
                    <button class="levvie-btn levvie-btn-primary levvie-reorder-modal" data-order-id="${orderId}">
                        <i class="fas fa-redo"></i>
                        Reorder This Order
                    </button>
                </div>
            </div>
        `;
        
        // Update modal title
        document.getElementById('levvieModalTitle').textContent = `Order #${orderData.id}`;
        
        // Add reorder functionality
        modalBody.querySelector('.levvie-reorder-modal').addEventListener('click', function() {
            const reorderForm = document.querySelector(`[data-order-id="${orderId}"]`)?.closest('.levvie-reorder-form');
            if (reorderForm) {
                reorderForm.submit();
            }
        });
        
        // Add CSS for modal content
        if (!document.querySelector('#levvie-modal-styles')) {
            const style = document.createElement('style');
            style.id = 'levvie-modal-styles';
            style.textContent = `
                .levvie-modal-loading {
                    text-align: center;
                    padding: 48px 24px;
                }
                
                .levvie-modal-spinner {
                    width: 40px;
                    height: 40px;
                    border: 3px solid var(--neutral-200);
                    border-top-color: var(--primary-500);
                    border-radius: 50%;
                    animation: levvie-spin 1s linear infinite;
                    margin: 0 auto 16px;
                }
                
                .levvie-order-details {
                    padding: 8px;
                }
                
                .levvie-details-header {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    margin-bottom: 24px;
                    padding-bottom: 16px;
                    border-bottom: 1px solid var(--neutral-200);
                }
                
                .levvie-order-detail-id {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    font-weight: 600;
                    color: var(--neutral-900);
                }
                
                .levvie-order-detail-id i {
                    color: var(--primary-500);
                }
                
                .levvie-order-detail-status {
                    padding: 4px 12px;
                    border-radius: 20px;
                    font-size: 12px;
                    font-weight: 600;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }
                
                .levvie-order-detail-status.pending {
                    background: rgba(255, 193, 7, 0.1);
                    color: var(--warning);
                    border: 1px solid rgba(255, 193, 7, 0.2);
                }
                
                .levvie-order-detail-status.confirmed {
                    background: rgba(33, 150, 243, 0.1);
                    color: var(--info);
                    border: 1px solid rgba(33, 150, 243, 0.2);
                }
                
                .levvie-order-detail-status.preparing {
                    background: rgba(255, 152, 0, 0.1);
                    color: var(--primary-500);
                    border: 1px solid rgba(255, 152, 0, 0.2);
                }
                
                .levvie-order-detail-status.delivered {
                    background: rgba(76, 175, 80, 0.1);
                    color: var(--success);
                    border: 1px solid rgba(76, 175, 80, 0.2);
                }
                
                .levvie-details-section {
                    margin-bottom: 24px;
                }
                
                .levvie-section-title {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    font-size: 14px;
                    font-weight: 600;
                    color: var(--neutral-900);
                    margin: 0 0 12px;
                    text-transform: uppercase;
                    letter-spacing: 0.5px;
                }
                
                .levvie-section-title i {
                    color: var(--primary-500);
                }
                
                .levvie-details-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
                    gap: 16px;
                    background: var(--neutral-50);
                    padding: 16px;
                    border-radius: 12px;
                    border: 1px solid var(--neutral-200);
                }
                
                .levvie-detail-item {
                    display: flex;
                    flex-direction: column;
                    gap: 4px;
                }
                
                .levvie-detail-label {
                    display: flex;
                    align-items: center;
                    gap: 8px;
                    font-size: 12px;
                    color: var(--neutral-600);
                    font-weight: 500;
                }
                
                .levvie-detail-label i {
                    color: var(--primary-500);
                    font-size: 12px;
                }
                
                .levvie-detail-value {
                    font-weight: 600;
                    color: var(--neutral-900);
                }
                
                .levvie-detail-hint {
                    font-size: 12px;
                    color: var(--neutral-500);
                }
                
                .levvie-items-table {
                    background: var(--neutral-50);
                    border-radius: 12px;
                    border: 1px solid var(--neutral-200);
                    overflow: hidden;
                }
                
                .levvie-table-row {
                    display: grid;
                    grid-template-columns: 2fr 1fr 1fr 1fr;
                    gap: 16px;
                    padding: 12px 16px;
                    border-bottom: 1px solid var(--neutral-200);
                    animation: levvie-fadeInUp 0.3s ease-out forwards;
                    opacity: 0;
                }
                
                .levvie-table-row:last-child {
                    border-bottom: none;
                }
                
                .levvie-table-row:hover {
                    background: var(--neutral-100);
                }
                
                .levvie-table-cell {
                    display: flex;
                    align-items: center;
                }
                
                .levvie-cell-item {
                    flex-direction: column;
                    align-items: flex-start;
                    gap: 4px;
                }
                
                .levvie-item-notes-sm {
                    font-size: 12px;
                    color: var(--neutral-600);
                    font-style: italic;
                }
                
                .levvie-cell-quantity,
                .levvie-cell-price,
                .levvie-cell-total {
                    font-weight: 500;
                }
                
                .levvie-cell-total {
                    font-weight: 600;
                    color: var(--primary-600);
                }
                
                .levvie-summary-table {
                    background: var(--neutral-50);
                    border-radius: 12px;
                    border: 1px solid var(--neutral-200);
                    padding: 16px;
                }
                
                .levvie-summary-row {
                    display: flex;
                    justify-content: space-between;
                    align-items: center;
                    padding: 8px 0;
                }
                
                .levvie-summary-row:not(:last-child) {
                    border-bottom: 1px dashed var(--neutral-300);
                }
                
                .levvie-summary-total {
                    font-size: 18px;
                    font-weight: 700;
                    color: var(--primary-600);
                    padding-top: 12px;
                    margin-top: 12px;
                    border-top: 2px solid var(--neutral-300);
                }
                
                .levvie-order-actions-modal {
                    display: flex;
                    justify-content: center;
                    margin-top: 24px;
                }
            `;
            document.head.appendChild(style);
        }
        
    } catch (error) {
        console.error('Error loading order details:', error);
        levvieShowToast('Failed to load order details', 'error');
        
        const modalBody = document.getElementById('levvieModalBody');
        modalBody.innerHTML = `
            <div class="levvie-error-state">
                <i class="fas fa-exclamation-triangle"></i>
                <h4>Unable to Load Details</h4>
                <p>There was an error loading the order details. Please try again.</p>
                <button class="levvie-btn levvie-btn-outline" onclick="levvieShowOrderDetails('${orderId}')">
                    <i class="fas fa-redo"></i>
                    Retry
                </button>
            </div>
        `;
    }
}

function initLevvieModals() {
    console.log('🪟 Initializing modals...');
    
    const modal = document.getElementById('levvieOrderDetailsModal');
    const closeBtn = document.getElementById('levvieModalClose');
    const closeModalBtn = document.getElementById('levvieCloseModal');
    const printBtn = document.getElementById('levviePrintInvoice');
    
    // Close modal on close button click
    if (closeBtn) {
        closeBtn.addEventListener('click', () => {
            levvieCloseModal();
        });
    }
    
    // Close modal on close button click
    if (closeModalBtn) {
        closeModalBtn.addEventListener('click', () => {
            levvieCloseModal();
        });
    }
    
    // Close modal on outside click
    modal.addEventListener('click', (e) => {
        if (e.target.classList.contains('levvie-modal-backdrop')) {
            levvieCloseModal();
        }
    });
    
    // Close on Escape key
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && modal.classList.contains('show')) {
            levvieCloseModal();
        }
    });
    
    // Print invoice
    if (printBtn) {
        printBtn.addEventListener('click', () => {
            window.print();
            levvieShowToast('Print dialog opened', 'info');
        });
    }
}

function levvieCloseModal() {
    const modal = document.getElementById('levvieOrderDetailsModal');
    modal.classList.remove('show');
}

function initLevvieCancelOrders() {
    console.log('❌ Initializing cancel orders...');
    
    const cancelButtons = document.querySelectorAll('.levvie-cancel-order');
    
    cancelButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            createRippleEffect(e, this);
            const orderId = this.dataset.orderId;
            levvieConfirmCancelOrder(orderId, this);
        });
    });
}

function levvieConfirmCancelOrder(orderId, button) {
    // Create confirmation modal
    const confirmationHTML = `
        <div class="levvie-confirmation-modal">
            <div class="levvie-confirmation-icon">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <h4 class="levvie-confirmation-title">Cancel Order?</h4>
            <p class="levvie-confirmation-message">
                Are you sure you want to cancel order #${orderId}? 
                This action cannot be undone.
            </p>
            <div class="levvie-confirmation-actions">
                <button class="levvie-btn levvie-btn-secondary levvie-confirm-no">
                    Keep Order
                </button>
                <button class="levvie-btn levvie-btn-error levvie-confirm-yes">
                    Yes, Cancel Order
                </button>
            </div>
        </div>
    `;
    
    // Show modal
    const modal = document.getElementById('levvieOrderDetailsModal');
    const modalBody = document.getElementById('levvieModalBody');
    const oldContent = modalBody.innerHTML;
    const modalTitle = document.getElementById('levvieModalTitle');
    const oldTitle = modalTitle.textContent;
    
    modalTitle.textContent = 'Confirm Cancellation';
    modalBody.innerHTML = confirmationHTML;
    modal.classList.add('show');
    
    // Add confirmation CSS
    if (!document.querySelector('#levvie-confirmation-styles')) {
        const style = document.createElement('style');
        style.id = 'levvie-confirmation-styles';
        style.textContent = `
            .levvie-confirmation-modal {
                text-align: center;
                padding: 32px 24px;
            }
            
            .levvie-confirmation-icon {
                width: 80px;
                height: 80px;
                background: rgba(244, 67, 54, 0.1);
                border-radius: 50%;
                display: flex;
                align-items: center;
                justify-content: center;
                margin: 0 auto 24px;
                color: var(--error);
                font-size: 32px;
            }
            
            .levvie-confirmation-title {
                font-size: 20px;
                font-weight: 600;
                color: var(--neutral-900);
                margin: 0 0 12px;
            }
            
            .levvie-confirmation-message {
                color: var(--neutral-600);
                line-height: 1.6;
                margin-bottom: 32px;
                max-width: 400px;
                margin-left: auto;
                margin-right: auto;
            }
            
            .levvie-confirmation-actions {
                display: flex;
                gap: 12px;
                justify-content: center;
            }
            
            .levvie-btn-error {
                background: linear-gradient(135deg, var(--error), #f44336);
                color: white;
                border: none;
            }
            
            .levvie-btn-error:hover {
                background: linear-gradient(135deg, #f44336, #d32f2f);
                transform: translateY(-2px);
                box-shadow: 0 4px 16px rgba(244, 67, 54, 0.3);
            }
        `;
        document.head.appendChild(style);
    }
    
    // Handle confirmation
    modalBody.querySelector('.levvie-confirm-no').addEventListener('click', () => {
        modalTitle.textContent = oldTitle;
        modalBody.innerHTML = oldContent;
        levvieCloseModal();
    });
    
    modalBody.querySelector('.levvie-confirm-yes').addEventListener('click', async () => {
        // Show loading state
        modalBody.innerHTML = `
            <div class="levvie-modal-loading">
                <div class="levvie-modal-spinner"></div>
                <p>Cancelling order...</p>
            </div>
        `;
        
        // Simulate API call
        await new Promise(resolve => setTimeout(resolve, 1500));
        
        // Update UI
        const orderCard = document.querySelector(`[data-order-id="${orderId}"]`)?.closest('.levvie-order-card');
        if (orderCard) {
            // Update status
            const statusBadge = orderCard.querySelector('.levvie-order-status-badge');
            statusBadge.className = 'levvie-order-status-badge levvie-status-cancelled';
            statusBadge.innerHTML = `
                <span class="levvie-order-status-dot"></span>
                <span class="levvie-order-status-text">Cancelled</span>
            `;
            
            // Update data attribute
            orderCard.dataset.status = 'cancelled';
            
            // Remove cancel button
            const cancelBtn = orderCard.querySelector('.levvie-cancel-order');
            if (cancelBtn) {
                cancelBtn.remove();
            }
            
            // Add animation
            orderCard.style.animation = 'none';
            setTimeout(() => {
                orderCard.style.animation = 'levvie-cardAppear 0.5s ease-out';
            }, 10);
        }
        
        // Close modal and show success
        levvieCloseModal();
        levvieShowToast('Order cancelled successfully', 'success');
        
        // Vibrate on mobile
        if ('vibrate' in navigator) {
            navigator.vibrate([100, 50, 100]);
        }
    });
}

function initLevvieAlerts() {
    console.log('🔔 Initializing alerts...');
    
    // Get all alert close buttons
    const closeButtons = document.querySelectorAll('.levvie-alert-close');
    
    closeButtons.forEach(button => {
        // Remove any existing event listeners first
        button.replaceWith(button.cloneNode(true));
    });
    
    // Get fresh references after cloning
    const freshCloseButtons = document.querySelectorAll('.levvie-alert-close');
    
    freshCloseButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            console.log('Close button clicked!');
            e.preventDefault();
            e.stopPropagation();
            
            // Find the alert container - go up two levels (button → alert → container)
            const alert = this.closest('.levvie-alert-container');
            console.log('Found alert container:', alert);
            
            if (alert) {
                console.log('Removing alert...');
                // Add fade out animation
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px) scale(0.95)';
                alert.style.transition = 'all 0.3s ease';
                
                // Remove after animation completes
                setTimeout(() => {
                    if (alert && alert.parentNode) {
                        console.log('Actually removing from DOM');
                        alert.remove();
                    }
                }, 300);
            } else {
                console.log('No alert container found, trying alternative...');
                // Try alternative approach
                const alertAlt = this.closest('.levvie-alert')?.parentNode;
                if (alertAlt && alertAlt.classList.contains('levvie-alert-container')) {
                    alertAlt.style.opacity = '0';
                    alertAlt.style.transform = 'translateY(-20px) scale(0.95)';
                    alertAlt.style.transition = 'all 0.3s ease';
                    
                    setTimeout(() => {
                        if (alertAlt && alertAlt.parentNode) {
                            alertAlt.remove();
                        }
                    }, 300);
                }
            }
        });
        
        // Make sure button is clickable
        button.style.cursor = 'pointer';
        button.style.pointerEvents = 'auto';
    });
    
    // Auto-hide alerts after 5 seconds
    const alerts = document.querySelectorAll('.levvie-alert-container');
    console.log(`Found ${alerts.length} alert containers for auto-hide`);
    
    alerts.forEach(alert => {
        setTimeout(() => {
            if (alert && alert.parentNode) {
                console.log('Auto-hiding alert...');
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-20px) scale(0.95)';
                alert.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    if (alert && alert.parentNode) {
                        alert.remove();
                    }
                }, 300);
            }
        }, 5000);
    });
    
    // Alternative: Add event listener directly to the container for testing
    const alertContainers = document.querySelectorAll('.levvie-alert-container');
    alertContainers.forEach(container => {
        // Make sure container is clickable
        container.style.pointerEvents = 'auto';
        
        // Add direct click handler as backup
        container.addEventListener('click', function(e) {
            if (e.target.classList.contains('levvie-alert-close') || 
                e.target.closest('.levvie-alert-close')) {
                console.log('Direct container click handler triggered');
                this.style.opacity = '0';
                this.style.transform = 'translateY(-20px) scale(0.95)';
                this.style.transition = 'all 0.3s ease';
                
                setTimeout(() => {
                    if (this.parentNode) {
                        this.remove();
                    }
                }, 300);
            }
        });
    });
}

function initLevvieAnimations() {
    console.log('✨ Initializing animations...');
    
    // Add scroll animations with Intersection Observer
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('levvie-animated');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);
    
    // Observe all order cards
    document.querySelectorAll('.levvie-order-card').forEach(card => {
        observer.observe(card);
    });
    
    // Add hover effects
    document.querySelectorAll('.levvie-order-card').forEach(card => {
        card.addEventListener('mouseenter', () => {
            card.style.transform = 'translateY(-8px) scale(1.02)';
        });
        
        card.addEventListener('mouseleave', () => {
            card.style.transform = 'translateY(-4px) scale(1)';
        });
    });
}

function initLevvieSorting() {
    console.log('🔀 Sorting initialized');
    // Already handled in initLevvieFilters
}

function initLevvieLoadMore() {
    console.log('⬇️ Initializing load more...');
    
    const loadMoreBtn = document.getElementById('levvieLoadMoreBtn');
    
    if (loadMoreBtn) {
        loadMoreBtn.addEventListener('click', async function() {
            // Show loading state
            const originalContent = this.innerHTML;
            this.innerHTML = `
                <i class="fas fa-spinner fa-spin levvie-btn-icon"></i>
                <span class="levvie-btn-text">Loading...</span>
            `;
            this.disabled = true;
            
            // Show loading indicator
            const loadingIndicator = document.getElementById('levvieLoadingIndicator');
            loadingIndicator.style.display = 'block';
            
            // Simulate API call
            await new Promise(resolve => setTimeout(resolve, 2000));
            
            // In a real app, you would fetch more orders here
            // For now, we'll just show a toast
            levvieShowToast('No more orders to load', 'info');
            
            // Hide load more button
            this.style.opacity = '0';
            this.style.transform = 'translateY(20px)';
            setTimeout(() => {
                this.style.display = 'none';
            }, 300);
            
            // Hide loading indicator
            loadingIndicator.style.display = 'none';
        });
    }
}

function initLevvieInteractions() {
    console.log('🎮 Initializing interactions...');
    
    // Add ripple effect to all buttons
    document.querySelectorAll('.levvie-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            createRippleEffect(e, this);
        });
    });
    
    // Add keyboard navigation
    document.addEventListener('keydown', (e) => {
        // Focus trap in modal
        const modal = document.getElementById('levvieOrderDetailsModal');
        if (modal.classList.contains('show')) {
            const focusableElements = modal.querySelectorAll(
                'button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])'
            );
            
            if (e.key === 'Tab') {
                e.preventDefault();
                
                const firstElement = focusableElements[0];
                const lastElement = focusableElements[focusableElements.length - 1];
                
                if (e.shiftKey) {
                    if (document.activeElement === firstElement) {
                        lastElement.focus();
                    }
                } else {
                    if (document.activeElement === lastElement) {
                        firstElement.focus();
                    }
                }
            }
        }
    });
}

function initLevvieSmoothScroll() {
    console.log('🌀 Initializing smooth scroll...');
    
    // Add smooth scroll to top button
    const scrollTopBtn = document.createElement('button');
    scrollTopBtn.className = 'levvie-scroll-top';
    scrollTopBtn.innerHTML = '<i class="fas fa-arrow-up"></i>';
    scrollTopBtn.style.cssText = `
        position: fixed;
        bottom: 24px;
        right: 24px;
        width: 48px;
        height: 48px;
        background: var(--primary-500);
        color: white;
        border: none;
        border-radius: 50%;
        box-shadow: var(--levvie-shadow-lg);
        cursor: pointer;
        z-index: 1000;
        opacity: 0;
        transform: translateY(20px);
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 18px;
    `;
    document.body.appendChild(scrollTopBtn);
    
    // Show/hide scroll button
    window.addEventListener('scroll', () => {
        if (window.scrollY > 300) {
            scrollTopBtn.style.opacity = '1';
            scrollTopBtn.style.transform = 'translateY(0)';
        } else {
            scrollTopBtn.style.opacity = '0';
            scrollTopBtn.style.transform = 'translateY(20px)';
        }
    });
    
    // Scroll to top
    scrollTopBtn.addEventListener('click', () => {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });
}

function createRippleEffect(event, element) {
    const ripple = document.createElement('span');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.cssText = `
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.5);
        transform: scale(0);
        animation: levvie-ripple 0.6s linear;
        width: ${size}px;
        height: ${size}px;
        top: ${y}px;
        left: ${x}px;
        pointer-events: none;
    `;
    
    element.style.position = 'relative';
    element.style.overflow = 'hidden';
    element.appendChild(ripple);
    
    setTimeout(() => {
        ripple.remove();
    }, 600);
    
    // Add ripple animation
    if (!document.querySelector('#levvie-ripple-styles')) {
        const style = document.createElement('style');
        style.id = 'levvie-ripple-styles';
        style.textContent = `
            @keyframes levvie-ripple {
                to {
                    transform: scale(4);
                    opacity: 0;
                }
            }
        `;
        document.head.appendChild(style);
    }
}

function levvieShowToast(message, type = 'info') {
    // Create toast container if it doesn't exist
    let container = document.querySelector('.levvie-toast-container');
    if (!container) {
        container = document.createElement('div');
        container.className = 'levvie-toast-container';
        container.style.cssText = `
            position: fixed;
            bottom: 24px;
            right: 24px;
            z-index: 9999;
            display: flex;
            flex-direction: column;
            gap: 12px;
            max-width: 400px;
        `;
        document.body.appendChild(container);
    }
    
    // Create toast
    const toast = document.createElement('div');
    toast.className = `levvie-toast levvie-toast-${type}`;
    toast.style.cssText = `
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 16px 20px;
        background: white;
        border-radius: var(--levvie-radius-lg);
        box-shadow: var(--levvie-shadow-xl);
        animation: levvie-toastIn 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        max-width: 350px;
        border-left: 4px solid;
        border-left-color: ${getToastColor(type)};
        transform-origin: right center;
    `;
    
    toast.innerHTML = `
        <i class="fas ${getToastIcon(type)} levvie-toast-icon"></i>
        <span class="levvie-toast-message">${message}</span>
        <button class="levvie-toast-close">&times;</button>
    `;
    
    // Add to container
    container.appendChild(toast);
    
    // Add close functionality
    const closeBtn = toast.querySelector('.levvie-toast-close');
    closeBtn.style.cssText = `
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
        margin-left: auto;
        flex-shrink: 0;
        border-radius: var(--levvie-radius-full);
        transition: all 0.2s ease;
    `;
    
    closeBtn.addEventListener('mouseenter', () => {
        closeBtn.style.background = 'var(--neutral-100)';
        closeBtn.style.color = 'var(--neutral-900)';
    });
    
    closeBtn.addEventListener('mouseleave', () => {
        closeBtn.style.background = 'none';
        closeBtn.style.color = 'var(--neutral-500)';
    });
    
    closeBtn.addEventListener('click', () => {
        toast.style.animation = 'levvie-toastOut 0.3s cubic-bezier(0.4, 0, 0.2, 1) forwards';
        setTimeout(() => {
            if (toast.parentNode) {
                toast.remove();
            }
        }, 300);
    });
    
    // Auto-remove after 4 seconds
    setTimeout(() => {
        if (toast.parentNode) {
            toast.style.animation = 'levvie-toastOut 0.3s cubic-bezier(0.4, 0, 0.2, 1) forwards';
            setTimeout(() => {
                if (toast.parentNode) {
                    toast.remove();
                }
            }, 300);
        }
    }, 4000);
    
    // Add toast animations
    if (!document.querySelector('#levvie-toast-styles')) {
        const style = document.createElement('style');
        style.id = 'levvie-toast-styles';
        style.textContent = `
            @keyframes levvie-toastIn {
                from {
                    opacity: 0;
                    transform: translateX(100%) scale(0.8);
                }
                to {
                    opacity: 1;
                    transform: translateX(0) scale(1);
                }
            }
            
            @keyframes levvie-toastOut {
                from {
                    opacity: 1;
                    transform: translateX(0) scale(1);
                }
                to {
                    opacity: 0;
                    transform: translateX(100%) scale(0.8);
                }
            }
            
            .levvie-toast-icon {
                font-size: 18px;
                flex-shrink: 0;
            }
            
            .levvie-toast-success .levvie-toast-icon { color: var(--success); }
            .levvie-toast-error .levvie-toast-icon { color: var(--error); }
            .levvie-toast-warning .levvie-toast-icon { color: var(--warning); }
            .levvie-toast-info .levvie-toast-icon { color: var(--info); }
            
            .levvie-toast-message {
                flex: 1;
                font-size: 14px;
                font-weight: 500;
                color: var(--neutral-800);
            }
        `;
        document.head.appendChild(style);
    }
}

function getToastIcon(type) {
    switch (type) {
        case 'success': return 'fa-check-circle';
        case 'error': return 'fa-exclamation-circle';
        case 'warning': return 'fa-exclamation-triangle';
        default: return 'fa-info-circle';
    }
}

function getToastColor(type) {
    switch (type) {
        case 'success': return 'var(--success)';
        case 'error': return 'var(--error)';
        case 'warning': return 'var(--warning)';
        default: return 'var(--info)';
    }
}

// Export for global use
window.initLevvieOrderHistory = initLevvieOrderHistory;
window.levvieShowToast = levvieShowToast;