/**
 * CarConnect - Main JavaScript functionality
 * Handles navigation, modals, dropdowns, and general UI interactions
 */

class CarConnect {
    constructor() {
        this.init();
    }

    init() {
        this.setupNavigation();
        this.setupModals();
        this.setupDropdowns();
        this.setupTabs();
        this.setupFileUploads();
        this.setupAlerts();
        this.bindEvents();
    }

    /**
     * Setup mobile navigation toggle
     */
    setupNavigation() {
        const navToggle = document.getElementById('navToggle');
        const navMenu = document.getElementById('navMenu');

        if (navToggle && navMenu) {
            navToggle.addEventListener('click', () => {
                navToggle.classList.toggle('active');
                navMenu.classList.toggle('active');
            });

            // Close menu when clicking outside
            document.addEventListener('click', (e) => {
                if (!navToggle.contains(e.target) && !navMenu.contains(e.target)) {
                    navToggle.classList.remove('active');
                    navMenu.classList.remove('active');
                }
            });

            // Close menu on window resize
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) {
                    navToggle.classList.remove('active');
                    navMenu.classList.remove('active');
                }
            });
        }
    }

    /**
     * Setup modal functionality
     */
    setupModals() {
        // Modal open/close handlers
        document.addEventListener('click', (e) => {
            // Open modal
            if (e.target.matches('[data-modal]')) {
                const modalId = e.target.getAttribute('data-modal');
                this.openModal(modalId);
            }

            // Close modal
            if (e.target.matches('.modal-close') || e.target.matches('.modal')) {
                if (e.target.matches('.modal') && !e.target.matches('.modal-content')) {
                    this.closeModal(e.target);
                } else if (e.target.matches('.modal-close')) {
                    this.closeModal(e.target.closest('.modal'));
                }
            }
        });

        // Close modal with Escape key
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape') {
                const activeModal = document.querySelector('.modal.active');
                if (activeModal) {
                    this.closeModal(activeModal);
                }
            }
        });
    }

    /**
     * Open modal by ID
     */
    openModal(modalId) {
        const modal = document.getElementById(modalId);
        if (modal) {
            modal.classList.add('active');
            document.body.style.overflow = 'hidden';
            
            // Focus first focusable element
            const focusable = modal.querySelector('input, textarea, select, button, a');
            if (focusable) {
                setTimeout(() => focusable.focus(), 100);
            }
        }
    }

    /**
     * Close modal
     */
    closeModal(modal) {
        if (modal) {
            modal.classList.remove('active');
            document.body.style.overflow = '';
            
            // Reset forms in modal
            const forms = modal.querySelectorAll('form');
            forms.forEach(form => {
                if (!form.matches('.comment-form')) {
                    form.reset();
                }
            });
        }
    }

    /**
     * Setup dropdown functionality
     */
    setupDropdowns() {
        document.addEventListener('click', (e) => {
            // Toggle dropdown
            if (e.target.closest('.dropdown-toggle')) {
                e.preventDefault();
                const toggle = e.target.closest('.dropdown-toggle');
                const dropdownId = toggle.getAttribute('data-dropdown');
                const dropdown = document.getElementById(dropdownId);
                
                if (dropdown) {
                    // Close other dropdowns
                    document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                        if (menu !== dropdown) {
                            menu.classList.remove('active');
                        }
                    });

                    dropdown.classList.toggle('active');
                }
            }
            // Close dropdown when clicking outside
            else {
                document.querySelectorAll('.dropdown-menu.active').forEach(menu => {
                    if (!menu.contains(e.target) && !e.target.closest('.dropdown-toggle')) {
                        menu.classList.remove('active');
                    }
                });
            }
        });
    }

    /**
     * Setup tab functionality
     */
    setupTabs() {
        const tabButtons = document.querySelectorAll('.tab-btn');
        
        tabButtons.forEach(button => {
            button.addEventListener('click', () => {
                const tabName = button.getAttribute('data-tab');
                
                // Remove active class from all tabs and content
                tabButtons.forEach(btn => btn.classList.remove('active'));
                document.querySelectorAll('.tab-content').forEach(content => {
                    content.classList.remove('active');
                });

                // Add active class to clicked tab and corresponding content
                button.classList.add('active');
                const tabContent = document.getElementById(tabName + '-tab');
                if (tabContent) {
                    tabContent.classList.add('active');
                }

                // Load favorites if favorites tab is clicked
                if (tabName === 'favorites') {
                    this.loadFavorites();
                }
            });
        });
    }

    /**
     * Setup file upload functionality
     */
    setupFileUploads() {
        const fileInputs = document.querySelectorAll('input[type="file"]');
        
        fileInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                this.handleFileUpload(e.target);
            });

            // Drag and drop support
            const uploadArea = input.closest('.file-upload')?.querySelector('.file-upload-area');
            if (uploadArea) {
                uploadArea.addEventListener('dragover', (e) => {
                    e.preventDefault();
                    uploadArea.classList.add('dragover');
                });

                uploadArea.addEventListener('dragleave', () => {
                    uploadArea.classList.remove('dragover');
                });

                uploadArea.addEventListener('drop', (e) => {
                    e.preventDefault();
                    uploadArea.classList.remove('dragover');
                    
                    const files = e.dataTransfer.files;
                    if (files.length > 0) {
                        input.files = files;
                        this.handleFileUpload(input);
                    }
                });
            }
        });

        // Remove image functionality
        document.addEventListener('click', (e) => {
            if (e.target.matches('.remove-image') || e.target.closest('.remove-image')) {
                e.preventDefault();
                const fileUpload = e.target.closest('.file-upload');
                const input = fileUpload.querySelector('input[type="file"]');
                const preview = fileUpload.querySelector('.image-preview');
                const uploadArea = fileUpload.querySelector('.file-upload-area');

                input.value = '';
                preview.style.display = 'none';
                uploadArea.style.display = 'flex';
            }
        });
    }

    /**
     * Handle file upload preview
     */
    handleFileUpload(input) {
        const file = input.files[0];
        if (!file) return;

        // Validate file type
        const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            this.showAlert('Please select a valid image file (JPG, PNG, GIF).', 'error');
            input.value = '';
            return;
        }

        // Validate file size (5MB)
        if (file.size > 5 * 1024 * 1024) {
            this.showAlert('File size must be less than 5MB.', 'error');
            input.value = '';
            return;
        }

        const fileUpload = input.closest('.file-upload');
        const preview = fileUpload.querySelector('.image-preview');
        const uploadArea = fileUpload.querySelector('.file-upload-area');
        const previewImg = preview.querySelector('img');

        // Create file reader
        const reader = new FileReader();
        reader.onload = (e) => {
            previewImg.src = e.target.result;
            uploadArea.style.display = 'none';
            preview.style.display = 'block';
        };
        reader.readAsDataURL(file);
    }

    /**
     * Setup alert auto-dismiss
     */
    setupAlerts() {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            // Auto-dismiss after 5 seconds
            setTimeout(() => {
                this.dismissAlert(alert);
            }, 5000);

            // Add close button functionality if present
            const closeBtn = alert.querySelector('.alert-close');
            if (closeBtn) {
                closeBtn.addEventListener('click', () => {
                    this.dismissAlert(alert);
                });
            }
        });
    }

    /**
     * Show alert message
     */
    showAlert(message, type = 'info') {
        const alertContainer = document.querySelector('.alert-container') || document.body;
        const alert = document.createElement('div');
        
        alert.className = `alert alert-${type}`;
        alert.innerHTML = `
            <i class="icon" data-feather="info"></i>
            ${message}
            <button class="alert-close">&times;</button>
        `;

        alertContainer.appendChild(alert);

        // Initialize feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        // Auto-dismiss
        setTimeout(() => {
            this.dismissAlert(alert);
        }, 5000);

        return alert;
    }

    /**
     * Dismiss alert
     */
    dismissAlert(alert) {
        if (alert && alert.parentNode) {
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => {
                alert.remove();
            }, 300);
        }
    }

    /**
     * Load user favorites
     */
    async loadFavorites() {
        const favoritesContent = document.querySelector('.favorites-content');
        if (!favoritesContent) return;

        try {
            favoritesContent.innerHTML = '<div class="loading">Loading favorites...</div>';

            const response = await fetch('api/favorite.php');
            const data = await response.json();

            if (data.success) {
                if (data.favorites.length === 0) {
                    favoritesContent.innerHTML = `
                        <div class="empty-state">
                            <div class="empty-icon">⭐</div>
                            <h3>No favorites yet</h3>
                            <p>Posts you favorite will appear here for quick access.</p>
                        </div>
                    `;
                } else {
                    const postsGrid = document.createElement('div');
                    postsGrid.className = 'posts-grid';
                    
                    data.favorites.forEach(post => {
                        postsGrid.appendChild(this.createPostCard(post, true));
                    });

                    favoritesContent.innerHTML = '';
                    favoritesContent.appendChild(postsGrid);
                }
            } else {
                throw new Error(data.error || 'Failed to load favorites');
            }
        } catch (error) {
            console.error('Error loading favorites:', error);
            favoritesContent.innerHTML = `
                <div class="error-state">
                    <div class="error-icon">⚠️</div>
                    <h3>Failed to load favorites</h3>
                    <p>${error.message}</p>
                </div>
            `;
        }
    }

    /**
     * Create post card element
     */
    createPostCard(post, isFavorite = false) {
        const postCard = document.createElement('article');
        postCard.className = `post-card${post.is_pinned ? ' pinned' : ''}`;
        postCard.setAttribute('data-post-id', post.id);

        postCard.innerHTML = `
            ${post.is_pinned ? '<div class="pin-indicator"><i class="icon" data-feather="bookmark"></i> Pinned</div>' : ''}
            
            <div class="post-header">
                <div class="user-info">
                    <div class="avatar">
                        ${post.username.charAt(0).toUpperCase()}
                    </div>
                    <div class="user-details">
                        <h4>${this.escapeHtml(post.username)}</h4>
                        <span class="post-date">${this.timeAgo(post.created_at)}</span>
                    </div>
                </div>
            </div>

            ${post.image ? `
                <div class="post-image">
                    <img src="uploads/${this.escapeHtml(post.image)}" alt="Post image" loading="lazy">
                </div>
            ` : ''}

            <div class="post-content">
                <div class="post-category">
                    <span class="category-tag category-${post.category}">
                        ${post.category.charAt(0).toUpperCase() + post.category.slice(1)}
                    </span>
                </div>
                <h3>${this.escapeHtml(post.title)}</h3>
                <p>${this.escapeHtml(post.description).replace(/\n/g, '<br>')}</p>
            </div>

            <div class="post-footer">
                <div class="post-stats">
                    <button class="stat-btn like-btn${post.user_liked ? ' active' : ''}" data-post-id="${post.id}">
                        <i class="icon" data-feather="heart"></i>
                        <span class="like-count">${post.like_count}</span>
                    </button>
                    <button class="stat-btn comment-btn" data-post-id="${post.id}">
                        <i class="icon" data-feather="message-circle"></i>
                        <span>${post.comment_count}</span>
                    </button>
                    <button class="stat-btn favorite-btn active" data-post-id="${post.id}">
                        <i class="icon" data-feather="bookmark"></i>
                    </button>
                </div>
            </div>
        `;

        // Initialize feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }

        return postCard;
    }

    /**
     * Utility functions
     */
    escapeHtml(text) {
        const map = {
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        };
        return text.replace(/[&<>"']/g, (m) => map[m]);
    }

    timeAgo(datetime) {
        const now = new Date();
        const time = new Date(datetime);
        const diffInSeconds = Math.floor((now - time) / 1000);

        if (diffInSeconds < 60) {
            return 'just now';
        } else if (diffInSeconds < 3600) {
            const minutes = Math.floor(diffInSeconds / 60);
            return `${minutes} minute${minutes !== 1 ? 's' : ''} ago`;
        } else if (diffInSeconds < 86400) {
            const hours = Math.floor(diffInSeconds / 3600);
            return `${hours} hour${hours !== 1 ? 's' : ''} ago`;
        } else if (diffInSeconds < 2592000) {
            const days = Math.floor(diffInSeconds / 86400);
            return `${days} day${days !== 1 ? 's' : ''} ago`;
        } else if (diffInSeconds < 31536000) {
            const months = Math.floor(diffInSeconds / 2592000);
            return `${months} month${months !== 1 ? 's' : ''} ago`;
        } else {
            const years = Math.floor(diffInSeconds / 31536000);
            return `${years} year${years !== 1 ? 's' : ''} ago`;
        }
    }

    /**
     * Bind additional events
     */
    bindEvents() {
        // Handle edit profile modal
        const editProfileBtn = document.getElementById('editProfileBtn');
        if (editProfileBtn) {
            editProfileBtn.addEventListener('click', () => {
                this.openModal('editProfileModal');
            });
        }

        // Handle form submissions with loading states
        document.addEventListener('submit', (e) => {
            const form = e.target;
            const submitBtn = form.querySelector('button[type="submit"]');
            
            if (submitBtn && !form.matches('.comment-form')) {
                const originalText = submitBtn.textContent;
                submitBtn.textContent = 'Loading...';
                submitBtn.disabled = true;

                // Re-enable after 3 seconds as fallback
                setTimeout(() => {
                    submitBtn.textContent = originalText;
                    submitBtn.disabled = false;
                }, 3000);
            }
        });

        // Handle character count for textareas
        const textareas = document.querySelectorAll('textarea[maxlength]');
        textareas.forEach(textarea => {
            const maxLength = textarea.getAttribute('maxlength');
            const counter = document.createElement('small');
            counter.className = 'char-counter';
            counter.style.float = 'right';
            textarea.parentNode.appendChild(counter);

            const updateCounter = () => {
                const remaining = maxLength - textarea.value.length;
                counter.textContent = `${remaining} characters remaining`;
                counter.style.color = remaining < 50 ? 'var(--color-warning)' : 'var(--text-muted)';
            };

            textarea.addEventListener('input', updateCounter);
            updateCounter();
        });
    }
}

// Initialize app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new CarConnect();
});

// Export for other modules
window.CarConnect = CarConnect;
