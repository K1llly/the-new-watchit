<!-- Watchlist Selection Modal -->
<div id="watchlistModal" class="modal" style="display: none;">
    <div class="modal-overlay" onclick="closeWatchlistModal()"></div>
    <div class="modal-content" style="max-width: 500px;">
        <div class="modal-header">
            <h3>Add to Watchlist</h3>
            <button class="modal-close" onclick="closeWatchlistModal()">&times;</button>
        </div>

        <div class="modal-body">
            <div id="watchlistsList" class="watchlists-list">
                <div class="loading">Loading your watchlists...</div>
            </div>

            <div class="mt-3">
                <button class="btn btn-secondary btn-block" onclick="window.location.href='/watchlists/create'">
                    + Create New Watchlist
                </button>
            </div>
        </div>
    </div>
</div>

<style>
.modal {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: 9999;
    display: flex;
    align-items: center;
    justify-content: center;
}

.modal-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.7);
    backdrop-filter: blur(4px);
}

.modal-content {
    position: relative;
    background: var(--bg-card);
    border-radius: var(--radius-lg);
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
    max-height: 80vh;
    overflow: hidden;
    display: flex;
    flex-direction: column;
    width: 90%;
    max-width: 500px;
    animation: modalSlideIn 0.3s ease-out;
}

@keyframes modalSlideIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.modal-header {
    padding: 1.5rem;
    border-bottom: 1px solid var(--border-color);
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.modal-header h3 {
    margin: 0;
    font-size: 1.25rem;
}

.modal-close {
    background: none;
    border: none;
    font-size: 2rem;
    color: var(--text-secondary);
    cursor: pointer;
    padding: 0;
    width: 32px;
    height: 32px;
    display: flex;
    align-items: center;
    justify-content: center;
    border-radius: 50%;
    transition: all 0.2s;
}

.modal-close:hover {
    background: var(--bg-hover);
    color: var(--text-primary);
}

.modal-body {
    padding: 1.5rem;
    overflow-y: auto;
}

.watchlists-list {
    max-height: 400px;
    overflow-y: auto;
}

.watchlist-item {
    padding: 1rem;
    border: 1px solid var(--border-color);
    border-radius: var(--radius-md);
    margin-bottom: 0.75rem;
    cursor: pointer;
    transition: all 0.2s;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.watchlist-item:hover {
    border-color: var(--primary-color);
    background: var(--bg-hover);
    transform: translateX(4px);
}

.watchlist-item.in-watchlist {
    background: var(--bg-secondary);
    border-color: var(--success);
    cursor: default;
}

.watchlist-item.in-watchlist:hover {
    transform: none;
}

.watchlist-info h4 {
    margin: 0 0 0.25rem 0;
    font-size: 1rem;
}

.watchlist-info p {
    margin: 0;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.watchlist-badge {
    padding: 0.25rem 0.75rem;
    border-radius: var(--radius-sm);
    font-size: 0.75rem;
    font-weight: 600;
}

.watchlist-badge.added {
    background: var(--success-bg);
    color: var(--success);
}

.loading {
    text-align: center;
    padding: 2rem;
    color: var(--text-secondary);
}

.empty-state {
    text-align: center;
    padding: 2rem;
    color: var(--text-secondary);
}

.empty-state p {
    margin-bottom: 1rem;
}
</style>

<script>
let currentMovieId = null;
let userWatchlists = [];

async function openWatchlistModal(movieId) {
    currentMovieId = movieId;
    const modal = document.getElementById('watchlistModal');
    modal.style.display = 'flex';

    // Load user's watchlists
    await loadUserWatchlists();
}

function closeWatchlistModal() {
    const modal = document.getElementById('watchlistModal');
    modal.style.display = 'none';
    currentMovieId = null;
}

async function loadUserWatchlists() {
    const container = document.getElementById('watchlistsList');
    container.innerHTML = '<div class="loading">Loading your watchlists...</div>';

    try {
        const response = await fetch('/api/watchlists/user', {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });

        const data = await response.json();

        if (data.success && data.data) {
            userWatchlists = data.data;

            if (userWatchlists.length === 0) {
                container.innerHTML = `
                    <div class="empty-state">
                        <p>You don't have any watchlists yet.</p>
                        <p>Create one to start organizing your movies!</p>
                    </div>
                `;
            } else {
                renderWatchlists();
            }
        } else {
            container.innerHTML = '<div class="empty-state">Failed to load watchlists</div>';
        }
    } catch (error) {
        console.error('Error loading watchlists:', error);
        container.innerHTML = '<div class="empty-state">Error loading watchlists</div>';
    }
}

async function renderWatchlists() {
    const container = document.getElementById('watchlistsList');

    // Check which watchlists already contain this movie
    const checks = await Promise.all(
        userWatchlists.map(wl => checkMovieInWatchlist(wl.id, currentMovieId))
    );

    let html = '';
    userWatchlists.forEach((watchlist, index) => {
        const inWatchlist = checks[index];
        const itemClass = inWatchlist ? 'watchlist-item in-watchlist' : 'watchlist-item';
        const onclick = inWatchlist ? '' : `onclick="addToSpecificWatchlist(${watchlist.id}, '${watchlist.name}')"`;

        html += `
            <div class="${itemClass}" ${onclick}>
                <div class="watchlist-info">
                    <h4>${escapeHtml(watchlist.name)}</h4>
                    ${watchlist.description ? `<p>${escapeHtml(watchlist.description)}</p>` : ''}
                </div>
                ${inWatchlist ? '<span class="watchlist-badge added">✓ Already Added</span>' : ''}
            </div>
        `;
    });

    container.innerHTML = html;
}

async function checkMovieInWatchlist(watchlistId, movieId) {
    try {
        const response = await fetch(`/api/watchlists/${watchlistId}/has-movie/${movieId}`, {
            headers: {
                'X-CSRF-TOKEN': csrfToken
            }
        });
        const data = await response.json();
        return data.success && data.data && data.data.in_watchlist;
    } catch (error) {
        return false;
    }
}

async function addToSpecificWatchlist(watchlistId, watchlistName) {
    try {
        const response = await fetch(`/api/watchlists/${watchlistId}/movies`, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrfToken
            },
            body: JSON.stringify({ movie_id: currentMovieId })
        });

        const data = await response.json();

        if (data.success) {
            showNotification(`Added to ${watchlistName}!`, 'success');
            closeWatchlistModal();

            // Update button if on movie page
            const button = document.querySelector(`[onclick*="addToWatchlist(${currentMovieId})"]`);
            if (button) {
                button.textContent = '✓ In Watchlist';
                button.classList.add('btn-success');
                button.classList.remove('btn-secondary');
            }
        } else {
            showNotification(data.message || 'Failed to add to watchlist', 'error');
        }
    } catch (error) {
        console.error('Error adding to watchlist:', error);
        showNotification('An error occurred', 'error');
    }
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Close modal when clicking outside
document.addEventListener('click', (e) => {
    const modal = document.getElementById('watchlistModal');
    if (e.target === modal) {
        closeWatchlistModal();
    }
});

// Close modal with Escape key
document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
        closeWatchlistModal();
    }
});
</script>
