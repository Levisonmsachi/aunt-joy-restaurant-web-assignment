/**
 * Settings Page - Professional Interactive Experience
 * Google Material Design Inspired
 */

class SettingsManager {
    constructor() {
        this.currentSection = 'notifications';
        this.hasUnsavedChanges = false;
        this.init();
    }

    init() {
        console.log('⚙️ Settings Page Initialized');
        
        // Setup navigation
        this.setupNavigation();
        
        // Setup form handling
        this.setupForms();
        
        // Setup toggle switches
        this.setupToggles();
        
        // Setup password toggles
        this.setupPasswordToggles();
        
        // Setup password strength
        this.setupPasswordStrength();
        
        // Setup save button
        this.setupSaveButton();
        
        // Setup delete account modal
        this.setupDeleteAccountModal();
        
        // Setup export data
        this.setupExportData();
        
        // Setup change password button
        this.setupChangePasswordButton();
        
        // Check for unsaved changes
        this.setupChangeDetection();
        
        // Setup animations
        this.setupAnimations();
    }

    setupNavigation() {
        const navItems = document.querySelectorAll('.nav-item');
        const sections = document.querySelectorAll('.settings-section-content');
        
        // Show first section by default
        if (sections.length > 0) {
            sections.forEach(section => {
                section.style.display = 'none';
                section.classList.remove('active');
            });
            const firstSection = document.getElementById(this.currentSection);
            if (firstSection) {
                firstSection.style.display = 'block';
                firstSection.classList.add('active');
            }
        }
        
        navItems.forEach(item => {
            item.addEventListener('click', (e) => {
                e.preventDefault();
                const target = item.dataset.target;
                
                // Remove active state from all items and sections
                navItems.forEach(nav => nav.classList.remove('active'));
                sections.forEach(section => {
                    section.classList.remove('active');
                    section.style.display = 'none';
                });
                
                // Add active state to clicked item
                item.classList.add('active');
                
                // Show target section
                const targetSection = document.getElementById(target);
                if (targetSection) {
                    this.currentSection = target;
                    targetSection.style.display = 'block';
                    
                    // Force reflow for animation
                    void targetSection.offsetWidth;
                    
                    targetSection.classList.add('active');
                    
                    // Add navigation animation
                    this.animateNavigation(item, targetSection);
                }
            });
        });
    }

    animateNavigation(navItem, section) {
        // Animate nav item
        navItem.style.transform = 'translateX(8px)';
        setTimeout(() => {
            navItem.style.transform = '';
        }, 300);
        
        // Animate section
        section.style.opacity = '0';
        section.style.transform = 'translateX(20px)';
        
        setTimeout(() => {
            section.style.transition = 'all 0.4s cubic-bezier(0.4, 0, 0.2, 1)';
            section.style.opacity = '1';
            section.style.transform = 'translateX(0)';
        }, 10);
    }

    setupForms() {
        const forms = document.querySelectorAll('.settings-section-content form');
        
        forms.forEach(form => {
            // Mark form as changed
            form.addEventListener('change', () => {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            });
            
            form.addEventListener('input', () => {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            });
        });
    }

