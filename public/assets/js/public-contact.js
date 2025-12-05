/**
 * Contact Form Handler
 * Handles form validation, submission, and user interactions
 */

class ContactFormHandler {
    constructor() {
        this.form = document.getElementById('contactForm');
        this.submitBtn = document.getElementById('submitBtn');
        this.successMessage = document.getElementById('successMessage');
        this.messageField = document.getElementById('message');
        this.charCount = document.getElementById('charCount');
        
        this.initEventListeners();
        this.initFAQ();
    }

    /**
     * Initialize form event listeners
     */
    initEventListeners() {
        // Form submission
        this.form.addEventListener('submit', (e) => this.handleSubmit(e));
        
        // Real-time validation
        document.getElementById('fullName').addEventListener('blur', () => this.validateFullName());
        document.getElementById('email').addEventListener('blur', () => this.validateEmail());
        document.getElementById('phone').addEventListener('blur', () => this.validatePhone());
        document.getElementById('subject').addEventListener('change', () => this.validateSubject());
        
        // Character counter
        this.messageField.addEventListener('input', () => this.updateCharCount());
        
        // Message field validation
        this.messageField.addEventListener('blur', () => this.validateMessage());
    }

    /**
     * Validate full name
     */
    validateFullName() {
        const field = document.getElementById('fullName');
        const error = document.getElementById('fullNameError');
        const value = field.value.trim();

        if (!value) {
            error.textContent = 'Full name is required';
            field.classList.add('error');
            return false;
        }

        if (value.length < 2) {
            error.textContent = 'Full name must be at least 2 characters';
            field.classList.add('error');
            return false;
        }

        if (value.length > 100) {
            error.textContent = 'Full name must not exceed 100 characters';
            field.classList.add('error');
            return false;
        }

        error.textContent = '';
        field.classList.remove('error');
        return true;
    }

    /**
     * Validate email address
     */
    validateEmail() {
        const field = document.getElementById('email');
        const error = document.getElementById('emailError');
        const value = field.value.trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

        if (!value) {
            error.textContent = 'Email address is required';
            field.classList.add('error');
            return false;
        }

        if (!emailRegex.test(value)) {
            error.textContent = 'Please enter a valid email address';
            field.classList.add('error');
            return false;
        }

        error.textContent = '';
        field.classList.remove('error');
        return true;
    }

    /**
     * Validate phone number
     */
    validatePhone() {
        const field = document.getElementById('phone');
        const error = document.getElementById('phoneError');
        const value = field.value.trim();

        if (value && !/^[\d+\s\-()]*$/.test(value)) {
            error.textContent = 'Please enter a valid phone number';
            field.classList.add('error');
            return false;
        }

        error.textContent = '';
        field.classList.remove('error');
        return true;
    }

    /**
     * Validate subject selection
     */
    validateSubject() {
        const field = document.getElementById('subject');
        const error = document.getElementById('subjectError');
        const value = field.value;

        if (!value) {
            error.textContent = 'Please select a subject';
            field.classList.add('error');
            return false;
        }

        error.textContent = '';
        field.classList.remove('error');
        return true;
    }

    /**
     * Validate message
     */
    validateMessage() {
        const field = document.getElementById('message');
        const error = document.getElementById('messageError');
        const value = field.value.trim();

        if (!value) {
            error.textContent = 'Message is required';
            field.classList.add('error');
            return false;
        }

        if (value.length < 10) {
            error.textContent = 'Message must be at least 10 characters';
            field.classList.add('error');
            return false;
        }

        if (value.length > 500) {
            error.textContent = 'Message must not exceed 500 characters';
            field.classList.add('error');
            return false;
        }

        error.textContent = '';
        field.classList.remove('error');
        return true;
    }

    /**
     * Update character counter
     */
    updateCharCount() {
        const count = this.messageField.value.length;
        this.charCount.textContent = count;

        if (count > 500) {
            this.messageField.value = this.messageField.value.substring(0, 500);
            this.charCount.textContent = '500';
        }
    }

