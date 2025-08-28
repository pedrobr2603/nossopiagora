/**
 * CarConnect - Posts JavaScript
 * Handles post interactions: likes, comments, favorites, pin/unpin, delete
 */

class PostManager {
    constructor() {
        this.currentPostId = null;
        this.init();
    }

    init() {
        this.bindPostEvents();
        this.setupCommentModal();
    }

    /**
     * Bind post-related events
     */
    bindPostEvents() {
        document.addEventListener('click', (e) => {
            const target = e.target.closest('button');
            if (!target) return;

            // Like button
            if (target.matches('.like-btn')) {
                e.preventDefault();
                this.toggleLike(target);
            }
            // Comment button
            else if (target.matches('.comment-btn')) {
                e.preventDefault();
                this.openCommentModal(target);
            }
            // Favorite button
            else if (target.matches('.favorite-btn')) {
                e.preventDefault();
                this.toggleFavorite(target);
            }
            // Pin button
            else if (target.matches('.pin-btn')) {
                e.preventDefault();
                this.togglePin(target);
            }
            // Delete button
            else if (target.matches('.delete-btn')) {
                e.preventDefault();
                this.deletePost(target);
            }
        });
    }

    /**
     * Toggle post like
     */
    async toggleLike(button) {
        const postId = button.getAttribute('data-post-id');
        const likeCountSpan = button.querySelector('.like-count');
        const originalCount = parseInt(likeCountSpan.textContent);
        const isLiked = button.classList.contains('active');

        // Optimistic UI update
        button.classList.toggle('active');
        likeCountSpan.textContent = isLiked ? originalCount - 1 : originalCount + 1;

        try {
            const response = await fetch('api/like.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    post_id: parseInt(postId),
                    action: 'toggle'
                })
            });

            const data = await response.json();

            if (data.success) {
                // Update UI with server response
                button.classList.toggle('active', data.liked);
                likeCountSpan.textContent = data.like_count;

                // Add animation
                if (data.liked) {
                    button.style.animation = 'pulse 0.3s ease-out';
                    setTimeout(() => {
                        button.style.animation = '';
                    }, 300);
                }
            } else {
                throw new Error(data.error || 'Failed to toggle like');
            }
        } catch (error) {
            console.error('Error toggling like:', error);
            
            // Revert optimistic update
            button.classList.toggle('active');
            likeCountSpan.textContent = originalCount;
            
            this.showAlert('Failed to update like. Please try again.', 'error');
        }
    }

    /**
     * Toggle post favorite
     */
    async toggleFavorite(button) {
        const postId = button.getAttribute('data-post-id');
        const isFavorited = button.classList.contains('active');

        // Optimistic UI update
        button.classList.toggle('active');

        try {
            const response = await fetch('api/favorite.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    post_id: parseInt(postId)
                })
            });

            const data = await response.json();

            if (data.success) {
                button.classList.toggle('active', data.favorited);
                
                const message = data.favorited ? 
                    'Post added to favorites!' : 
                    'Post removed from favorites.';
                this.showAlert(message, 'success');
            } else {
                throw new Error(data.error || 'Failed to toggle favorite');
            }
        } catch (error) {
            console.error('Error toggling favorite:', error);
            
            // Revert optimistic update
            button.classList.toggle('active');
            
            this.showAlert('Failed to update favorite. Please try again.', 'error');
        }
    }

    /**
     * Toggle post pin
     */
    async togglePin(button) {
        const postId = button.getAttribute('data-post-id');
        const postCard = button.closest('.post-card');
        const isPinned = postCard.classList.contains('pinned');
        
        const originalText = button.innerHTML;
        button.innerHTML = '<i class="icon" data-feather="loader"></i> Processing...';
        button.disabled = true;

        try {
            const response = await fetch('api/pin.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    post_id: parseInt(postId)
                })
            });

            const data = await response.json();

            if (data.success) {
                // Update UI
                postCard.classList.toggle('pinned', data.pinned);
                
                const pinIndicator = postCard.querySelector('.pin-indicator');
                if (data.pinned) {
                    if (!pinIndicator) {
                        const indicator = document.createElement('div');
                        indicator.className = 'pin-indicator';
                        indicator.innerHTML = '<i class="icon" data-feather="bookmark"></i> Pinned';
                        postCard.insertBefore(indicator, postCard.firstChild);
                    }
                    button.innerHTML = '<i class="icon" data-feather="bookmark"></i> Unpin';
                } else {
                    if (pinIndicator) {
                        pinIndicator.remove();
                    }
                    button.innerHTML = '<i class="icon" data-feather="bookmark"></i> Pin';
                }

                const message = data.pinned ? 
                    'Post pinned to top of profile!' : 
                    'Post unpinned from profile.';
                this.showAlert(message, 'success');
                
                // Re-initialize feather icons
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }

                // Close dropdown
                const dropdown = button.closest('.dropdown-menu');
                if (dropdown) {
                    dropdown.classList.remove('active');
                }

            } else {
                throw new Error(data.error || 'Failed to toggle pin');
            }
        } catch (error) {
            console.error('Error toggling pin:', error);
            this.showAlert('Failed to update pin status. Please try again.', 'error');
        } finally {
            button.innerHTML = originalText;
            button.disabled = false;
            
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        }
    }

    /**
     * Delete post
     */
    async deletePost(button) {
        const postId = button.getAttribute('data-post-id');
        const postCard = button.closest('.post-card');

        if (!confirm('Are you sure you want to delete this post? This action cannot be undone.')) {
            return;
        }

        const originalText = button.innerHTML;
        button.innerHTML = '<i class="icon" data-feather="loader"></i> Deleting...';
        button.disabled = true;

        try {
            const response = await fetch('api/delete-post.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    post_id: parseInt(postId)
                })
            });

            const data = await response.json();

            if (data.success) {
                // Animate post removal
                postCard.style.opacity = '0';
                postCard.style.transform = 'translateY(-20px)';
                postCard.style.transition = 'all 0.3s ease-out';
                
                setTimeout(() => {
                    postCard.remove();
                }, 300);

                this.showAlert('Post deleted successfully.', 'success');

                // Close dropdown
                const dropdown = button.closest('.dropdown-menu');
                if (dropdown) {
                    dropdown.classList.remove('active');
                }

            } else {
                throw new Error(data.error || 'Failed to delete post');
            }
        } catch (error) {
            console.error('Error deleting post:', error);
            this.showAlert('Failed to delete post. Please try again.', 'error');
        } finally {
            button.innerHTML = originalText;
            button.disabled = false;
            
            if (typeof feather !== 'undefined') {
                feather.replace();
            }
        }
    }

    /**
     * Setup comment modal functionality
     */
    setupCommentModal() {
        const commentForm = document.querySelector('.comment-form');
        
        if (commentForm) {
            commentForm.addEventListener('submit', (e) => {
                e.preventDefault();
                this.submitComment();
            });
        }

        // Handle comment deletion
        document.addEventListener('click', (e) => {
            if (e.target.matches('.comment-delete') || e.target.closest('.comment-delete')) {
                e.preventDefault();
                const commentId = e.target.closest('.comment').getAttribute('data-comment-id');
                this.deleteComment(commentId);
            }
        });
    }

    /**
     * Open comment modal
     */
    async openCommentModal(button) {
        const postId = button.getAttribute('data-post-id');
        this.currentPostId = postId;
        
        const modal = document.getElementById('commentModal');
        const commentsList = modal.querySelector('.comments-list');
        
        // Show modal
        modal.classList.add('active');
        document.body.style.overflow = 'hidden';
        
        // Load comments
        try {
            commentsList.innerHTML = '<div class="loading">Loading comments...</div>';
            
            const response = await fetch(`api/comment.php?post_id=${postId}`);
            const data = await response.json();
            
            if (data.success) {
                this.renderComments(data.comments);
            } else {
                throw new Error(data.error || 'Failed to load comments');
            }
        } catch (error) {
            console.error('Error loading comments:', error);
            commentsList.innerHTML = `
                <div class="error-state">
                    <p>Failed to load comments. Please try again.</p>
                </div>
            `;
        }
    }

    /**
     * Render comments in modal
     */
    renderComments(comments) {
        const commentsList = document.querySelector('.comments-list');
        
        if (comments.length === 0) {
            commentsList.innerHTML = `
                <div class="empty-state">
                    <p>No comments yet. Be the first to comment!</p>
                </div>
            `;
            return;
        }

        commentsList.innerHTML = comments.map(comment => `
            <div class="comment" data-comment-id="${comment.id}">
                <div class="comment-avatar">
                    ${comment.avatar}
                </div>
                <div class="comment-content">
                    <div class="comment-header">
                        <span class="comment-user">${this.escapeHtml(comment.username)}</span>
                        <div class="comment-meta">
                            <span class="comment-time">${comment.time_ago}</span>
                            ${comment.can_delete ? `
                                <button class="comment-delete" data-comment-id="${comment.id}">
                                    <i class="icon" data-feather="trash-2"></i>
                                </button>
                            ` : ''}
                        </div>
                    </div>
                    <p class="comment-text">${this.escapeHtml(comment.content)}</p>
                </div>
            </div>
        `).join('');

        // Re-initialize feather icons
        if (typeof feather !== 'undefined') {
            feather.replace();
        }
    }

    /**
     * Submit new comment
     */
    async submitComment() {
        const form = document.querySelector('.comment-form');
        const textarea = form.querySelector('textarea');
        const submitBtn = form.querySelector('button[type="submit"]');
        const content = textarea.value.trim();

        if (!content) {
            textarea.focus();
            return;
        }

        const originalBtnText = submitBtn.textContent;
        submitBtn.textContent = 'Posting...';
        submitBtn.disabled = true;

        try {
            const response = await fetch('api/comment.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    post_id: parseInt(this.currentPostId),
                    content: content
                })
            });

            const data = await response.json();

            if (data.success) {
                // Add new comment to list
                const commentsList = document.querySelector('.comments-list');
                const emptyState = commentsList.querySelector('.empty-state');
                
                if (emptyState) {
                    commentsList.innerHTML = '';
                }

                const commentElement = document.createElement('div');
                commentElement.className = 'comment';
                commentElement.setAttribute('data-comment-id', data.comment.id);
                commentElement.innerHTML = `
                    <div class="comment-avatar">
                        ${data.comment.avatar}
                    </div>
                    <div class="comment-content">
                        <div class="comment-header">
                            <span class="comment-user">${this.escapeHtml(data.comment.username)}</span>
                            <div class="comment-meta">
                                <span class="comment-time">${data.comment.time_ago}</span>
                                ${data.comment.can_delete ? `
                                    <button class="comment-delete" data-comment-id="${data.comment.id}">
                                        <i class="icon" data-feather="trash-2"></i>
                                    </button>
                                ` : ''}
                            </div>
                        </div>
                        <p class="comment-text">${this.escapeHtml(data.comment.content)}</p>
                    </div>
                `;

                commentsList.appendChild(commentElement);
                commentsList.scrollTop = commentsList.scrollHeight;

                // Update comment count in post
                const commentButtons = document.querySelectorAll(`[data-post-id="${this.currentPostId}"].comment-btn span`);
                commentButtons.forEach(span => {
                    span.textContent = data.comment_count;
                });

                // Clear form
                textarea.value = '';
                textarea.style.height = 'auto';

                // Re-initialize feather icons
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }

                this.showAlert('Comment posted successfully!', 'success');

            } else {
                throw new Error(data.error || 'Failed to post comment');
            }
        } catch (error) {
            console.error('Error posting comment:', error);
            this.showAlert('Failed to post comment. Please try again.', 'error');
        } finally {
            submitBtn.textContent = originalBtnText;
            submitBtn.disabled = false;
        }
    }

    /**
     * Delete comment
     */
    async deleteComment(commentId) {
        if (!confirm('Are you sure you want to delete this comment?')) {
            return;
        }

        try {
            const response = await fetch('api/comment.php', {
                method: 'DELETE',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    comment_id: parseInt(commentId)
                })
            });

            const data = await response.json();

            if (data.success) {
                // Remove comment from DOM
                const commentElement = document.querySelector(`[data-comment-id="${commentId}"]`);
                if (commentElement) {
                    commentElement.style.opacity = '0';
                    commentElement.style.transform = 'translateX(-20px)';
                    setTimeout(() => {
                        commentElement.remove();
                        
                        // Check if comments list is empty
                        const commentsList = document.querySelector('.comments-list');
                        if (!commentsList.children.length) {
                            commentsList.innerHTML = `
                                <div class="empty-state">
                                    <p>No comments yet. Be the first to comment!</p>
                                </div>
                            `;
                        }
                    }, 300);
                }

                // Update comment count
                const commentButtons = document.querySelectorAll(`[data-post-id="${this.currentPostId}"].comment-btn span`);
                commentButtons.forEach(span => {
                    span.textContent = data.comment_count;
                });

                this.showAlert('Comment deleted successfully.', 'success');

            } else {
                throw new Error(data.error || 'Failed to delete comment');
            }
        } catch (error) {
            console.error('Error deleting comment:', error);
            this.showAlert('Failed to delete comment. Please try again.', 'error');
        }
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

    showAlert(message, type = 'info') {
        // Use the main CarConnect instance if available
        if (window.CarConnect) {
            const app = new window.CarConnect();
            app.showAlert(message, type);
        } else {
            // Fallback alert
            const alertDiv = document.createElement('div');
            alertDiv.className = `alert alert-${type}`;
            alertDiv.textContent = message;
            alertDiv.style.cssText = `
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1000;
                padding: 1rem;
                border-radius: 0.5rem;
                color: white;
                background: ${type === 'error' ? '#ff4444' : type === 'success' ? '#00ff88' : '#00ccff'};
            `;
            
            document.body.appendChild(alertDiv);
            
            setTimeout(() => {
                alertDiv.remove();
            }, 3000);
        }
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    new PostManager();
});

// Export for other modules
window.PostManager = PostManager;