    setupPasswordToggles() {
        // Setup password toggles for all password fields
        document.querySelectorAll('.toggle-password').forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const inputWrapper = this.parentElement;
                const passwordInput = inputWrapper.querySelector('input[type="password"], input[type="text"]');
                if (!passwordInput) return;
                
                const type = passwordInput.type === 'password' ? 'text' : 'password';
                passwordInput.type = type;
                
                const icon = this.querySelector('i');
                if (icon) {
                    icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
                }
                
                // Add animation
                this.style.transform = 'scale(1.2)';
                setTimeout(() => {
                    this.style.transform = '';
                }, 200);
            });
        });
    }

    setupToggles() {
        const toggles = document.querySelectorAll('.switch-input');
        
        toggles.forEach(toggle => {
            toggle.addEventListener('change', function() {
                const switchElement = this.closest('.switch');
                
                // Add animation
                if (switchElement) {
                    switchElement.classList.add('animating');
                    
                    // Visual feedback
                    const slider = this.nextElementSibling;
                    if (slider) {
                        slider.style.transform = this.checked ? 'scale(1.1)' : 'scale(0.9)';
                        
                        setTimeout(() => {
                            slider.style.transform = '';
                            switchElement.classList.remove('animating');
                        }, 300);
                    }
                }
                
                // Update aria-label
                this.setAttribute('aria-checked', this.checked);
                
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            });
        });
    }

    setupPasswordStrength() {
        const passwordInput = document.querySelector('input[name="new_password"]');
        if (!passwordInput) return;

        const strengthBar = document.querySelector('.strength-bar');
        const strengthText = document.querySelector('.strength-text');
        const requirements = document.querySelectorAll('.requirement');

        passwordInput.addEventListener('input', () => {
            const password = passwordInput.value;
            const strength = this.calculatePasswordStrength(password);
            
            // Update strength bar
            if (strengthBar) {
                strengthBar.style.width = `${strength.percentage}%`;
                strengthBar.style.backgroundColor = strength.color;
                strengthBar.setAttribute('data-strength', strength.level);
            }
            
            if (strengthText) {
                strengthText.textContent = strength.text;
                strengthText.style.color = strength.color;
            }
            
            // Update requirements
            requirements.forEach(req => {
                const check = req.dataset.check;
                const isValid = strength.checks[check];
                req.classList.toggle('valid', isValid);
                const icon = req.querySelector('i');
                if (icon) {
                    icon.style.color = isValid ? '#10b981' : '#9ca3af';
                }
            });
        });
    }

    calculatePasswordStrength(password) {
        const checks = {
            length: password.length >= 8,
            uppercase: /[A-Z]/.test(password),
            lowercase: /[a-z]/.test(password),
            number: /\d/.test(password),
            special: /[!@#$%^&*]/.test(password)
        };

        const passed = Object.values(checks).filter(Boolean).length;
        const total = Object.keys(checks).length;
        const percentage = (passed / total) * 100;

        let level, color, text;
        
        if (password.length === 0) {
            level = 'empty'; color = '#9ca3af'; text = 'Password strength';
        } else if (percentage <= 20) {
            level = 'very-weak'; color = '#ef4444'; text = 'Very Weak';
        } else if (percentage <= 40) {
            level = 'weak'; color = '#f97316'; text = 'Weak';
        } else if (percentage <= 60) {
            level = 'fair'; color = '#f59e0b'; text = 'Fair';
        } else if (percentage <= 80) {
            level = 'good'; color = '#10b981'; text = 'Good';
        } else {
            level = 'strong'; color = '#10b981'; text = 'Strong';
        }

        return { percentage, color, text, level, checks };
    }

    setupSaveButton() {
        const saveButton = document.getElementById('saveAllBtn');
        if (!saveButton) return;

        saveButton.addEventListener('click', (e) => {
            e.preventDefault();
            this.saveAllChanges();
        });

        this.updateSaveButton();
    }

    updateSaveButton() {
        const saveButton = document.getElementById('saveAllBtn');
        if (!saveButton) return;

        if (this.hasUnsavedChanges) {
            saveButton.disabled = false;
            saveButton.innerHTML = `
                <i class="fas fa-save"></i>
                Save All Changes
            `;
            saveButton.style.opacity = '1';
            saveButton.style.cursor = 'pointer';
            saveButton.classList.remove('saved');
        } else {
            saveButton.disabled = true;
            saveButton.innerHTML = `
                <i class="fas fa-check"></i>
                All Changes Saved
            `;
            saveButton.style.opacity = '0.7';
            saveButton.style.cursor = 'not-allowed';
            saveButton.classList.add('saved');
        }
    }

    setupChangePasswordButton() {
        const changePasswordBtn = document.querySelector('.btn-change-password');
        if (!changePasswordBtn) return;

        changePasswordBtn.addEventListener('click', (e) => {
            e.preventDefault();
            this.handlePasswordChange();
        });
    }

    async handlePasswordChange() {
        const form = document.querySelector('#security form');
        if (!form) return;

        const currentPassword = form.querySelector('input[name="current_password"]');
        const newPassword = form.querySelector('input[name="new_password"]');
        const confirmPassword = form.querySelector('input[name="confirm_password"]');
        const changeBtn = form.querySelector('.btn-change-password');

        if (!currentPassword || !newPassword || !confirmPassword) return;

        // Validate
        if (!currentPassword.value.trim()) {
            this.showToast('Please enter your current password', 'error');
            currentPassword.focus();
            return;
        }

        if (!newPassword.value.trim()) {
            this.showToast('Please enter a new password', 'error');
            newPassword.focus();
            return;
        }

        if (newPassword.value.length < 8) {
            this.showToast('Password must be at least 8 characters long', 'error');
            newPassword.focus();
            return;
        }

        if (newPassword.value !== confirmPassword.value) {
            this.showToast('New passwords do not match', 'error');
            confirmPassword.focus();
            return;
        }

        const originalContent = changeBtn.innerHTML;
        changeBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Changing...';
        changeBtn.disabled = true;

        try {
            const formData = new FormData();
            formData.append('action', 'change_password');
            formData.append('current_password', currentPassword.value);
            formData.append('new_password', newPassword.value);
            formData.append('confirm_password', confirmPassword.value);

            const response = await fetch('', {
                method: 'POST',
                body: formData
            });

            const text = await response.text();
            
            // Check for success or error by looking at the response text
            if (text.includes('Password changed successfully')) {
                this.showToast('Password changed successfully!', 'success');
                form.reset();
                
                // Reset strength meter
                const strengthBar = document.querySelector('.strength-bar');
                const strengthText = document.querySelector('.strength-text');
                if (strengthBar) {
                    strengthBar.style.width = '0%';
                    strengthBar.style.backgroundColor = '#e5e7eb';
                }
                if (strengthText) strengthText.textContent = 'Password strength';
                
                // Reset requirements
                document.querySelectorAll('.requirement').forEach(req => {
                    req.classList.remove('valid');
                    const icon = req.querySelector('i');
                    if (icon) icon.style.color = '#9ca3af';
                });
                
            } else if (text.includes('Current password is incorrect')) {
                this.showToast('Current password is incorrect', 'error');
                currentPassword.focus();
            } else if (text.includes('passwords do not match')) {
                this.showToast('New passwords do not match', 'error');
                confirmPassword.focus();
            } else if (text.includes('Password must be at least')) {
                this.showToast('Password must be at least 8 characters long', 'error');
                newPassword.focus();
            } else if (text.includes('All password fields are required')) {
                this.showToast('All password fields are required', 'error');
            } else {
                this.showToast('Failed to change password. Please try again.', 'error');
            }
        } catch (error) {
            console.error('Password change error:', error);
            this.showToast('Network error. Please check your connection.', 'error');
        } finally {
            changeBtn.innerHTML = originalContent;
            changeBtn.disabled = false;
        }
    }

    setupChangeDetection() {
        // Detect changes in all form elements
        const inputs = document.querySelectorAll('input, select, textarea');
        
        inputs.forEach(input => {
            input.addEventListener('change', () => {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            });
            
            input.addEventListener('input', () => {
                this.hasUnsavedChanges = true;
                this.updateSaveButton();
            });
        });
        
        // Prevent accidental navigation
        window.addEventListener('beforeunload', (e) => {
            if (this.hasUnsavedChanges) {
                e.preventDefault();
                e.returnValue = 'You have unsaved changes. Are you sure you want to leave?';
                return e.returnValue;
            }
        });
    }

    async saveAllChanges() {
        const saveButton = document.getElementById('saveAllBtn');
        const originalContent = saveButton.innerHTML;
        
        // Show loading state
        saveButton.innerHTML = `
            <i class="fas fa-spinner fa-spin"></i>
            Saving Changes...
        `;
        saveButton.disabled = true;
        
        try {
            // Collect all form data
            const forms = document.querySelectorAll('.settings-section-content form');
            const formData = new FormData();
            formData.append('action', 'update_preferences');
            
            forms.forEach(form => {
                const inputs = form.querySelectorAll('input, select, textarea');
                inputs.forEach(input => {
                    if (input.type === 'checkbox') {
                        formData.append(input.name, input.checked ? '1' : '0');
                    } else if (input.type !== 'button' && input.type !== 'submit' && input.name) {
                        formData.append(input.name, input.value);
                    }
                });
            });
            
            // Submit via AJAX
            const response = await fetch('', {
                method: 'POST',
                body: formData
            });
            
            const text = await response.text();
            
            if (text.includes('Settings updated successfully')) {
                // Reset unsaved changes flag
                this.hasUnsavedChanges = false;
                this.updateSaveButton();
                
                // Show success message
                this.showToast('Settings saved successfully!', 'success');
                
                // Reload page to get updated data
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
                
            } else if (text.includes('An error occurred')) {
                throw new Error('Failed to save settings');
            } else {
                // Generic success if we can't detect the message
                this.hasUnsavedChanges = false;
                this.updateSaveButton();
                this.showToast('Settings saved successfully!', 'success');
                setTimeout(() => {
                    window.location.reload();
                }, 1500);
            }
            
        } catch (error) {
            console.error('Save error:', error);
            this.showToast('Failed to save settings. Please try again.', 'error');
            saveButton.innerHTML = originalContent;
            saveButton.disabled = false;
        }
    }

    setupDeleteAccountModal() {
        const deleteBtn = document.querySelector('.btn-delete-account');
        const modal = document.getElementById('deleteAccountModal');
        const closeBtn = document.getElementById('closeDeleteModal');
        const cancelBtn = modal?.querySelector('.btn-cancel');
        const form = document.getElementById('deleteAccountForm');
        
        if (!deleteBtn || !modal) return;
        
        // Open modal
        deleteBtn.addEventListener('click', () => {
            modal.style.display = 'flex';
            setTimeout(() => {
                modal.classList.add('show');
                document.body.style.overflow = 'hidden';
            }, 10);
            
            // Setup password toggle in modal
            const modalToggle = modal.querySelector('.toggle-password');
            if (modalToggle) {
                modalToggle.addEventListener('click', function(e) {
                    e.preventDefault();
                    const inputWrapper = this.parentElement;
                    const passwordInput = inputWrapper.querySelector('input[type="password"], input[type="text"]');
                    if (!passwordInput) return;
                    
                    const type = passwordInput.type === 'password' ? 'text' : 'password';
                    passwordInput.type = type;
                    
                    const icon = this.querySelector('i');
                    if (icon) {
                        icon.className = type === 'password' ? 'fas fa-eye' : 'fas fa-eye-slash';
                    }
                });
            }
        });
        
        // Close modal
        const closeModal = () => {
            modal.classList.remove('show');
            setTimeout(() => {
                modal.style.display = 'none';
                document.body.style.overflow = '';
                if (form) form.reset();
            }, 300);
        };
        
        if (closeBtn) closeBtn.addEventListener('click', closeModal);
        if (cancelBtn) cancelBtn.addEventListener('click', closeModal);
        
        // Close on outside click
        modal.addEventListener('click', (e) => {
            if (e.target === modal) closeModal();
        });
        
        // Close on escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && modal.classList.contains('show')) {
                closeModal();
            }
        });
        
        // Handle form submission
        if (form) {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();
                
                const submitBtn = form.querySelector('.btn-confirm-delete');
                const originalContent = submitBtn.innerHTML;
                const passwordInput = form.querySelector('input[name="password"]');
                
                if (!passwordInput || !passwordInput.value.trim()) {
                    this.showToast('Please enter your password', 'error');
                    return;
                }
                
                // Show loading state
                submitBtn.innerHTML = `
                    <i class="fas fa-spinner fa-spin"></i>
                    Deleting Account...
                `;
                submitBtn.disabled = true;
                
                try {
                    const formData = new FormData(form);
                    formData.append('action', 'delete_account');
                    
                    const response = await fetch('', {
                        method: 'POST',
                        body: formData
                    });
                    
                    const text = await response.text();
                    
                    if (text.includes('Account deletion cancelled')) {
                        throw new Error('Incorrect password. Please try again.');
                    } else if (text.includes('Password is required')) {
                        throw new Error('Password is required');
                    } else if (text.includes('script') || text.includes('localStorage')) {
                        // Success - account deleted
                        this.showToast('Account deleted successfully. Redirecting...', 'success');
                        
                        // Clear all storage
                        localStorage.clear();
                        sessionStorage.clear();
                        
                        // Redirect to home page
                        setTimeout(() => {
                            window.location.href = '../../index.php';
                        }, 2000);
                        
                    } else {
                        throw new Error('Failed to delete account. Please try again.');
                    }
                    
                } catch (error) {
                    console.error('Delete error:', error);
                    this.showToast(error.message, 'error');
                    submitBtn.innerHTML = originalContent;
                    submitBtn.disabled = false;
                }
            });
        }
    }

    setupExportData() {
        const exportBtn = document.querySelector('.btn-export');
        if (!exportBtn) return;
        
        exportBtn.addEventListener('click', async () => {
            exportBtn.innerHTML = `
                <i class="fas fa-spinner fa-spin"></i>
                Exporting...
            `;
            exportBtn.disabled = true;
            
            try {
                // Collect user data
                const userData = {
                    profile: {
                        name: document.querySelector('.avatar-name')?.textContent || '',
                        email: document.querySelector('.avatar-email')?.textContent || '',
                        joinDate: document.querySelector('.stat-item span')?.textContent?.replace('Member since ', '') || ''
                    },
                    preferences: this.collectFormData(),
                    exportDate: new Date().toISOString()
                };
                
                // Create download
                const blob = new Blob([JSON.stringify(userData, null, 2)], { type: 'application/json' });
                const url = URL.createObjectURL(blob);
                const a = document.createElement('a');
                a.href = url;
                a.download = `aunt-joy-data-${Date.now()}.json`;
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
                URL.revokeObjectURL(url);
                
                this.showToast('Data exported successfully!', 'success');
                
            } catch (error) {
                console.error('Export error:', error);
                this.showToast('Failed to export data', 'error');
            } finally {
                exportBtn.innerHTML = `
                    <i class="fas fa-download"></i>
                    Export Data
                `;
                exportBtn.disabled = false;
            }
        });
    }

    collectFormData() {
        const data = {};
        const forms = document.querySelectorAll('.settings-section-content form');
        
        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                if (input.name && input.type !== 'button' && input.type !== 'submit') {
                    data[input.name] = input.type === 'checkbox' ? input.checked : input.value;
                }
            });
        });
        
        return data;
    }

    setupAnimations() {
        // Animate option cards on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1 });
        
        document.querySelectorAll('.option-card, .danger-card').forEach(card => {
            card.style.opacity = '0';
            card.style.transform = 'translateY(20px)';
            card.style.transition = 'all 0.6s cubic-bezier(0.4, 0, 0.2, 1)';
            observer.observe(card);
        });
        
        // Add hover effects to cards
        document.querySelectorAll('.option-card, .danger-card').forEach(card => {
            card.addEventListener('mouseenter', () => {
                card.style.transform = 'translateY(-4px)';
            });
            
            card.addEventListener('mouseleave', () => {
                card.style.transform = 'translateY(0)';
            });
        });
    }

    showToast(message, type = 'success') {
        const container = document.getElementById('toastContainer');
        if (!container) {
            // Create container if it doesn't exist
            const newContainer = document.createElement('div');
            newContainer.id = 'toastContainer';
            newContainer.className = 'toast-container';
            document.body.appendChild(newContainer);
        }
        
        const toast = document.createElement('div');
        toast.className = `toast toast-${type}`;
        
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        
        toast.innerHTML = `
            <div class="toast-icon">
                <i class="fas ${icons[type] || 'fa-info-circle'}"></i>
            </div>
            <div class="toast-content">
                <div class="toast-title">${type.charAt(0).toUpperCase() + type.slice(1)}</div>
                <p class="toast-message">${message}</p>
            </div>
            <button class="toast-close">&times;</button>
        `;
        
        document.getElementById('toastContainer').appendChild(toast);
        
        // Add close functionality
        const closeBtn = toast.querySelector('.toast-close');
        closeBtn.addEventListener('click', () => {
            toast.style.animation = 'toastSlideOut 0.3s ease forwards';
            setTimeout(() => {
                toast.remove();
            }, 300);
        });
        
        // Auto-remove after 5 seconds
        setTimeout(() => {
            if (toast.parentNode) {
                toast.style.animation = 'toastSlideOut 0.3s ease forwards';
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }
        }, 5000);
        
        // Add enter animation
        setTimeout(() => {
            toast.style.animation = 'toastSlideIn 0.3s ease';
        }, 10);
    }
}

// Initialize settings page
function initSettingsPage() {
    window.settingsManager = new SettingsManager();
}

// Export for use in other files
if (typeof module !== 'undefined' && module.exports) {
    module.exports = { SettingsManager, initSettingsPage };
}