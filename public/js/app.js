/**
 * WatchIt - Main Application JavaScript
 */

// CSRF Token for AJAX requests
const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;

/**
 * Make an API request with CSRF token
 */
async function apiRequest(url, options = {}) {
    const defaultOptions = {
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'X-Requested-With': 'XMLHttpRequest',
        },
    };

    const mergedOptions = {
        ...defaultOptions,
        ...options,
        headers: {
            ...defaultOptions.headers,
            ...options.headers,
        },
    };

    try {
        const response = await fetch(url, mergedOptions);
        const data = await response.json();

        if (!response.ok) {
            throw new Error(data.message || 'Request failed');
        }

        return data;
    } catch (error) {
        console.error('API Error:', error);
        throw error;
    }
}

/**
 * Rate a movie
 */
async function rateMovie(movieId, rating = null) {
    if (!csrfToken) {
        window.location.href = '/login';
        return;
    }

    if (rating === null) {
        // Show rating modal
        const existingModal = document.getElementById('rating-modal');
        if (existingModal) existingModal.remove();

        const modal = document.createElement('div');
        modal.id = 'rating-modal';
        modal.dataset.movieId = movieId;
        modal.innerHTML = `
            <div class="modal-overlay" onclick="closeRatingModal()"></div>
            <div class="modal-content" style="min-width: 400px; max-width: 500px;">
                <h3 style="margin-bottom: 0.5rem;">Rate this movie</h3>
                <p style="font-size: 0.875rem; color: var(--text-secondary); margin-bottom: 1rem;">
                    Select a rating and optionally add your thoughts
                </p>
                <div class="rating-stars interactive" style="font-size: 2rem; justify-content: center; margin-bottom: 1rem;">
                    ${[1, 2, 3, 4, 5].map(i => `
                        <span class="star empty" data-value="${i}" onclick="selectRating(${i})">&#9734;</span>
                    `).join('')}
                </div>
                <div style="text-align: left; margin-bottom: 1rem;">
                    <label for="modal-review-text" style="display: block; font-weight: 500; margin-bottom: 0.5rem; font-size: 0.875rem;">
                        Add a note (optional)
                    </label>
                    <textarea
                        id="modal-review-text"
                        placeholder="Share your thoughts about this movie..."
                        rows="4"
                        maxlength="1000"
                        style="width: 100%; padding: 0.75rem; border: 1px solid var(--border-color); border-radius: var(--radius-sm); font-family: inherit; resize: vertical; background: var(--bg-secondary); color: var(--text-primary);"
                    ></textarea>
                    <small style="color: var(--text-secondary); font-size: 0.75rem;">
                        <span id="modal-char-count">0</span>/1000 characters
                    </small>
                </div>
                <div style="display: flex; gap: 0.5rem; justify-content: flex-end;">
                    <button class="btn btn-ghost" onclick="closeRatingModal()">Cancel</button>
                    <button id="submit-rating-btn" class="btn btn-primary" onclick="submitRatingFromModal(${movieId})" disabled>
                        Submit Rating
                    </button>
                </div>
            </div>
        `;
        modal.style.cssText = `
            position: fixed;
            inset: 0;
            z-index: 9999;
            display: flex;
            justify-content: center;
            align-items: center;
        `;

        const style = document.createElement('style');
        style.textContent = `
            .modal-overlay {
                position: absolute;
                inset: 0;
                background: rgba(0, 0, 0, 0.8);
            }
            .modal-content {
                position: relative;
                background: var(--bg-card);
                padding: 2rem;
                border-radius: var(--radius-md);
                text-align: center;
                min-width: 300px;
                max-height: 90vh;
                overflow-y: auto;
            }
            #rating-modal .rating-stars .star {
                cursor: pointer;
                transition: transform 0.2s;
            }
            #rating-modal .rating-stars .star:hover {
                transform: scale(1.2);
                color: var(--star-gold);
            }
        `;
        modal.appendChild(style);
        document.body.appendChild(modal);

        // Add character counter
        const textarea = document.getElementById('modal-review-text');
        const charCount = document.getElementById('modal-char-count');
        textarea.addEventListener('input', () => {
            charCount.textContent = textarea.value.length;
        });

        return;
    }

    try {
        const data = await apiRequest('/api/ratings', {
            method: 'POST',
            body: JSON.stringify({ movie_id: movieId, rating: rating }),
        });

        if (data.success) {
            showNotification('Rating saved!', 'success');
            closeRatingModal();

            // Reload page after short delay to show updated rating badge
            setTimeout(() => location.reload(), 500);
        }
    } catch (error) {
        showNotification(error.message || 'Failed to save rating', 'error');
    }
}

let selectedRating = 0;

function selectRating(rating) {
    selectedRating = rating;

    // Highlight stars
    const stars = document.querySelectorAll('#rating-modal .star');
    stars.forEach((star, index) => {
        if (index < rating) {
            star.classList.add('full');
            star.classList.remove('empty');
            star.innerHTML = '&#9733;';
        } else {
            star.classList.remove('full');
            star.classList.add('empty');
            star.innerHTML = '&#9734;';
        }
    });

    // Enable submit button
    const submitBtn = document.getElementById('submit-rating-btn');
    if (submitBtn) {
        submitBtn.disabled = false;
    }
}

