class GiphyDocs {
    constructor() {
        this.apiKey = 'pEkn32ihtGDydldRQHXS1XCouWrrNnwQ';
        this.init();
    }

    init() {
        this.bindEvents();
        this.highlightCode();
        this.setupCopyButtons();
    }

    bindEvents() {
        // Quick start form
        document.getElementById('quickStartForm')?.addEventListener('submit', (e) => {
            e.preventDefault();
            this.runQuickSearch();
        });

        // Search API form
        document.getElementById('searchApiForm')?.addEventListener('submit', (e) => {
            e.preventDefault();
            this.runSearchAPI();
        });

        // Smooth scroll for sidebar links
        document.querySelectorAll('.sidebar-link').forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                const targetId = link.getAttribute('href').substring(1);
                this.scrollToSection(targetId);
            });
        });

        // Global search
        document.getElementById('globalSearch')?.addEventListener('input', (e) => {
            this.handleGlobalSearch(e.target.value);
        });
    }

    async runQuickSearch() {
        const query = document.getElementById('quickSearch').value;
        const resultsContainer = document.getElementById('quickResults');
        
        resultsContainer.innerHTML = '<div class="loading"><div class="spinner"></div></div>';

        try {
            const response = await fetch(`../api/search.php?q=${encodeURIComponent(query)}&limit=6`);
            const data = await response.json();
            
            if (data.data && data.data.length > 0) {
                resultsContainer.innerHTML = data.data.map(gif => `
                    <div class="demo-gif" onclick="window.open('${gif.url}', '_blank')">
                        <img src="${gif.images.fixed_height.url}" alt="${gif.title}">
                    </div>
                `).join('');
            } else {
                resultsContainer.innerHTML = '<p style="color: var(--giphy-text-secondary); text-align: center;">No results found</p>';
            }
        } catch (error) {
            console.error('Search error:', error);
            resultsContainer.innerHTML = '<p style="color: var(--giphy-pink); text-align: center;">Search failed</p>';
        }
    }

    async runSearchAPI() {
        const query = document.getElementById('searchQuery').value;
        const limit = document.getElementById('searchLimit').value;
        const resultsContainer = document.getElementById('searchResults');
        
        resultsContainer.innerHTML = '<div class="loading"><div class="spinner"></div></div>';

        try {
            const response = await fetch(`../api/search.php?q=${encodeURIComponent(query)}&limit=${limit}`);
            const data = await response.json();
            
            if (data.data && data.data.length > 0) {
                resultsContainer.innerHTML = data.data.map(gif => `
                    <div class="demo-gif" onclick="window.open('${gif.url}', '_blank')">
                        <img src="${gif.images.fixed_height.url}" alt="${gif.title}">
                        <div style="position: absolute; bottom: 5px; left: 5px; background: rgba(0,0,0,0.7); color: white; padding: 2px 5px; border-radius: 3px; font-size: 0.7rem;">
                            ${gif.title.substring(0, 20)}...
                        </div>
                    </div>
                `).join('');
            } else {
                resultsContainer.innerHTML = '<p style="color: var(--giphy-text-secondary); text-align: center;">No results found</p>';
            }
        } catch (error) {
            console.error('Search error:', error);
            resultsContainer.innerHTML = '<p style="color: var(--giphy-pink); text-align: center;">Search failed</p>';
        }
    }

    scrollToSection(sectionId) {
        const section = document.getElementById(sectionId);
        if (section) {
            section.scrollIntoView({ behavior: 'smooth' });
            
            // Update active sidebar link
            document.querySelectorAll('.sidebar-link').forEach(link => {
                link.classList.remove('active');
            });
            document.querySelector(`.sidebar-link[href="#${sectionId}"]`).classList.add('active');
        }
    }

    highlightCode() {
        // Simple code highlighting
        document.querySelectorAll('pre code').forEach(block => {
            const code = block.innerHTML;
            
            // PHP highlighting
            let highlighted = code
                .replace(/(&lt;\?php|\?&gt;)/g, '<span class="code-keyword">$1</span>')
                .replace(/(\$[a-zA-Z_][a-zA-Z0-9_]*)/g, '<span class="code-keyword">$1</span>')
                .replace(/(function|echo|return|foreach|as|true|false)/g, '<span class="code-keyword">$1</span>')
                .replace(/'[^']*'/g, '<span class="code-string">$&</span>')
                .replace(/\/\/.*$/gm, '<span class="code-comment">$&</span>');
            
            // JavaScript highlighting
            highlighted = highlighted
                .replace(/(const|let|var|async|await|return|function)/g, '<span class="code-keyword">$1</span>')
                .replace(/'[^']*'|`[^`]*`/g, '<span class="code-string">$&</span>')
                .replace(/(fetch|json)/g, '<span class="code-function">$1</span>');
            
            block.innerHTML = highlighted;
        });
    }

    setupCopyButtons() {
        document.querySelectorAll('.copy-btn').forEach(button => {
            button.addEventListener('click', () => {
                const codeBlock = button.closest('.code-block').querySelector('code');
                const text = codeBlock.textContent;
                
                navigator.clipboard.writeText(text).then(() => {
                    const originalText = button.textContent;
                    button.textContent = 'Copied!';
                    button.style.background = 'var(--giphy-green)';
                    
                    setTimeout(() => {
                        button.textContent = originalText;
                        button.style.background = '';
                    }, 2000);
                });
            });
        });
    }

    handleGlobalSearch(query) {
        if (query.length < 2) return;
        
        const sections = document.querySelectorAll('.docs-section');
        const searchTerm = query.toLowerCase();
        
        sections.forEach(section => {
            const text = section.textContent.toLowerCase();
            if (text.includes(searchTerm)) {
                section.style.display = 'block';
                section.classList.add('fade-in-up');
            } else {
                section.style.display = 'none';
            }
        });
    }
}

// Initialize docs when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.giphyDocs = new GiphyDocs();
});

// Smooth scrolling for anchor links
document.addEventListener('click', (e) => {
    if (e.target.matches('a[href^="#"]')) {
        e.preventDefault();
        const targetId = e.target.getAttribute('href').substring(1);
        const targetElement = document.getElementById(targetId);
        if (targetElement) {
            targetElement.scrollIntoView({ behavior: 'smooth' });
        }
    }
});