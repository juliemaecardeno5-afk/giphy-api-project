<?php
require_once 'config/constants.php';
require_once 'includes/auth.php';
require_once 'includes/giphy.php';
require_once 'includes/favorites.php';

$auth = new Auth();
$giphy = new GiphyAPI(GIPHY_API_KEY);
$favorites = new Favorites();

// Security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Handle authentication with security checks
if (isset($_GET['logout'])) {
    $auth->logout();
    header("Location: " . BASE_URL . "?login");
    exit;
}

// Redirect to login if not authenticated (for protected pages)
$public_pages = ['login', 'register', ''];
$current_page = '';

// Determine current page safely
if (isset($_GET['dashboard'])) {
    $current_page = 'dashboard';
} elseif (isset($_GET['login'])) {
    $current_page = 'login';
} elseif (isset($_GET['register'])) {
    $current_page = 'register';
} else {
    $current_page = ''; // Homepage
}

if (!in_array($current_page, $public_pages) && !$auth->isLoggedIn()) {
    header("Location: " . BASE_URL . "?login&redirect=" . urlencode($_SERVER['REQUEST_URI']));
    exit;
}

// Redirect to dashboard if already logged in and trying to access login/register
if (($current_page == 'login' || $current_page == 'register') && $auth->isLoggedIn()) {
    header("Location: " . BASE_URL . "?dashboard");
    exit;
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF protection
    if (!isset($_POST['csrf_token']) || $_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        $error = "Security token invalid. Please try again.";
    } else {
        if (isset($_POST['action'])) {
            if ($_POST['action'] == 'login') {
                $result = $auth->login($_POST['username'], $_POST['password']);
                if ($result === true) {
                    $redirect = $_GET['redirect'] ?? 'dashboard';
                    header("Location: " . BASE_URL . "?" . $redirect);
                    exit;
                } else {
                    $error = $result;
                }
            } elseif ($_POST['action'] == 'register') {
                $result = $auth->register($_POST['username'], $_POST['email'], $_POST['password']);
                if ($result === true) {
                    header("Location: " . BASE_URL . "?dashboard");
                    exit;
                } else {
                    $error = $result;
                }
            }
        }
    }
}

// Generate CSRF token
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}

// Get data for dashboard
$trending_result = $giphy->trending(12);
$trending_gifs = $trending_result['data'] ?? [];

if ($auth->isLoggedIn()) {
    $user_favorites = $favorites->getUserFavorites($_SESSION['user_id']);
    $search_history = $favorites->getSearchHistory($_SESSION['user_id']);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIPHY API Dashboard</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .gif-modal {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.9);
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background: white;
            padding: 20px;
            border-radius: 8px;
            max-width: 500px;
            position: relative;
        }
        .modal-content .close {
            position: absolute;
            top: 10px;
            right: 15px;
            font-size: 24px;
            cursor: pointer;
        }
        .gif-image {
            cursor: pointer;
            transition: transform 0.2s;
        }
        .gif-image:hover {
            transform: scale(1.05);
        }
    </style>

<script>
function confirmLogout() {
    if (confirm('Are you sure you want to log out?')) {
        window.location.href = '?logout';
    }
}
</script>

</head>

