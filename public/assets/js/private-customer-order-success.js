/**
 * Order Success Page - Premium Interactive Experience
 * Google Material Design Inspired
 */

class OrderSuccessManager {
    constructor() {
        this.orderData = this.loadOrderData();
        this.animationTimer = null;
        this.init();
    }

    init() {
        console.log('🎉 Order Success Page Initialized');
        
        // Load and display order data
        this.displayOrderDetails();
        
        // Initialize animations
        this.initAnimations();
        
        // Initialize interactive elements
        this.initInteractiveElements();
        
        // Initialize share functionality
        this.initShareFunctionality();
        
        // Track page view
        this.trackPageView();
        
        // Clear any localStorage cart data
        this.cleanupCartData();
        
        // Load jsPDF library if not already loaded
        this.loadJsPDF();
    }

    loadJsPDF() {
        // Check if jsPDF is already loaded
        if (typeof jsPDF !== 'undefined') {
            console.log('jsPDF already loaded');
            return;
        }
        
        // Load jsPDF library
        const script = document.createElement('script');
        script.src = 'https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js';
        script.onload = () => {
            console.log('jsPDF loaded successfully');
        };
        script.onerror = () => {
            console.error('Failed to load jsPDF');
            this.showNotification('Failed to load PDF library. Generating HTML receipt instead.', 'error');
        };
        document.head.appendChild(script);
    }

    loadOrderData() {
        // Get order data from PHP variables
        const orderIdElement = document.getElementById('orderId');
        const totalAmountElement = document.getElementById('totalAmount');
        const subtotalElement = document.getElementById('subtotal');
        const deliveryElement = document.getElementById('delivery');
        const taxElement = document.getElementById('tax');
        
        let orderData = {
            orderId: orderIdElement ? orderIdElement.textContent.trim() : null,
            totalAmount: 0,
            subtotal: 0,
            delivery: 0,
            tax: 0,
            items: [],
            timestamp: new Date().toISOString()
        };

        // Get amounts from page elements - FIXED REGEX
        if (totalAmountElement) {
            const totalText = totalAmountElement.textContent.trim();
            // Fix regex to handle numbers with commas (e.g., 15,000.00)
            const totalMatch = totalText.match(/MK([\d,]+\.\d{2})/);
            if (totalMatch) {
                orderData.totalAmount = parseFloat(totalMatch[1].replace(/,/g, ''));
            }
        }

        if (subtotalElement) {
            const subtotalText = subtotalElement.textContent.trim();
            const subtotalMatch = subtotalText.match(/MK([\d,]+\.\d{2})/);
            if (subtotalMatch) {
                orderData.subtotal = parseFloat(subtotalMatch[1].replace(/,/g, ''));
            }
        }

        if (deliveryElement) {
            const deliveryText = deliveryElement.textContent.trim();
            const deliveryMatch = deliveryText.match(/MK([\d,]+\.\d{2})/);
            if (deliveryMatch) {
                orderData.delivery = parseFloat(deliveryMatch[1].replace(/,/g, ''));
            }
        }

        if (taxElement) {
            const taxText = taxElement.textContent.trim();
            const taxMatch = taxText.match(/MK([\d,]+\.\d{2})/);
            if (taxMatch) {
                orderData.tax = parseFloat(taxMatch[1].replace(/,/g, ''));
            }
        }

        // Try to get items from page - FIXED PRICE EXTRACTION
        const previewItems = document.querySelectorAll('.preview-item');
        if (previewItems.length > 0) {
            previewItems.forEach(item => {
                const name = item.querySelector('h4')?.textContent.trim();
                const quantityText = item.querySelector('.preview-item-qty')?.textContent;
                const priceText = item.querySelector('.preview-item-price')?.textContent;
                const totalText = item.querySelector('.preview-item-total')?.textContent;
                
                if (name && quantityText && priceText) {
                    const quantity = parseInt(quantityText.replace('Qty:', '').trim());
                    // Fix price regex to handle numbers with commas
                    const priceMatch = priceText.match(/MK([\d,]+\.\d{2})/);
                    const totalMatch = totalText.match(/MK([\d,]+\.\d{2})/);
                    
                    if (quantity && priceMatch) {
                        const price = parseFloat(priceMatch[1].replace(/,/g, ''));
                        const total = totalMatch ? parseFloat(totalMatch[1].replace(/,/g, '')) : quantity * price;
                        
                        orderData.items.push({
                            name: name,
                            quantity: quantity,
                            price: price, // This will now be the correct full price (e.g., 4500.00)
                            total: total
                        });
                    }
                }
            });
        }

        // Generate order ID if none exists (fallback)
        if (!orderData.orderId) {
            const sessionOrderId = sessionStorage.getItem('lastOrderId');
            if (sessionOrderId) {
                orderData.orderId = sessionOrderId;
            } else {
                orderData.orderId = 'ORD-' + Date.now().toString().slice(-8);
            }
        }

        console.log('Loaded order data:', orderData);
        return orderData;
    }

