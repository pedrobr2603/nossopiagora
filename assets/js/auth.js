/**
 * CarConnect - Authentication JavaScript
 * Handles login/register form validation and interactions
 */

class AuthManager {
    constructor() {
        this.init();
    }

    init() {
        this.setupFormValidation();
        this.setupPasswordToggle();
        this.setupFormSwitching();
        this.bindEvents();
    }

    /**
     * Setup form validation
     */
    setupFormValidation() {
        const forms = document.querySelectorAll('.auth-form');
        
        forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                }
            });

            // Real-time validation
            const inputs = form.querySelectorAll('input');
            inputs.forEach(input => {
                input.addEventListener('blur', () => {
                    this.validateField(input);
                });

                input.addEventListener('input', () => {
                    this.clearFieldError(input);
                });
            });
        });
    }

    /**
     * Validate entire form
     */
    validateForm(form) {
        const inputs = form.querySelectorAll('input[required]');
        let isValid = true;

        inputs.forEach(input => {
            if (!this.validateField(input)) {
                isValid = false;
            }
        });

        // Additional validation for register form
        if (form.querySelector('input[name="confirm_password"]')) {
            const password = form.querySelector('input[name="password"]');
            const confirmPassword = form.querySelector('input[name="confirm_password"]');
            
            if (password && confirmPassword && password.value !== confirmPassword.value) {
                this.showFieldError(confirmPassword, 'Passwords do not match');
                isValid = false;
            }
        }

        return isValid;
    }

    /**
     * Validate individual field
     */
    validateField(input) {
        const value = input.value.trim();
        const type = input.type;
        const name = input.name;
        let isValid = true;
        let errorMessage = '';

        // Clear previous errors
        this.clearFieldError(input);

        // Required field validation
        if (input.hasAttribute('required') && !value) {
            errorMessage = 'This field is required';
            isValid = false;
        }
        // Email validation
        else if (type === 'email' && value && !this.isValidEmail(value)) {
            errorMessage = 'Please enter a valid email address';
            isValid = false;
        }
        // Username validation
        else if (name === 'username' && value && value.length < 3) {
            errorMessage = 'Username must be at least 3 characters long';
            isValid = false;
        }
        // Password validation
        else if (name === 'password' && value && value.length < 6) {
            errorMessage = 'Password must be at least 6 characters long';
            isValid = false;
        }

        if (!isValid) {
            this.showFieldError(input, errorMessage);
        }

        return isValid;
    }

    /**
     * Show field error
     */
    showFieldError(input, message) {
        input.classList.add('error');
        
        // Remove existing error message
        const existingError = input.parentNode.querySelector('.field-error');
        if (existingError) {
            existingError.remove();
        }

        // Add new error message
        const errorElement = document.createElement('small');
        errorElement.className = 'field-error';
        errorElement.textContent = message;
        errorElement.style.color = 'var(--color-error)';
        errorElement.style.marginTop = '0.25rem';
        errorElement.style.display = 'block';
        
        input.parentNode.appendChild(errorElement);
    }

    /**
     * Clear field error
     */
    clearFieldError(input) {
        input.classList.remove('error');
        const errorElement = input.parentNode.querySelector('.field-error');
        if (errorElement) {
            errorElement.remove();
        }
    }

    /**
     * Setup password visibility toggle
     */
    setupPasswordToggle() {
        const passwordInputs = document.querySelectorAll('input[type="password"]');
        
        passwordInputs.forEach(input => {
            const wrapper = document.createElement('div');
            wrapper.style.position = 'relative';
            wrapper.style.display = 'flex';
            wrapper.style.alignItems = 'center';
            
            input.parentNode.insertBefore(wrapper, input);
            wrapper.appendChild(input);
            
            const toggleBtn = document.createElement('button');
            toggleBtn.type = 'button';
            toggleBtn.innerHTML = '<i data-feather="eye"></i>';
            toggleBtn.className = 'password-toggle';
            toggleBtn.style.cssText = `
                position: absolute;
                right: 0.75rem;
                background: none;
                border: none;
                color: var(--text-muted);
                cursor: pointer;
                padding: 0.25rem;
                border-radius: 0.25rem;
                transition: color 0.2s;
            `;
            
            wrapper.appendChild(toggleBtn);

            toggleBtn.addEventListener('click', () => {
                const isPassword = input.type === 'password';
                input.type = isPassword ? 'text' : 'password';
                toggleBtn.innerHTML = isPassword ? 
                    '<i data-feather="eye-off"></i>' : 
                    '<i data-feather="eye"></i>';
                
                // Re-initialize feather icons
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            });
        });
    }

    /**
     * Setup form switching (login/register)
     */
    setupFormSwitching() {
        const switchLinks = document.querySelectorAll('[data-switch-form]');
        
        switchLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetForm = link.getAttribute('data-switch-form');
                
                // Simple form switching animation
                const currentForm = document.querySelector('.auth-form-container');
                if (currentForm) {
                    currentForm.style.opacity = '0';
                    setTimeout(() => {
                        window.location.href = link.href;
                    }, 200);
                }
            });
        });
    }

    /**
     * Email validation utility
     */
    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    /**
     * Password strength indicator
     */
    setupPasswordStrength() {
        const passwordInputs = document.querySelectorAll('input[name="password"]');
        
        passwordInputs.forEach(input => {
            const strengthIndicator = document.createElement('div');
            strengthIndicator.className = 'password-strength';
            strengthIndicator.innerHTML = `
                <div class="strength-bar">
                    <div class="strength-fill"></div>
                </div>
                <div class="strength-text">Password strength</div>
            `;
            
            const strengthBarCSS = `
                .password-strength {
                    margin-top: 0.5rem;
                }
                .strength-bar {
                    height: 4px;
                    background: var(--border-primary);
                    border-radius: 2px;
                    overflow: hidden;
                }
                .strength-fill {
                    height: 100%;
                    transition: width 0.3s, background-color 0.3s;
                    width: 0%;
                    background: var(--color-error);
                }
                .strength-text {
                    font-size: 0.75rem;
                    color: var(--text-muted);
                    margin-top: 0.25rem;
                }
            `;
            
            // Add CSS if not already added
            if (!document.querySelector('#password-strength-css')) {
                const style = document.createElement('style');
                style.id = 'password-strength-css';
                style.textContent = strengthBarCSS;
                document.head.appendChild(style);
            }
            
            input.parentNode.appendChild(strengthIndicator);
            
            const strengthFill = strengthIndicator.querySelector('.strength-fill');
            const strengthText = strengthIndicator.querySelector('.strength-text');
            
            input.addEventListener('input', () => {
                const strength = this.calculatePasswordStrength(input.value);
                this.updatePasswordStrengthUI(strengthFill, strengthText, strength);
            });
        });
    }

    /**
     * Calculate password strength
     */
    calculatePasswordStrength(password) {
        let score = 0;
        let feedback = [];
        
        if (password.length >= 8) score += 25;
        else feedback.push('at least 8 characters');
        
        if (/[a-z]/.test(password)) score += 25;
        else feedback.push('lowercase letters');
        
        if (/[A-Z]/.test(password)) score += 25;
        else feedback.push('uppercase letters');
        
        if (/[0-9]/.test(password)) score += 25;
        else feedback.push('numbers');
        
        if (/[^A-Za-z0-9]/.test(password)) score += 10;
        
        let level = 'weak';
        if (score >= 75) level = 'strong';
        else if (score >= 50) level = 'medium';
        
        return { score, level, feedback };
    }

    /**
     * Update password strength UI
     */
    updatePasswordStrengthUI(fill, text, strength) {
        fill.style.width = `${strength.score}%`;
        
        const colors = {
            weak: 'var(--color-error)',
            medium: 'var(--color-warning)',
            strong: 'var(--color-success)'
        };
        
        fill.style.backgroundColor = colors[strength.level];
        text.textContent = `Password strength: ${strength.level}`;
        
        if (strength.feedback.length > 0 && strength.score < 75) {
            text.textContent += ` (add ${strength.feedback.join(', ')})`;
        }
    }

    /**
     * Setup auto-fill detection
     */
    setupAutoFillDetection() {
        const inputs = document.querySelectorAll('input');
        
        inputs.forEach(input => {
            // Check for autofill periodically
            const checkAutoFill = () => {
                if (input.matches(':-webkit-autofill')) {
                    input.classList.add('autofilled');
                }
            };
            
            setTimeout(checkAutoFill, 100);
            input.addEventListener('animationstart', (e) => {
                if (e.animationName === 'onAutoFillStart') {
                    input.classList.add('autofilled');
                }
            });
        });
    }

    /**
     * Bind additional events
     */
    bindEvents() {
        // Handle form loading states
        document.addEventListener('submit', (e) => {
            const form = e.target;
            if (form.matches('.auth-form')) {
                const submitBtn = form.querySelector('button[type="submit"]');
                const originalText = submitBtn.textContent;
                
                submitBtn.textContent = 'Please wait...';
                submitBtn.disabled = true;
                
                // Re-enable if form submission fails (as fallback)
                setTimeout(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }, 5000);
            }
        });

        // Handle Enter key in forms
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Enter' && e.target.matches('.auth-form input')) {
                const form = e.target.closest('form');
                if (this.validateForm(form)) {
                    form.submit();
                }
            }
        });

        // Focus management
        const inputs = document.querySelectorAll('.auth-form input');
        inputs.forEach((input, index) => {
            input.addEventListener('keydown', (e) => {
                if (e.key === 'Tab') {
                    // Custom tab behavior if needed
                }
            });
        });
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new AuthManager();
});

// Export for other modules
window.AuthManager = AuthManager;
