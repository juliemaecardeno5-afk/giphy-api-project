class GiphyApp {
    constructor() {
        this.currentTab = 'trending';
        this.currentSearch = '';
        this.isLoading = false;
        this.categories = [
            { name: 'Trending', value: 'trending' },
            { name: 'Funny', value: 'funny' },
            { name: 'Reactions', value: 'reactions' },
            { name: 'Memes', value: 'memes' },
            { name: 'Gaming', value: 'gaming' },
            { name: 'Animals', value: 'animals' },
            { name: 'Anime', value: 'anime' },
            { name: 'Movies', value: 'movies' }
        ];
        this.init();
    }

    init() {
        this.bindEvents();
        this.loadContent();
        this.updateUserInterface();
    }

    bindEvents() {
        // Search form
        document.getElementById('searchForm').addEventListener('submit', (e) => {
            e.preventDefault();
            this.handleSearch();
        });

        // Tabs
        document.querySelectorAll('.tab').forEach(tab => {
            tab.addEventListener('click', () => {
                this.switchTab(tab.dataset.tab);
            });
        });

        // Categories
        document.querySelectorAll('.category-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                this.searchCategory(btn.dataset.category);
            });
        });

        // Modal close
        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal') || e.target.classList.contains('modal-close')) {
                this.closeModal();
            }
        });

        // Profile button
        const profileBtn = document.getElementById('profileBtn');
        if (profileBtn) {
            profileBtn.addEventListener('click', () => {
                this.showProfile();
            });
        }

        // Favorites button
        const favoritesBtn = document.getElementById('favoritesBtn');
        if (favoritesBtn) {
            favoritesBtn.addEventListener('click', () => {
                this.showFavorites();
            });
        }
    }

    async handleSearch() {
        const query = document.getElementById('searchInput').value.trim();
        if (query) {
            this.currentSearch = query;
            this.currentTab = 'search';
            this.updateActiveTab();
            await this.searchGifs(query);
            this.saveSearch(query);
        }
    }

    async searchCategory(category) {
        this.currentSearch = category;
        this.currentTab = 'search';
        this.updateActiveTab();
        await this.searchGifs(category);
        this.saveSearch(category);
    }

    async searchGifs(query, append = false) {
        if (this.isLoading) return;
        
        this.showLoading();
        this.isLoading = true;

        try {
            const response = await fetch(`api/search.php?q=${encodeURIComponent(query)}`);
            const data = await response.json();
            
            if (!append) {
                this.clearGrid();
            }
            
            if (data.data && data.data.length > 0) {
                this.displayGifs(data.data);
            } else {
                this.showEmptyState('No GIFs found. Try a different search!', 'fa-search');
            }
            
            this.hideLoading();
        } catch (error) {
            console.error('Search error:', error);
            this.showNotification('Failed to search GIFs', 'error');
        } finally {
            this.isLoading = false;
        }
    }

    async loadTrending() {
        this.showLoading();
        try {
            const response = await fetch('api/trending.php');
            const data = await response.json();
            
            this.clearGrid();
            if (data.data && data.data.length > 0) {
                this.displayGifs(data.data);
            }
            this.hideLoading();
        } catch (error) {
            console.error('Trending load error:', error);
            this.showNotification('Failed to load trending GIFs', 'error');
        }
    }

    async loadFavorites() {
        if (!this.isLoggedIn()) {
            this.showLoginModal();
            return;
        }

        this.showLoading();
        try {
            const response = await fetch('api/favorites.php');
            const data = await response.json();
            
            this.clearGrid();
            if (data.success && data.favorites.length > 0) {
                this.displayGifs(data.favorites);
            } else {
                this.showEmptyState('No favorites yet! Start saving your favorite GIFs.', 'fa-heart');
            }
            this.hideLoading();
        } catch (error) {
            console.error('Favorites load error:', error);
            this.showNotification('Failed to load favorites', 'error');
        }
    }

    displayGifs(gifs) {
        const grid = document.getElementById('gifGrid');
        
        gifs.forEach(gif => {
            const card = this.createGifCard(gif);
            grid.appendChild(card);
        });
    }

    createGifCard(gif) {
        const card = document.createElement('div');
        card.className = 'gif-card';
        card.innerHTML = `
            <img src="${gif.images.fixed_height.url}" 
                 alt="${gif.title}" 
                 class="gif-image"
                 loading="lazy">
            <div class="gif-overlay">
                <div class="gif-actions">
                    <button class="action-btn favorite ${this.isFavorite(gif.id) ? 'active' : ''}" 
                            onclick="app.toggleFavorite(event, '${gif.id}')">
                        <i class="fas fa-heart"></i>
                        <span>${this.isFavorite(gif.id) ? 'Saved' : 'Save'}</span>
                    </button>
                    <button class="action-btn download" onclick="app.downloadGif('${gif.id}', '${gif.images.original.url}')">
                        <i class="fas fa-download"></i>
                        <span>Download</span>
                    </button>
                    <button class="action-btn share" onclick="app.shareGif('${gif.id}', '${gif.url}')">
                        <i class="fas fa-share"></i>
                        <span>Share</span>
                    </button>
                </div>
            </div>
            <div class="gif-info">
                <div class="gif-title">${this.truncateTitle(gif.title)}</div>
                <div class="gif-stats">
                    <span>${this.formatNumber(gif.import_datetime)}</span>
                    <span>❤️ ${this.formatNumber(gif._count?.favorites || 0)}</span>
                </div>
            </div>
        `;

        // Add click event for modal
        card.querySelector('.gif-image').addEventListener('click', () => {
            this.showGifModal(gif);
        });

        return card;
    }

    async toggleFavorite(event, gifId) {
        event.stopPropagation();
        
        if (!this.isLoggedIn()) {
            this.showLoginModal();
            return;
        }

        const button = event.target.closest('.favorite');
        const isCurrentlyFavorite = button.classList.contains('active');

        try {
            const response = await fetch('api/favorites.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({
                    action: isCurrentlyFavorite ? 'remove' : 'add',
                    gif_id: gifId
                })
            });

            const result = await response.json();
            if (result.success) {
                button.classList.toggle('active');
                button.querySelector('span').textContent = button.classList.contains('active') ? 'Saved' : 'Save';
                this.showNotification(result.message, 'success');
                
                // Update favorites count if on profile
                if (this.currentTab === 'favorites' && isCurrentlyFavorite) {
                    this.loadFavorites();
                }
            }
        } catch (error) {
            console.error('Favorite error:', error);
            this.showNotification('Failed to update favorite', 'error');
        }
    }

    async downloadGif(gifId, gifUrl) {
        try {
            const response = await fetch(gifUrl);
            const blob = await response.blob();
            const url = window.URL.createObjectURL(blob);
            const a = document.createElement('a');
            a.style.display = 'none';
            a.href = url;
            a.download = `giphy-${gifId}.gif`;
            document.body.appendChild(a);
            a.click();
            window.URL.revokeObjectURL(url);
            document.body.removeChild(a);
            
            this.showNotification('GIF downloaded successfully!', 'success');
        } catch (error) {
            console.error('Download error:', error);
            this.showNotification('Failed to download GIF', 'error');
        }
    }

    async shareGif(gifId, gifUrl) {
        if (navigator.share) {
            try {
                await navigator.share({
                    title: 'Check out this GIF!',
                    url: gifUrl
                });
            } catch (error) {
                if (error.name !== 'AbortError') {
                    this.copyToClipboard(gifUrl);
                }
            }
        } else {
            this.copyToClipboard(gifUrl);
        }
    }

    async copyToClipboard(text) {
        try {
            await navigator.clipboard.writeText(text);
            this.showNotification('GIF link copied to clipboard!', 'success');
        } catch (error) {
            console.error('Copy error:', error);
            this.showNotification('Failed to copy link', 'error');
        }
    }

    showGifModal(gif) {
        const modal = document.createElement('div');
        modal.className = 'modal show';
        modal.innerHTML = `
            <div class="modal-content">
                <button class="modal-close">&times;</button>
                <img src="${gif.images.original.url}" 
                     alt="${gif.title}"
                     style="max-width: 100%; border-radius: 10px; margin-bottom: 1rem;">
                <h3>${gif.title}</h3>
                <p style="color: #666; margin-bottom: 1.5rem;">${gif.import_datetime}</p>
                <div class="modal-buttons">
                    <button class="btn btn-outline" onclick="app.downloadGif('${gif.id}', '${gif.images.original.url}')">
                        <i class="fas fa-download"></i> Download
                    </button>
                    <button class="btn btn-primary" onclick="app.shareGif('${gif.id}', '${gif.url}')">
                        <i class="fas fa-share"></i> Share
                    </button>
                </div>
            </div>
        `;
        document.body.appendChild(modal);
    }

    closeModal() {
        const modal = document.querySelector('.modal');
        if (modal) {
            modal.remove();
        }
    }

    switchTab(tabName) {
        this.currentTab = tabName;
        this.updateActiveTab();
        this.loadContent();
    }

    updateActiveTab() {
        document.querySelectorAll('.tab').forEach(tab => {
            tab.classList.toggle('active', tab.dataset.tab === this.currentTab);
        });
    }

    async loadContent() {
        switch (this.currentTab) {
            case 'trending':
                await this.loadTrending();
                break;
            case 'search':
                if (this.currentSearch) {
                    await this.searchGifs(this.currentSearch);
                }
                break;
            case 'favorites':
                await this.loadFavorites();
                break;
            case 'profile':
                await this.showProfile();
                break;
        }
    }

    async showProfile() {
        if (!this.isLoggedIn()) {
            this.showLoginModal();
            return;
        }

        this.currentTab = 'profile';
        this.updateActiveTab();

        try {
            const response = await fetch('api/profile.php');
            const data = await response.json();
            
            if (data.success) {
                this.displayProfile(data);
            }
        } catch (error) {
            console.error('Profile load error:', error);
            this.showNotification('Failed to load profile', 'error');
        }
    }

    displayProfile(data) {
        const grid = document.getElementById('gifGrid');
        grid.innerHTML = `
            <div class="profile-section" style="grid-column: 1 / -1;">
                <div class="profile-header">
                    <div class="profile-avatar">
                        ${data.user.username.charAt(0).toUpperCase()}
                    </div>
                    <div class="profile-info">
                        <h2>${data.user.username}</h2>
                        <p>Member since ${new Date(data.user.created_at).toLocaleDateString()}</p>
                    </div>
                </div>
                
                <div class="stats-grid">
                    <div class="stat-card">
                        <span class="stat-number">${data.stats.favorites_count}</span>
                        <span class="stat-label">Favorites</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">${data.stats.searches_count}</span>
                        <span class="stat-label">Searches</span>
                    </div>
                    <div class="stat-card">
                        <span class="stat-number">${data.stats.account_age}</span>
                        <span class="stat-label">Days</span>
                    </div>
                </div>

                ${data.search_history.length > 0 ? `
                    <div>
                        <h3>Recent Searches</h3>
                        <div class="search-history">
                            ${data.search_history.map(item => `
                                <div class="search-history-item" onclick="app.searchCategory('${item.search_query}')">
                                    ${item.search_query}
                                </div>
                            `).join('')}
                        </div>
                    </div>
                ` : ''}
            </div>
        `;
    }

    async showFavorites() {
        if (!this.isLoggedIn()) {
            this.showLoginModal();
            return;
        }

        this.currentTab = 'favorites';
        this.updateActiveTab();
        await this.loadFavorites();
    }

    async saveSearch(query) {
        if (!this.isLoggedIn()) return;

        try {
            await fetch('api/search_history.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                },
                body: JSON.stringify({ query: query })
            });
        } catch (error) {
            console.error('Save search error:', error);
        }
    }

    isFavorite(gifId) {
        // This would need to be implemented with actual favorite data
        return false;
    }

    isLoggedIn() {
        return document.querySelector('.user-menu') !== null;
    }

    showLoginModal() {
        this.showModal('Please log in to use this feature!', [
            { text: 'Login', action: 'window.location.href = "?login"', primary: false },
            { text: 'Sign Up', action: 'window.location.href = "?register"', primary: true }
        ]);
    }

    showModal(message, buttons = []) {
        const modal = document.createElement('div');
        modal.className = 'modal show';
        
        let buttonsHTML = buttons.map(btn => 
            `<button class="btn ${btn.primary ? 'btn-primary' : 'btn-outline'}" onclick="${btn.action}">${btn.text}</button>`
        ).join('');

        modal.innerHTML = `
            <div class="modal-content">
                <button class="modal-close">&times;</button>
                <p>${message}</p>
                <div class="modal-buttons">
                    ${buttonsHTML}
                    <button class="btn btn-outline" onclick="app.closeModal()">Cancel</button>
                </div>
            </div>
        `;

        document.body.appendChild(modal);
    }

    showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification show`;
        notification.style.background = this.getNotificationColor(type);
        notification.innerHTML = `
            <i class="fas ${this.getNotificationIcon(type)}"></i>
            ${message}
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.remove();
        }, 3000);
    }

    getNotificationColor(type) {
        const colors = {
            success: '#48bb78',
            error: '#f56565',
            warning: '#ed8936',
            info: '#4299e1'
        };
        return colors[type] || colors.info;
    }

    getNotificationIcon(type) {
        const icons = {
            success: 'fa-check-circle',
            error: 'fa-exclamation-circle',
            warning: 'fa-exclamation-triangle',
            info: 'fa-info-circle'
        };
        return icons[type] || icons.info;
    }

    showLoading() {
        let loading = document.querySelector('.loading');
        if (!loading) {
            loading = document.createElement('div');
            loading.className = 'loading';
            loading.innerHTML = '<div class="spinner"></div>';
            document.getElementById('gifGrid').appendChild(loading);
        }
    }

    hideLoading() {
        const loading = document.querySelector('.loading');
        if (loading) {
            loading.remove();
        }
    }

    clearGrid() {
        const grid = document.getElementById('gifGrid');
        grid.innerHTML = '';
    }

    showEmptyState(message, icon = 'fa-search') {
        const grid = document.getElementById('gifGrid');
        grid.innerHTML = `
            <div class="empty-state" style="grid-column: 1 / -1;">
                <i class="fas ${icon}"></i>
                <h3>${message}</h3>
                <p>Try searching for something else or check out trending GIFs!</p>
                <button class="btn btn-primary" onclick="app.switchTab('trending')">
                    <i class="fas fa-fire"></i> View Trending
                </button>
            </div>
        `;
    }

    truncateTitle(title, maxLength = 40) {
        return title.length > maxLength ? title.substring(0, maxLength) + '...' : title;
    }

    formatNumber(num) {
        if (typeof num === 'string' && num.includes('-')) {
            return new Date(num).toLocaleDateString();
        }
        return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
    }

    updateUserInterface() {
        // Update categories display
        const categoriesContainer = document.querySelector('.categories');
        if (categoriesContainer) {
            categoriesContainer.innerHTML = this.categories.map(cat => 
                `<button class="category-btn" data-category="${cat.value}">${cat.name}</button>`
            ).join('');
            
            // Re-bind category events
            document.querySelectorAll('.category-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    this.searchCategory(btn.dataset.category);
                });
            });
        }
    }
}

// Initialize the app when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.app = new GiphyApp();
});

// Infinite scroll
window.addEventListener('scroll', () => {
    if ((window.innerHeight + window.scrollY) >= document.body.offsetHeight - 1000) {
        // Load more content
        if (window.app && !window.app.isLoading) {
            // Implement pagination here if needed
        }
    }
});