<body>
    <header class="giphy-header">
        <div class="header-container">
            <a href="<?php echo BASE_URL; ?>" class="giphy-logo">
                <div class="giphy-logo-icon">G</div>
                <span>GIPHY API Dashboard</span>
            </a>
            <nav class="giphy-nav">
                <a href="docs/" class="nav-link">Documentation</a>
                <a href="docs/examples.php" class="nav-link">Examples</a>
                <a href="?dashboard" class="nav-link active">Dashboard</a>
            </nav>
            <div class="user-menu">
                <?php if ($auth->isLoggedIn()): ?>
                    <span class="user-welcome"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="#" onclick="confirmLogout()" class="btn btn-outline btn-sm">Logout</a>
                <?php else: ?>
                    <a href="?login" class="btn btn-outline">Login</a>
                    <a href="?register" class="btn btn-primary">Sign Up</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <main class="docs-content">
        <?php if (!$auth->isLoggedIn() && (isset($_GET['login']) || isset($_GET['register']))): ?>
            <!-- Authentication Forms -->
            <div class="auth-container">
                <h2><?php echo isset($_GET['login']) ? 'Login to GIPHY API' : 'Create GIPHY API Account'; ?></h2>
                
                <?php if (!empty($error)): ?>
                    <div class="error"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                
                <form class="auth-form" method="POST">
                    <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
                    <input type="hidden" name="action" value="<?php echo isset($_GET['login']) ? 'login' : 'register'; ?>">
                    
                    <?php if (isset($_GET['register'])): ?>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" placeholder="Enter your email" required>
                        </div>
                    <?php endif; ?>
                    
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" placeholder="Choose a username" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">
                        <?php echo isset($_GET['login']) ? 'Login' : 'Create Account'; ?>
                    </button>
                </form>
                
                <p style="text-align: center; margin-top: 1rem; color: var(--giphy-text-secondary);">
                    <?php if (isset($_GET['login'])): ?>
                        Don't have an account? <a href="?register" style="color: var(--giphy-blue);">Sign up here</a>
                    <?php else: ?>
                        Already have an account? <a href="?login" style="color: var(--giphy-blue);">Login here</a>
                    <?php endif; ?>
                </p>
            </div>

        <?php elseif ($auth->isLoggedIn()): ?>
            <!-- User Dashboard -->
            <section class="docs-hero">
                <h1 class="hero-title">API Dashboard</h1>
                <p class="hero-subtitle">
                    Welcome back, <?php echo htmlspecialchars($_SESSION['username']); ?>! 
                    Manage your API usage and explore GIFs.
                </p>
            </section>

            <!-- Stats Grid -->
            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-key"></i>
                    </div>
                    <h3 class="feature-title">API Key</h3>
                    <p class="feature-description">
                        <code style="background: var(--giphy-light); padding: 0.5rem; border-radius: 4px; font-size: 0.8rem; display: block;">
                            <?php echo GIPHY_API_KEY; ?>
                        </code>
                    </p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-heart"></i>
                    </div>
                    <h3 class="feature-title">Favorites</h3>
                    <p class="feature-description"><?php echo count($user_favorites); ?> saved GIFs</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon">
                        <i class="fas fa-search"></i>
                    </div>
                    <h3 class="feature-title">Searches</h3>
                    <p class="feature-description"><?php echo count($search_history); ?> recent searches</p>
                </div>
            </div>

            <!-- Quick Actions -->
            <section class="docs-section">
                <h2 class="section-title">Quick Actions</h2>
                <div class="hero-buttons">
                    <a href="docs/" class="btn btn-primary">
                        <i class="fas fa-book"></i> View Documentation
                    </a>
                    <a href="docs/examples.php" class="btn btn-outline">
                        <i class="fas fa-code"></i> Code Examples
                    </a>
                    <button onclick="testAPI()" class="btn btn-outline">
                        <i class="fas fa-bolt"></i> Test API
                    </button>
                </div>
            </section>

            <!-- Search Section -->
            <section class="docs-section">
                <h2 class="section-title">Search GIFs</h2>
                <div class="try-it-section">
                    <form class="try-it-form" id="dashboardSearchForm">
                        <div class="form-group">
                            <input type="text" class="form-input" id="dashboardSearch" placeholder="Search for GIFs..." required>
                        </div>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search"></i> Search
                        </button>
                    </form>
                    <div class="demo-grid" id="dashboardResults">
                        <!-- Results will appear here -->
                    </div>
                </div>
            </section>

            <!-- Recent Favorites -->
            <?php if (!empty($user_favorites)): ?>
            <section class="docs-section">
                <h2 class="section-title">Your Favorites</h2>
                <div class="demo-grid">
                    <?php foreach (array_slice($user_favorites, 0, 8) as $gif): ?>
                        <div class="demo-gif">
                            <img src="<?php echo $gif['images']['fixed_height']['url']; ?>" 
                                 alt="<?php echo htmlspecialchars($gif['title']); ?>"
                                 class="gif-image"
                                 data-gif-id="<?php echo $gif['id']; ?>">
                            <div class="gif-overlay">
                                <button class="action-btn favorite active" onclick="toggleFavorite('<?php echo $gif['id']; ?>')">
                                    <i class="fas fa-heart"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>
            <?php endif; ?>

            <!-- Trending GIFs -->
            <section class="docs-section">
                <h2 class="section-title">Currently Trending</h2>
                <div class="demo-grid">
                    <?php foreach ($trending_gifs as $gif): ?>
                        <div class="demo-gif">
                            <img src="<?php echo $gif['images']['fixed_height']['url']; ?>" 
                                 alt="<?php echo htmlspecialchars($gif['title']); ?>"
                                 class="gif-image"
                                 data-gif-id="<?php echo $gif['id']; ?>">
                            <div class="gif-overlay">
                                <button class="action-btn favorite" onclick="toggleFavorite('<?php echo $gif['id']; ?>')">
                                    <i class="far fa-heart"></i>
                                </button>
                                <button class="action-btn download" onclick="downloadGif('<?php echo $gif['id']; ?>', '<?php echo $gif['images']['original']['url']; ?>')">
                                    <i class="fas fa-download"></i>
                                </button>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

        <?php else: ?>
            <!-- Public Landing Page -->
            <section class="docs-hero">
                <h1 class="hero-title">GIPHY API</h1>
                <p class="hero-subtitle">
                    Access millions of GIFs with your API key. Get started in minutes.
                </p>
                
                <div class="api-key-box">
                    <strong>Your API Key:</strong>
                    <code class="api-key"><?php echo GIPHY_API_KEY; ?></code>
                </div>

                <div class="hero-buttons">
                    <a href="docs/" class="btn btn-primary">
                        <i class="fas fa-book"></i> Read Documentation
                    </a>
                    <a href="?register" class="btn btn-outline">
                        <i class="fas fa-user-plus"></i> Create Account
                    </a>
                </div>
            </section>

            <!-- Features -->
            <section class="docs-section">
                <h2 class="section-title">Why Use GIPHY API?</h2>
                <div class="features-grid">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h3 class="feature-title">Lightning Fast</h3>
                        <p class="feature-description">Global CDN ensures instant GIF delivery worldwide</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-infinity"></i>
                        </div>
                        <h3 class="feature-title">Massive Library</h3>
                        <p class="feature-description">Millions of GIFs, stickers, and emoji at your fingertips</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h3 class="feature-title">Enterprise Ready</h3>
                        <p class="feature-description">99.9% uptime SLA and comprehensive documentation</p>
                    </div>
                </div>
            </section>

            <!-- Trending Preview -->
            <section class="docs-section">
                <h2 class="section-title">Live API Demo</h2>
                <p>These GIFs are loaded in real-time using your API key:</p>
                <div class="demo-grid">
                    <?php foreach (array_slice($trending_gifs, 0, 6) as $gif): ?>
                        <div class="demo-gif">
                            <img src="<?php echo $gif['images']['fixed_height']['url']; ?>" 
                                 alt="<?php echo htmlspecialchars($gif['title']); ?>"
                                 class="gif-image"
                                 data-gif-id="<?php echo $gif['id']; ?>">
                        </div>
                    <?php endforeach; ?>
                </div>
            </section>

        <?php endif; ?>
    </main>

    <script>
        // Simple API test function
        function testAPI() {
            fetch('https://api.giphy.com/v1/gifs/trending?api_key=<?php echo GIPHY_API_KEY; ?>&limit=1')
                .then(response => response.json())
                .then(data => {
                    if (data.data) {
                        alert('✅ API is working! Trending GIFs loaded successfully.');
                    } else {
                        alert('❌ API test failed. Check your API key.');
                    }
                })
                .catch(error => {
                    alert('❌ API test failed: ' + error);
                });
        }

        // Handle GIF clicks to show in modal instead of going to Giphy.com
        document.addEventListener('click', function(e) {
            if (e.target.classList.contains('gif-image')) {
                const gifId = e.target.dataset.gifId;
                showGifDetails(gifId);
            }
        });

        function showGifDetails(gifId) {
            // Simple modal implementation
            const modal = document.createElement('div');
            modal.className = 'gif-modal';
            modal.innerHTML = `
                <div class="modal-content">
                    <span class="close" onclick="this.parentElement.parentElement.remove()">&times;</span>
                    <h3>GIF Details</h3>
                    <p>GIF ID: ${gifId}</p>
                    <p>This would show more details about the GIF using your API.</p>
                    <div style="margin-top: 20px;">
                        <button class="btn btn-primary" onclick="toggleFavorite('${gifId}')">
                            <i class="far fa-heart"></i> Add to Favorites
                        </button>
                        <button class="btn btn-outline" onclick="downloadGif('${gifId}', '')">
                            <i class="fas fa-download"></i> Download
                        </button>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
            
            // Close modal when clicking outside
            modal.addEventListener('click', function(e) {
                if (e.target === modal) {
                    modal.remove();
                }
            });
        }

        // Dashboard search functionality
        document.getElementById('dashboardSearchForm')?.addEventListener('submit', async function(e) {
            e.preventDefault();
            const query = document.getElementById('dashboardSearch').value;
            const resultsContainer = document.getElementById('dashboardResults');
            
            resultsContainer.innerHTML = '<div class="loading"><div class="spinner"></div></div>';
            
            try {
                // Save search history
                await fetch('api/save_search.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                    },
                    body: JSON.stringify({ query: query })
                });

                // Perform search
                const response = await fetch(`api/search.php?q=${encodeURIComponent(query)}&limit=8`);
                const data = await response.json();
                
                if (data.data && data.data.length > 0) {
                    resultsContainer.innerHTML = data.data.map(gif => `
                        <div class="demo-gif">
                            <img src="${gif.images.fixed_height.url}" 
                                 alt="${gif.title}"
                                 class="gif-image"
                                 data-gif-id="${gif.id}">
                            <div class="gif-overlay">
                                <button class="action-btn favorite" onclick="toggleFavorite('${gif.id}')">
                                    <i class="far fa-heart"></i>
                                </button>
                                <button class="action-btn download" onclick="downloadGif('${gif.id}', '${gif.images.original.url}')">
                                    <i class="fas fa-download"></i>
                                </button>
                            </div>
                        </div>
                    `).join('');
                } else {
                    resultsContainer.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; color: var(--giphy-text-secondary);">No results found</p>';
                }
            } catch (error) {
                resultsContainer.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; color: var(--giphy-pink);">Search failed</p>';
            }
        });

        function toggleFavorite(gifId) {
            alert('Favorite functionality would be added here for GIF: ' + gifId);
        }

        function downloadGif(gifId, gifUrl) {
            if (gifUrl) {
                const a = document.createElement('a');
                a.href = gifUrl;
                a.download = `giphy-${gifId}.gif`;
                a.click();
            } else {
                alert('Download URL not available for this GIF');
            }
        }
    </script>
</body>
</html>