    displayOrderDetails() {
        // Data is already displayed by PHP, just verify
        console.log('Order ID:', this.orderData.orderId);
        console.log('Total Amount:', this.orderData.totalAmount);
        
        // Update timeline with real-time progress
        this.updateTimeline();
    }

    cleanupCartData() {
        // Clear cart data from localStorage and sessionStorage
        try {
            localStorage.removeItem('cart');
            sessionStorage.removeItem('lastOrderId');
            sessionStorage.removeItem('lastOrderTotal');
            console.log('Cart data cleaned up');
        } catch (e) {
            console.error('Error cleaning up cart data:', e);
        }
    }

    updateTimeline() {
        const timelineSteps = document.querySelectorAll('.timeline-step');
        let currentStep = 0;

        // Animate through steps
        const progressTimeline = () => {
            if (currentStep < timelineSteps.length) {
                timelineSteps.forEach((step, index) => {
                    if (index === currentStep) {
                        step.classList.add('active');
                        this.animateStep(step);
                    } else if (index < currentStep) {
                        step.classList.add('active');
                    } else {
                        step.classList.remove('active');
                    }
                });
                currentStep++;
                
                if (currentStep < timelineSteps.length) {
                    setTimeout(progressTimeline, 2000); // 2 seconds per step
                }
            }
        };

        // Start timeline animation
        setTimeout(progressTimeline, 1000);
    }

    animateStep(stepElement) {
        const icon = stepElement.querySelector('.timeline-icon');
        if (icon) {
            icon.style.animation = 'none';
            setTimeout(() => {
                icon.style.animation = 'pulse 0.6s ease';
            }, 10);
        }
    }

    initAnimations() {
        // Ripple effect on success icon
        const successIcon = document.querySelector('.success-icon-circle');
        if (successIcon) {
            this.createRippleEffect(successIcon);
        }

        // Floating particles animation
        this.animateParticles();

        // Confetti celebration
        this.celebrateConfetti();

        // Progress bar animation
        this.animateProgressBars();
    }

    createRippleEffect(element) {
        setInterval(() => {
            const ripple = document.createElement('div');
            ripple.className = 'success-ripple';
            element.appendChild(ripple);
            
            setTimeout(() => {
                if (ripple.parentNode === element) {
                    element.removeChild(ripple);
                }
            }, 2000);
        }, 1500);
    }

    animateParticles() {
        const particles = document.querySelectorAll('.particle');
        particles.forEach((particle, index) => {
            particle.style.animationDelay = `${index * 3}s`;
        });
    }

    celebrateConfetti() {
        const confettiContainer = document.querySelector('.confetti-container');
        if (!confettiContainer) return;

        // Create initial confetti
        for (let i = 0; i < 15; i++) {
            setTimeout(() => {
                this.createConfettiPiece();
            }, i * 100);
        }

        // Continue celebration
        this.animationTimer = setInterval(() => {
            if (Math.random() > 0.5) {
                this.createConfettiPiece();
            }
        }, 3000);
    }

    createConfettiPiece() {
        const confetti = document.createElement('div');
        confetti.className = 'confetti';
        
        // Random position
        const left = Math.random() * 100;
        confetti.style.left = `${left}%`;
        
        // Random size
        const size = 5 + Math.random() * 10;
        confetti.style.width = `${size}px`;
        confetti.style.height = `${size}px`;
        
        // Random color
        const colors = [
            'var(--confetti-1)',
            'var(--confetti-2)',
            'var(--confetti-3)',
            'var(--confetti-4)',
            'var(--confetti-5)'
        ];
        const color = colors[Math.floor(Math.random() * colors.length)];
        confetti.style.background = color;
        
        // Random animation
        const duration = 3 + Math.random() * 2;
        const delay = Math.random() * 5;
        confetti.style.animation = `confetti-fall ${duration}s linear ${delay}s infinite`;
        
        const container = document.querySelector('.confetti-container');
        if (container) {
            container.appendChild(confetti);
            
            // Remove after animation
            setTimeout(() => {
                if (confetti.parentNode === container) {
                    container.removeChild(confetti);
                }
            }, (duration + delay) * 1000);
        }
    }