async function submitRatingFromModal(movieId) {
    if (selectedRating === 0) {
        showNotification('Please select a rating', 'error');
        return;
    }

    const reviewText = document.getElementById('modal-review-text')?.value.trim() || '';

    try {
        const data = await apiRequest('/api/ratings', {
            method: 'POST',
            body: JSON.stringify({
                movie_id: movieId,
                rating: selectedRating,
                review: reviewText
            }),
        });

        if (data.success) {
            showNotification(reviewText ? 'Rating and review saved!' : 'Rating saved!', 'success');
            closeRatingModal();
            selectedRating = 0;

            // Reload page after short delay to show updated rating
            setTimeout(() => location.reload(), 500);
        }
    } catch (error) {
        showNotification(error.message || 'Failed to save rating', 'error');
    }
}

function closeRatingModal() {
    const modal = document.getElementById('rating-modal');
    if (modal) modal.remove();
    selectedRating = 0;
}

/**
 * Add movie to watchlist (one watchlist per user)
 */
async function addToWatchlist(movieId) {
    if (!csrfToken) {
        window.location.href = '/login';
        return;
    }

    const button = event?.target;
    if (button) {
        button.disabled = true;
        button.textContent = 'Adding...';
    }

    try {
        const response = await fetch('/api/watchlists/quick-add', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ movie_id: movieId })
        });

        const data = await response.json();

        if (data.success) {
            showNotification(data.message || 'Added to My Watchlist!', 'success');

            if (button) {
                button.textContent = '✓ In Watchlist';
                button.classList.add('btn-success');
                button.classList.remove('btn-secondary');
            }
        } else {
            showNotification(data.message || 'Failed to add to watchlist', 'error');

            if (button) {
                button.disabled = false;
                button.textContent = '+ Add to Watchlist';
            }
        }
    } catch (error) {
        console.error('Error adding to watchlist:', error);
        showNotification('An error occurred. Please try again.', 'error');

        if (button) {
            button.disabled = false;
            button.textContent = '+ Add to Watchlist';
        }
    }
}

/**
 * Show notification
 */
function showNotification(message, type = 'info') {
    // Remove existing notifications
    document.querySelectorAll('.notification').forEach(n => n.remove());

    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.textContent = message;
    notification.style.cssText = `
        position: fixed;
        top: 80px;
        right: 20px;
        padding: 1rem 1.5rem;
        border-radius: var(--radius-md);
        background: var(--bg-card);
        border: 1px solid ${type === 'success' ? 'var(--success)' : type === 'error' ? 'var(--error)' : 'var(--border-color)'};
        color: ${type === 'success' ? 'var(--success)' : type === 'error' ? 'var(--error)' : 'var(--text-primary)'};
        z-index: 9999;
        animation: slideIn 0.3s ease;
    `;

    document.body.appendChild(notification);

    // Auto-remove after 3 seconds
    setTimeout(() => {
        notification.style.animation = 'slideOut 0.3s ease';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
}

// Add animation styles
const animStyles = document.createElement('style');
animStyles.textContent = `
    @keyframes slideIn {
        from { transform: translateX(100%); opacity: 0; }
        to { transform: translateX(0); opacity: 1; }
    }
    @keyframes slideOut {
        from { transform: translateX(0); opacity: 1; }
        to { transform: translateX(100%); opacity: 0; }
    }
`;
document.head.appendChild(animStyles);

/**
 * Debounce function
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Search autocomplete
 */
document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.querySelector('.header-search input');
    if (searchInput) {
        // Could add autocomplete functionality here
        searchInput.addEventListener('keydown', (e) => {
            if (e.key === 'Enter') {
                e.target.closest('form').submit();
            }
        });
    }

    // Auto-hide alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.animation = 'slideOut 0.3s ease';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });
});

/**
 * Smooth scroll for horizontal movie rows
 */
document.querySelectorAll('.movie-row').forEach(row => {
    let isDown = false;
    let startX;
    let scrollLeft;

    row.addEventListener('mousedown', (e) => {
        isDown = true;
        row.style.cursor = 'grabbing';
        startX = e.pageX - row.offsetLeft;
        scrollLeft = row.scrollLeft;
    });

    row.addEventListener('mouseleave', () => {
        isDown = false;
        row.style.cursor = 'grab';
    });

    row.addEventListener('mouseup', () => {
        isDown = false;
        row.style.cursor = 'grab';
    });

    row.addEventListener('mousemove', (e) => {
        if (!isDown) return;
        e.preventDefault();
        const x = e.pageX - row.offsetLeft;
        const walk = (x - startX) * 2;
        row.scrollLeft = scrollLeft - walk;
    });
});

console.log('WatchIt app initialized');