    /**
     * Validate entire form
     */
    validateForm() {
        const isFullNameValid = this.validateFullName();
        const isEmailValid = this.validateEmail();
        const isPhoneValid = this.validatePhone();
        const isSubjectValid = this.validateSubject();
        const isMessageValid = this.validateMessage();

        const consentCheckbox = document.getElementById('consent');
        const consentError = document.getElementById('consentError');

        let isConsentValid = true;
        if (!consentCheckbox.checked) {
            consentError.textContent = 'You must agree to the privacy policy';
            isConsentValid = false;
        } else {
            consentError.textContent = '';
        }

        return isFullNameValid && isEmailValid && isPhoneValid && isSubjectValid && isMessageValid && isConsentValid;
    }

    /**
     * Handle form submission
     */
    async handleSubmit(e) {
        e.preventDefault();

        // Validate form
        if (!this.validateForm()) {
            this.scrollToFirstError();
            return;
        }

        // Disable submit button
        this.submitBtn.disabled = true;
        this.submitBtn.textContent = 'Sending...';

        // Collect form data
        const formData = new FormData(this.form);
        const data = {
            fullName: formData.get('fullName'),
            email: formData.get('email'),
            phone: formData.get('phone'),
            subject: formData.get('subject'),
            message: formData.get('message'),
            timestamp: new Date().toISOString()
        };

        try {
            // ****** Simulate backend submission (if you can manage you can send this to backend) ******
            await this.submitToBackend(data);

            // Show success message
            this.showSuccessMessage();

            // Reset form
            this.form.reset();
            this.charCount.textContent = '0';

            // Hide success message after 5 seconds
            setTimeout(() => {
                this.successMessage.style.display = 'none';
            }, 5000);

        } catch (error) {
            console.error('Error submitting form:', error);
            alert('Error sending message. Please try again later.');
        } finally {
            // Re-enable submit button
            this.submitBtn.disabled = false;
            this.submitBtn.textContent = 'Send Message';
        }
    }

    /**
     * Submit form to backend
     */
    async submitToBackend(data) {
        // ******If you can manage, send this to  backend API******
        // For now, we'll simulate the request
        return new Promise((resolve) => {
            setTimeout(() => {
                // Log to console for demonstration
                console.log('Contact form submitted:', data);
                resolve(data);
            }, 500);
        });
    }

    /**
     * Show success message
     */
    showSuccessMessage() {
        this.successMessage.style.display = 'block';
        this.successMessage.scrollIntoView({ behavior: 'smooth', block: 'center' });
    }

    /**
     * Scroll to first error field
     */
    scrollToFirstError() {
        const errorField = this.form.querySelector('.error');
        if (errorField) {
            errorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            errorField.focus();
        }
    }

    /**
     * Initialize FAQ accordion
     */
    initFAQ() {
        const faqTriggers = document.querySelectorAll('.faq-trigger');

        faqTriggers.forEach(trigger => {
            trigger.addEventListener('click', () => this.toggleFAQ(trigger));
        });
    }

    /**
     * Toggle FAQ item
     */
    toggleFAQ(trigger) {
        const faqId = trigger.getAttribute('data-faq');
        const content = document.getElementById(`faq${faqId}`);

        // Close other open FAQs
        document.querySelectorAll('.faq-content.active').forEach(item => {
            if (item.id !== `faq${faqId}`) {
                item.classList.remove('active');
                document.querySelector(`[data-faq="${item.id.replace('faq', '')}"]`).classList.remove('active');
            }
        });

        // Toggle current FAQ
        content.classList.toggle('active');
        trigger.classList.toggle('active');
    }

    /**
     * Add error style to form input
     */
    addErrorStyle() {
        const style = document.createElement('style');
        style.textContent = `
            .form-input.error {
                border-color: var(--error) !important;
                background-color: rgba(244, 67, 54, 0.05);
            }
            
            .form-input.error:focus {
                box-shadow: 0 0 0 3px rgba(244, 67, 54, 0.1);
            }
        `;
        document.head.appendChild(style);
    }
}

// Initialize form handler when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    new ContactFormHandler();
});