    animateProgressBars() {
        const progressBars = document.querySelectorAll('.progress-fill');
        progressBars.forEach(bar => {
            const targetWidth = bar.style.width;
            bar.style.width = '0%';
            
            setTimeout(() => {
                bar.style.transition = 'width 2s ease-in-out';
                bar.style.width = targetWidth;
            }, 500);
        });
    }

    initInteractiveElements() {
        // Hover effects for cards
        this.initCardHoverEffects();
        
        // Button interactions
        this.initButtonInteractions();
        
        // Copy order ID functionality
        this.initCopyOrderId();
    }

    initCardHoverEffects() {
        const cards = document.querySelectorAll('.glass-effect');
        cards.forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-4px)';
                card.style.boxShadow = '0 20px 40px rgba(0, 0, 0, 0.15)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
                card.style.boxShadow = 'var(--glass-shadow)';
            });
        });
    }

    initButtonInteractions() {
        const buttons = document.querySelectorAll('.btn-action, .share-btn, .step-link');
        buttons.forEach(button => {
            button.addEventListener('click', (e) => {
                this.createClickRipple(e);
            });
        });
    }

    createClickRipple(event) {
        const button = event.currentTarget;
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        
        const size = Math.max(rect.width, rect.height);
        const x = event.clientX - rect.left - size / 2;
        const y = event.clientY - rect.top - size / 2;
        
        ripple.style.cssText = `
            position: absolute;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.7);
            transform: scale(0);
            animation: ripple-animation 0.6s linear;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
        `;
        
        button.style.position = 'relative';
        button.style.overflow = 'hidden';
        button.appendChild(ripple);
        
        setTimeout(() => {
            if (ripple.parentNode === button) {
                button.removeChild(ripple);
            }
        }, 600);
    }

    initCopyOrderId() {
        const orderIdElement = document.getElementById('orderId');
        if (orderIdElement) {
            orderIdElement.style.cursor = 'pointer';
            orderIdElement.title = 'Click to copy order ID';
            
            orderIdElement.addEventListener('click', () => {
                const orderId = orderIdElement.textContent.trim();
                this.copyToClipboard(orderId);
                this.showCopyNotification();
            });
        }
    }

    copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            console.log('Order ID copied to clipboard:', text);
        }).catch(err => {
            console.error('Failed to copy:', err);
            // Fallback for older browsers
            const textArea = document.createElement('textarea');
            textArea.value = text;
            document.body.appendChild(textArea);
            textArea.select();
            document.execCommand('copy');
            document.body.removeChild(textArea);
        });
    }

    showCopyNotification() {
        const notification = document.createElement('div');
        notification.className = 'copy-notification';
        notification.innerHTML = `
            <i class="fas fa-check-circle"></i>
            <span>Order ID copied to clipboard!</span>
        `;
        
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            background: var(--success);
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10000;
            animation: slideIn 0.3s ease, slideOut 0.3s ease 2.7s;
            box-shadow: 0 4px 12px rgba(40, 167, 69, 0.3);
        `;
        
        document.body.appendChild(notification);
        
        setTimeout(() => {
            if (notification.parentNode) {
                notification.remove();
            }
        }, 3000);
        
        // Add animation styles if not present
        if (!document.querySelector('#notification-animations')) {
            const style = document.createElement('style');
            style.id = 'notification-animations';
            style.textContent = `
                @keyframes slideIn {
                    from {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateX(0);
                        opacity: 1;
                    }
                }
                
                @keyframes slideOut {
                    from {
                        transform: translateX(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateX(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
    }

    initShareFunctionality() {
        // Share buttons functionality
        window.shareOrder = (platform) => {
            const orderId = this.orderData.orderId;
            const total = this.orderData.totalAmount;
            const message = `I just ordered delicious food from Aunt Joy's Kitchen! Order ID: ${orderId}, Total: MK${total.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",")}`;
            const url = window.location.href;
            
            let shareUrl = '';
            
            switch (platform) {
                case 'whatsapp':
                    shareUrl = `https://wa.me/?text=${encodeURIComponent(message + ' ' + url)}`;
                    break;
                case 'facebook':
                    shareUrl = `https://www.facebook.com/sharer/sharer.php?u=${encodeURIComponent(url)}&quote=${encodeURIComponent(message)}`;
                    break;
                default:
                    return;
            }
            
            window.open(shareUrl, '_blank', 'width=600,height=400');
        };
        
        // Download receipt
        window.downloadReceipt = () => {
            this.generatePDFReceipt();
        };
    }

    generatePDFReceipt() {
        // Check if jsPDF is loaded
        if (typeof jsPDF === 'undefined') {
            console.warn('jsPDF not loaded, generating HTML receipt instead');
            this.generateHTMLReceipt();
            return;
        }

        try {
            // Get additional data from page
            let orderDate = new Date().toLocaleString('en-US', {
                year: 'numeric',
                month: 'long',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
            
            const orderDateElement = document.querySelector('.detail-row:nth-child(1) .detail-value');
            if (orderDateElement) {
                orderDate = orderDateElement.textContent.trim();
            }
            
            let paymentMethod = 'Cash';
            const paymentMethodElement = document.querySelector('.payment-method-badge');
            if (paymentMethodElement) {
                paymentMethod = paymentMethodElement.textContent.trim();
            }
            
            let customerName = 'Customer';
            const customerNameElement = document.querySelector('.success-text h2');
            if (customerNameElement) {
                const text = customerNameElement.textContent;
                const nameMatch = text.match(/Thank You, (.+)!/);
                if (nameMatch) {
                    customerName = nameMatch[1];
                }
            }

            // Create new PDF document
            const { jsPDF } = window.jspdf;
            const doc = new jsPDF({
                orientation: 'portrait',
                unit: 'mm',
                format: 'a4'
            });

            // Set document properties
            doc.setProperties({
                title: `Receipt - ${this.orderData.orderId}`,
                subject: 'Order Receipt',
                author: "Aunt Joy's Kitchen",
                keywords: 'receipt, order, invoice',
                creator: "Aunt Joy's Kitchen"
            });

            // Format number with commas
            const formatNumber = (num) => {
                return num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            };

            // Colors
            const primaryColor = [40, 167, 69]; // #28a745
            const darkColor = [33, 37, 41]; // #212529
            const lightColor = [248, 249, 250]; // #f8f9fa

            // ==================== HEADER ====================
            doc.setFillColor(...primaryColor);
            doc.rect(0, 0, 210, 40, 'F');
            
            // Restaurant Name
            doc.setTextColor(255, 255, 255);
            doc.setFontSize(24);
            doc.setFont('helvetica', 'bold');
            doc.text("Aunt Joy's Kitchen", 105, 15, { align: 'center' });
            
            // Tagline
            doc.setFontSize(12);
            doc.setFont('helvetica', 'normal');
            doc.text("Delicious Food, Delivered Fresh", 105, 22, { align: 'center' });
            
            // Receipt Title
            doc.setFontSize(16);
            doc.setFont('helvetica', 'bold');
            doc.text("ORDER RECEIPT", 105, 30, { align: 'center' });

            // ==================== RECEIPT NUMBER ====================
            doc.setTextColor(...darkColor);
            doc.setFontSize(14);
            doc.setFont('helvetica', 'bold');
            doc.text(`Receipt No: ${this.orderData.orderId}`, 20, 50);

            // ==================== CUSTOMER INFO ====================
            doc.setFillColor(...lightColor);
            doc.rect(20, 55, 170, 20, 'F');
            
            doc.setTextColor(...darkColor);
            doc.setFontSize(10);
            doc.setFont('helvetica', 'bold');
            doc.text("Customer:", 25, 62);
            doc.setFont('helvetica', 'normal');
            doc.text(customerName, 55, 62);
            
            doc.setFont('helvetica', 'bold');
            doc.text("Order Date:", 25, 68);
            doc.setFont('helvetica', 'normal');
            doc.text(orderDate, 55, 68);
            
            doc.setFont('helvetica', 'bold');
            doc.text("Payment Method:", 110, 62);
            doc.setFont('helvetica', 'normal');
            doc.text(paymentMethod, 155, 62);

            // ==================== ORDER ITEMS HEADER ====================
            doc.setFontSize(12);
            doc.setFont('helvetica', 'bold');
            doc.text("ORDER ITEMS", 20, 85);
            
            // Draw table header
            doc.setFillColor(...darkColor);
            doc.rect(20, 88, 170, 8, 'F');
            
            doc.setTextColor(255, 255, 255);
            doc.setFontSize(10);
            doc.text("Item", 25, 93.5);
            doc.text("Qty", 110, 93.5, { align: 'center' });
            doc.text("Unit Price", 140, 93.5, { align: 'right' });
            doc.text("Total", 180, 93.5, { align: 'right' });

            // ==================== ORDER ITEMS ====================
            let yPos = 100;
            doc.setTextColor(...darkColor);
            doc.setFont('helvetica', 'normal');
            
            this.orderData.items.forEach((item, index) => {
                // Alternate row colors
                if (index % 2 === 0) {
                    doc.setFillColor(255, 255, 255);
                } else {
                    doc.setFillColor(248, 249, 250);
                }
                doc.rect(20, yPos - 4, 170, 8, 'F');
                
                // Item name (truncate if too long)
                let itemName = item.name;
                if (itemName.length > 40) {
                    itemName = itemName.substring(0, 37) + '...';
                }
                doc.text(itemName, 25, yPos);
                
                // Quantity
                doc.text(item.quantity.toString(), 110, yPos, { align: 'center' });
                
                // Unit Price
                doc.text(`MK${formatNumber(item.price)}`, 140, yPos, { align: 'right' });
                
                // Total
                doc.text(`MK${formatNumber(item.quantity * item.price)}`, 180, yPos, { align: 'right' });
                
                yPos += 8;
            });

            // ==================== PAYMENT SUMMARY ====================
            yPos += 10;
            doc.setFontSize(12);
            doc.setFont('helvetica', 'bold');
            doc.text("PAYMENT SUMMARY", 20, yPos);
            yPos += 8;

            // Subtotal
            doc.setFont('helvetica', 'normal');
            doc.setFontSize(10);
            doc.text("Subtotal:", 25, yPos);
            doc.text(`MK${formatNumber(this.orderData.subtotal)}`, 180, yPos, { align: 'right' });
            yPos += 6;

            // Delivery Fee
            doc.text("Delivery Fee:", 25, yPos);
            doc.text(`MK${formatNumber(this.orderData.delivery)}`, 180, yPos, { align: 'right' });
            yPos += 6;

            // Tax
            doc.text("Tax (10%):", 25, yPos);
            doc.text(`MK${formatNumber(this.orderData.tax)}`, 180, yPos, { align: 'right' });
            yPos += 8;

            // Separator line
            doc.setDrawColor(200, 200, 200);
            doc.line(25, yPos, 180, yPos);
            yPos += 8;

            // Total Amount
            doc.setFontSize(12);
            doc.setFont('helvetica', 'bold');
            doc.text("Total Amount:", 25, yPos);
            doc.text(`MK${formatNumber(this.orderData.totalAmount)}`, 180, yPos, { align: 'right' });
            
            // Highlight total
            doc.setFillColor(...primaryColor);
            doc.rect(20, yPos - 6, 170, 10, 'F');
            
            doc.setTextColor(255, 255, 255);
            doc.text("Total Amount:", 25, yPos);
            doc.text(`MK${formatNumber(this.orderData.totalAmount)}`, 180, yPos, { align: 'right' });

            // ==================== FOOTER ====================
            yPos += 20;
            doc.setTextColor(...primaryColor);
            doc.setFontSize(12);
            doc.setFont('helvetica', 'italic');
            doc.text("Thank you for ordering with Aunt Joy's Kitchen!", 105, yPos, { align: 'center' });

            yPos += 15;
            doc.setTextColor(...darkColor);
            doc.setFontSize(8);
            doc.setFont('helvetica', 'normal');
            doc.text("For any queries, contact: support@auntjoys.com | +265 887 071 763", 105, yPos, { align: 'center' });
            
            yPos += 4;
            const generatedDate = new Date().toLocaleString();
            doc.text(`Receipt generated on ${generatedDate}`, 105, yPos, { align: 'center' });
            
            yPos += 4;
            doc.setFont('helvetica', 'italic');
            doc.text("Please keep this receipt for your records", 105, yPos, { align: 'center' });

            // ==================== SAVE PDF ====================
            const fileName = `receipt-${this.orderData.orderId.replace('#', '')}.pdf`;
            doc.save(fileName);
            
            this.showNotification('PDF receipt downloaded successfully!', 'success');
            
        } catch (error) {
            console.error('Error generating PDF:', error);
            this.showNotification('Failed to generate PDF. Generating HTML receipt instead.', 'error');
            this.generateHTMLReceipt();
        }
    }

    generateHTMLReceipt() {
        // Fallback HTML receipt generation
        const orderDate = new Date().toLocaleString('en-US', {
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        });
        
        let paymentMethod = 'Cash';
        const paymentMethodElement = document.querySelector('.payment-method-badge');
        if (paymentMethodElement) {
            paymentMethod = paymentMethodElement.textContent.trim();
        }
        
        let customerName = 'Customer';
        const customerNameElement = document.querySelector('.success-text h2');
        if (customerNameElement) {
            const text = customerNameElement.textContent;
            const nameMatch = text.match(/Thank You, (.+)!/);
            if (nameMatch) {
                customerName = nameMatch[1];
            }
        }

        // Format number with commas
        const formatNumber = (num) => {
            return num.toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        };

        // Create a simple HTML receipt for download
        const receiptContent = `
            <!DOCTYPE html>
            <html>
            <head>
                <title>Receipt - ${this.orderData.orderId}</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 20px; max-width: 600px; margin: 0 auto; }
                    .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #28a745; padding-bottom: 20px; }
                    .header h1 { color: #28a745; margin: 0; font-size: 24px; }
                    .header p { color: #666; margin: 5px 0; }
                    .section { margin-bottom: 25px; }
                    .section h2 { color: #333; border-bottom: 1px solid #ddd; padding-bottom: 5px; margin-bottom: 15px; font-size: 18px; }
                    .row { display: flex; justify-content: space-between; margin: 10px 0; padding: 5px 0; }
                    .items-table { width: 100%; border-collapse: collapse; margin: 15px 0; }
                    .items-table th { background: #f8f9fa; text-align: left; padding: 10px; border-bottom: 2px solid #ddd; }
                    .items-table td { padding: 10px; border-bottom: 1px solid #eee; }
                    .items-table tr:hover { background: #f8f9fa; }
                    .total { font-weight: bold; font-size: 1.2em; border-top: 2px solid #333; padding-top: 15px; margin-top: 20px; }
                    .footer { text-align: center; margin-top: 40px; color: #666; font-size: 0.9em; border-top: 1px solid #ddd; padding-top: 20px; }
                    .thank-you { text-align: center; font-size: 1.1em; color: #28a745; margin: 20px 0; font-style: italic; }
                    .customer-info { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
                    .receipt-number { text-align: center; margin-bottom: 20px; color: #666; }
                </style>
            </head>
            <body>
                <div class="header">
                    <h1>Aunt Joy's Kitchen</h1>
                    <p>Delicious Food, Delivered Fresh</p>
                    <p>Order Receipt</p>
                </div>
                
                <div class="receipt-number">
                    <strong>Receipt No:</strong> ${this.orderData.orderId}
                </div>
                
                <div class="customer-info">
                    <div class="row">
                        <span><strong>Customer:</strong></span>
                        <span>${customerName}</span>
                    </div>
                    <div class="row">
                        <span><strong>Order Date:</strong></span>
                        <span>${orderDate}</span>
                    </div>
                    <div class="row">
                        <span><strong>Payment Method:</strong></span>
                        <span>${paymentMethod}</span>
                    </div>
                </div>
                
                ${this.orderData.items.length > 0 ? `
                <div class="section">
                    <h2>Order Items</h2>
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Item</th>
                                <th>Qty</th>
                                <th>Unit Price (MK)</th>
                                <th>Total (MK)</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${this.orderData.items.map(item => `
                                <tr>
                                    <td>${item.name}</td>
                                    <td>${item.quantity}</td>
                                    <td style="text-align: right;">${formatNumber(item.price)}</td>
                                    <td style="text-align: right;">${formatNumber(item.quantity * item.price)}</td>
                                </tr>
                            `).join('')}
                        </tbody>
                    </table>
                </div>
                ` : ''}
                
                <div class="section">
                    <h2>Payment Summary</h2>
                    <div class="row">
                        <span>Subtotal:</span>
                        <span>MK${formatNumber(this.orderData.subtotal)}</span>
                    </div>
                    <div class="row">
                        <span>Delivery Fee:</span>
                        <span>MK${formatNumber(this.orderData.delivery)}</span>
                    </div>
                    <div class="row">
                        <span>Tax (10%):</span>
                        <span>MK${formatNumber(this.orderData.tax)}</span>
                    </div>
                    <div class="row total">
                        <span>Total Amount:</span>
                        <span><strong>MK${formatNumber(this.orderData.totalAmount)}</strong></span>
                    </div>
                </div>
                
                <div class="thank-you">
                    Thank you for ordering with Aunt Joy's Kitchen!
                </div>
                
                <div class="footer">
                    <p>For any queries, contact: support@auntjoys.com | +265 887 071 763</p>
                    <p>Receipt generated on ${new Date().toLocaleString()}</p>
                    <p><em>Please keep this receipt for your records</em></p>
                </div>
            </body>
            </html>
        `;
        
        // Create download link
        const blob = new Blob([receiptContent], { type: 'text/html' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `receipt-${this.orderData.orderId.replace('#', '')}.html`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
        
        this.showNotification('HTML receipt downloaded successfully!', 'success');
    }

    showNotification(message, type = 'success') {
        const notification = document.createElement('div');
        notification.className = `global-notification notification-${type}`;
        
        const icons = {
            success: 'check-circle',
            error: 'exclamation-circle',
            info: 'info-circle'
        };
        
        notification.innerHTML = `
            <i class="fas fa-${icons[type] || 'info-circle'}"></i>
            <span>${message}</span>
        `;
        
        notification.style.cssText = `
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: ${type === 'success' ? '#28a745' : type === 'error' ? '#dc3545' : '#007bff'};
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            gap: 10px;
            z-index: 10000;
            animation: slideInUp 0.3s ease;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.2);
        `;
        
        document.body.appendChild(notification);
        
        // Add animation styles if not present
        if (!document.querySelector('#notification-animations-slide')) {
            const style = document.createElement('style');
            style.id = 'notification-animations-slide';
            style.textContent = `
                @keyframes slideInUp {
                    from {
                        transform: translateY(100%);
                        opacity: 0;
                    }
                    to {
                        transform: translateY(0);
                        opacity: 1;
                    }
                }
                @keyframes slideOutDown {
                    from {
                        transform: translateY(0);
                        opacity: 1;
                    }
                    to {
                        transform: translateY(100%);
                        opacity: 0;
                    }
                }
            `;
            document.head.appendChild(style);
        }
        
        setTimeout(() => {
            notification.style.animation = 'slideOutDown 0.3s ease';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }, 3000);
    }

    trackPageView() {
        // Send analytics event
        const analyticsData = {
            event: 'order_success_view',
            order_id: this.orderData.orderId,
            total_amount: this.orderData.totalAmount,
            timestamp: new Date().toISOString(),
            user_id: this.getUserId()
        };
        
        console.log('Analytics Event:', analyticsData);
        
        // In production, you would send this to your analytics service
        // Example: fetch('/api/analytics', { method: 'POST', body: JSON.stringify(analyticsData) });
    }

    getUserId() {
        // Get user ID from session or localStorage
        return sessionStorage.getItem('user_id') || localStorage.getItem('user_id') || 'anonymous';
    }

    cleanup() {
        // Clear animation intervals
        if (this.animationTimer) {
            clearInterval(this.animationTimer);
        }
        
        // Remove event listeners
        const cleanupElements = document.querySelectorAll('[data-cleanup]');
        cleanupElements.forEach(el => {
            el.removeEventListener('click', this.handleClick);
        });
    }
}

// Initialize on page load
function initSuccessPage() {
    window.orderSuccessManager = new OrderSuccessManager();
}

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    if (window.orderSuccessManager) {
        window.orderSuccessManager.cleanup();
    }
});

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { OrderSuccessManager, initSuccessPage };
}