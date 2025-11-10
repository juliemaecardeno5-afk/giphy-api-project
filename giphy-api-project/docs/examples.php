<?php
require_once '../config/constants.php';
require_once '../includes/auth.php';
require_once '../includes/giphy.php';

$auth = new Auth();
$giphy = new GiphyAPI(GIPHY_API_KEY);

// Get sample data for live demos
$trending_result = $giphy->trending(6);
$trending_gifs = $trending_result['data'] ?? [];

$search_result = $giphy->search('hello', 4);
$search_gifs = $search_result['data'] ?? [];

$random_result = $giphy->random();
$random_gif = $random_result['data'] ?? [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIPHY API Examples - Live Code Demos</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        .example-live {
            background: var(--giphy-light);
            border-radius: 12px;
            padding: 1.5rem;
            margin: 1.5rem 0;
            border: 1px solid var(--giphy-border);
        }
        .example-output {
            background: var(--giphy-dark);
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1rem;
            min-height: 100px;
        }
        .run-btn {
            background: var(--giphy-green);
            color: var(--giphy-dark);
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            margin: 0.5rem 0;
        }
        .run-btn:hover {
            background: var(--giphy-blue);
            color: white;
        }
        .code-tabs {
            display: flex;
            gap: 0.5rem;
            margin-bottom: 1rem;
        }
        .code-tab {
            background: var(--giphy-gray);
            border: 1px solid var(--giphy-border);
            padding: 0.5rem 1rem;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .code-tab.active {
            background: var(--giphy-blue);
            color: white;
        }
        .code-content {
            display: none;
        }
        .code-content.active {
            display: block;
        }
        .language-badge {
            background: var(--giphy-purple);
            color: white;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: bold;
            margin-right: 0.5rem;
        }
    </style>
</head>
<body>
    <header class="giphy-header">
        <div class="header-container">
            <a href="../" class="giphy-logo">
                <div class="giphy-logo-icon">G</div>
                <span>GIPHY API Examples</span>
            </a>
            <nav class="giphy-nav">
                <a href="index.php" class="nav-link">Documentation</a>
                <a href="examples.php" class="nav-link active">Examples</a>
                <a href="../?dashboard" class="nav-link">Dashboard</a>
            </nav>
            <div class="user-menu">
                <?php if ($auth->isLoggedIn()): ?>
                    <span class="user-welcome"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                    <a href="../?logout" class="btn btn-outline btn-sm">Logout</a>
                <?php else: ?>
                    <a href="../?login" class="btn btn-outline">Login</a>
                <?php endif; ?>
            </div>
        </div>
    </header>

    <div class="main-layout">
        <nav class="docs-sidebar">
            <div class="sidebar-content">
                <div class="sidebar-section">
                    <div class="sidebar-title">Live Examples</div>
                    <a href="#javascript" class="sidebar-link active">JavaScript</a>
                    <a href="#php" class="sidebar-link">PHP</a>
                    <a href="#python" class="sidebar-link">Python</a>
                    <a href="#react" class="sidebar-link">React</a>
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-title">API Endpoints</div>
                    <a href="#search-demo" class="sidebar-link">Search Demo</a>
                    <a href="#trending-demo" class="sidebar-link">Trending Demo</a>
                    <a href="#random-demo" class="sidebar-link">Random GIF</a>
                </div>
                <div class="sidebar-section">
                    <div class="sidebar-title">Use Cases</div>
                    <a href="#chat-app" class="sidebar-link">Chat Application</a>
                    <a href="#social-media" class="sidebar-link">Social Media</a>
                    <a href="#website" class="sidebar-link">Website Integration</a>
                </div>
            </div>
        </nav>

        <main class="docs-content">
            <section class="docs-hero">
                <h1 class="hero-title">Live API Examples</h1>
                <p class="hero-subtitle">Real working code examples using your API key</p>
                <div class="api-key-box">
                    <strong>API Key:</strong> 
                    <code class="api-key"><?php echo GIPHY_API_KEY; ?></code>
                </div>
            </section>

            <!-- JavaScript Examples -->
            <section id="javascript" class="docs-section">
                <h2 class="section-title">JavaScript Examples</h2>
                
                <div class="example-live">
                    <h3>Basic Search Function</h3>
                    <p>Search for GIFs using JavaScript Fetch API</p>
                    
                    <div class="code-tabs">
                        <div class="code-tab active" onclick="showCode('js-search')">JavaScript</div>
                        <div class="code-tab" onclick="showCode('html-search')">HTML</div>
                    </div>
                    
                    <div id="js-search" class="code-content active">
                        <div class="code-block">
                            <div class="code-header">
                                <span class="code-language">JavaScript</span>
                                <button class="copy-btn">Copy</button>
                            </div>
                            <pre><code>async function searchGIFs(query, limit = 10) {
    const apiKey = '<?php echo GIPHY_API_KEY; ?>';
    const url = `https://api.giphy.com/v1/gifs/search?api_key=${apiKey}&q=${query}&limit=${limit}`;
    
    try {
        const response = await fetch(url);
        const data = await response.json();
        
        if (data.data) {
            return data.data;
        } else {
            throw new Error('No GIFs found');
        }
    } catch (error) {
        console.error('Search failed:', error);
        return [];
    }
}

// Usage example
const gifs = await searchGIFs('cats', 5);
gifs.forEach(gif => {
    console.log(gif.title, gif.images.fixed_height.url);
});</code></pre>
                        </div>
                    </div>
                    
                    <div id="html-search" class="code-content">
                        <div class="code-block">
                            <div class="code-header">
                                <span class="code-language">HTML</span>
                                <button class="copy-btn">Copy</button>
                            </div>
                            <pre><code>&lt;!DOCTYPE html&gt;
&lt;html&gt;
&lt;head&gt;
    &lt;title&gt;GIPHY Search&lt;/title&gt;
&lt;/head&gt;
&lt;body&gt;
    &lt;div id="search-container"&gt;
        &lt;input type="text" id="search-input" placeholder="Search GIFs..."&gt;
        &lt;button onclick="performSearch()"&gt;Search&lt;/button&gt;
        &lt;div id="results"&gt;&lt;/div&gt;
    &lt;/div&gt;

    &lt;script&gt;
        // Include the searchGIFs function from above
        async function performSearch() {
            const query = document.getElementById('search-input').value;
            const results = await searchGIFs(query, 8);
            displayResults(results);
        }

        function displayResults(gifs) {
            const container = document.getElementById('results');
            container.innerHTML = gifs.map(gif => `
                &lt;img src="${gif.images.fixed_height.url}" 
                     alt="${gif.title}"
                     style="width: 200px; height: 200px; object-fit: cover;"&gt;
            `).join('');
        }
    &lt;/script&gt;
&lt;/body&gt;
&lt;/html&gt;</code></pre>
                        </div>
                    </div>
                    
                    <button class="run-btn" onclick="runJSSearch()">
                        <i class="fas fa-play"></i> Run Live Demo
                    </button>
                    
                    <div class="example-output" id="js-search-output">
                        <p>Click "Run Live Demo" to see results here</p>
                    </div>
                </div>

                <div class="example-live">
                    <h3>Trending GIFs Loader</h3>
                    <p>Load currently trending GIFs with infinite scroll</p>
                    
                    <div class="code-block">
                        <div class="code-header">
                            <span class="code-language">JavaScript</span>
                            <button class="copy-btn">Copy</button>
                        </div>
                        <pre><code>class GIPHYLoader {
    constructor() {
        this.apiKey = '<?php echo GIPHY_API_KEY; ?>';
        this.offset = 0;
        this.loading = false;
    }

    async loadTrending(limit = 10) {
        if (this.loading) return;
        
        this.loading = true;
        const url = `https://api.giphy.com/v1/gifs/trending?api_key=${this.apiKey}&limit=${limit}&offset=${this.offset}`;
        
        try {
            const response = await fetch(url);
            const data = await response.json();
            
            this.offset += data.data.length;
            this.loading = false;
            
            return data.data;
        } catch (error) {
            console.error('Failed to load trending GIFs:', error);
            this.loading = false;
            return [];
        }
    }

    // Auto-load more when scrolling to bottom
    setupInfiniteScroll(container) {
        window.addEventListener('scroll', () => {
            if (window.innerHeight + window.scrollY >= document.body.offsetHeight - 500) {
                this.loadTrending().then(gifs => {
                    this.appendGIFs(gifs, container);
                });
            }
        });
    }

    appendGIFs(gifs, container) {
        gifs.forEach(gif => {
            const img = document.createElement('img');
            img.src = gif.images.fixed_height.url;
            img.alt = gif.title;
            img.style.cssText = 'width: 200px; height: 200px; object-fit: cover; margin: 5px;';
            container.appendChild(img);
        });
    }
}

// Usage
const loader = new GIPHYLoader();
loader.loadTrending(12).then(gifs => {
    console.log('Loaded trending GIFs:', gifs);
});</code></pre>
                    </div>
                    
                    <button class="run-btn" onclick="runTrendingDemo()">
                        <i class="fas fa-play"></i> Load Trending GIFs
                    </button>
                    
                    <div class="example-output" id="trending-output">
                        <div class="demo-grid">
                            <?php foreach ($trending_gifs as $gif): ?>
                                <div class="demo-gif">
                                    <img src="<?php echo $gif['images']['fixed_height']['url']; ?>" 
                                         alt="<?php echo htmlspecialchars($gif['title']); ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </section>

            <!-- PHP Examples -->
            <section id="php" class="docs-section">
                <h2 class="section-title">PHP Examples</h2>
                
                <div class="example-live">
                    <h3>PHP Wrapper Class</h3>
                    <p>Complete PHP class for GIPHY API integration</p>
                    
                    <div class="code-block">
                        <div class="code-header">
                            <span class="code-language">PHP</span>
                            <button class="copy-btn">Copy</button>
                        </div>
                        <pre><code>&lt;?php
class GIPHYClient {
    private $apiKey = '<?php echo GIPHY_API_KEY; ?>';
    private $baseUrl = 'https://api.giphy.com/v1/gifs';
    
    public function search($query, $limit = 25, $offset = 0) {
        $url = $this->baseUrl . "/search";
        $params = [
            'api_key' => $this->apiKey,
            'q' => urlencode($query),
            'limit' => $limit,
            'offset' => $offset
        ];
        
        $response = $this->makeRequest($url, $params);
        return json_decode($response, true);
    }
    
    public function getTrending($limit = 25, $offset = 0) {
        $url = $this->baseUrl . "/trending";
        $params = [
            'api_key' => $this->apiKey,
            'limit' => $limit,
            'offset' => $offset
        ];
        
        $response = $this->makeRequest($url, $params);
        return json_decode($response, true);
    }
    
    public function getByID($gifId) {
        $url = $this->baseUrl . "/" . $gifId;
        $params = ['api_key' => $this->apiKey];
        
        $response = $this->makeRequest($url, $params);
        return json_decode($response, true);
    }
    
    public function getRandom() {
        $url = $this->baseUrl . "/random";
        $params = ['api_key' => $this->apiKey];
        
        $response = $this->makeRequest($url, $params);
        return json_decode($response, true);
    }
    
    private function makeRequest($url, $params) {
        $fullUrl = $url . '?' . http_build_query($params);
        return file_get_contents($fullUrl);
    }
}

// Usage example
$giphy = new GIPHYClient();

// Search for GIFs
$results = $giphy->search('funny cats', 5);
foreach ($results['data'] as $gif) {
    echo "&lt;img src='{$gif['images']['fixed_height']['url']}' alt='{$gif['title']}'&gt;";
}

// Get trending GIFs
$trending = $giphy->getTrending(10);
?&gt;</code></pre>
                    </div>
                    
                    <button class="run-btn" onclick="runPHPDemo()">
                        <i class="fas fa-play"></i> Run PHP Demo
                    </button>
                    
                    <div class="example-output" id="php-demo-output">
                        <h4>Live PHP Results (Search for "hello"):</h4>
                        <div class="demo-grid">
                            <?php foreach ($search_gifs as $gif): ?>
                                <div class="demo-gif">
                                    <img src="<?php echo $gif['images']['fixed_height']['url']; ?>" 
                                         alt="<?php echo htmlspecialchars($gif['title']); ?>">
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <div class="example-live">
                    <h3>Simple Search Function</h3>
                    <p>Quick one-function implementation</p>
                    
                    <div class="code-block">
                        <div class="code-header">
                            <span class="code-language">PHP</span>
                            <button class="copy-btn">Copy</button>
                        </div>
                        <pre><code>&lt;?php
function getGiphyGIFs($searchTerm, $limit = 10) {
    $apiKey = '<?php echo GIPHY_API_KEY; ?>';
    $url = "https://api.giphy.com/v1/gifs/search?api_key=$apiKey&q=" . 
           urlencode($searchTerm) . "&limit=$limit";
    
    $response = file_get_contents($url);
    $data = json_decode($response, true);
    
    if (isset($data['data'])) {
        return $data['data'];
    }
    
    return [];
}

// Usage
$gifs = getGiphyGIFs('congratulations', 6);
foreach ($gifs as $gif) {
    echo "&lt;div class='gif-item'&gt;";
    echo "&lt;img src='{$gif['images']['fixed_height']['url']}'&gt;";
    echo "&lt;p&gt;{$gif['title']}&lt;/p&gt;";
    echo "&lt;/div&gt;";
}
?&gt;</code></pre>
                    </div>
                </div>
            </section>

            <!-- Live API Demos -->
            <section id="search-demo" class="docs-section">
                <h2 class="section-title">Live API Demos</h2>
                
                <div class="example-live">
                    <h3>Interactive Search Demo</h3>
                    <p>Try the search API with your own terms</p>
                    
                    <div class="try-it-section">
                        <form class="try-it-form" id="liveSearchForm">
                            <div class="form-group">
                                <label class="form-label">Search Term</label>
                                <input type="text" class="form-input" id="liveSearchInput" 
                                       placeholder="Enter search term..." value="dogs" required>
                            </div>
                            <div class="form-group">
                                <label class="form-label">Number of Results</label>
                                <input type="number" class="form-input" id="liveSearchLimit" 
                                       value="6" min="1" max="25">
                            </div>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i> Search GIFs
                            </button>
                        </form>
                        
                        <div class="response-section">
                            <div class="response-header">
                                <i class="fas fa-image"></i>
                                <h4>Live Results</h4>
                            </div>
                            <div class="demo-grid" id="liveSearchResults">
                                <!-- Results will appear here -->
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            <section id="random-demo" class="docs-section">
                <h2 class="section-title">Random GIF Demo</h2>
                
                <div class="example-live">
                    <h3>Get Random GIF</h3>
                    <p>Fetch a completely random GIF from GIPHY</p>
                    
                    <div class="code-block">
                        <div class="code-header">
                            <span class="code-language">JavaScript</span>
                            <button class="copy-btn">Copy</button>
                        </div>
                        <pre><code>async function getRandomGIF() {
    const apiKey = '<?php echo GIPHY_API_KEY; ?>';
    const response = await fetch(`https://api.giphy.com/v1/gifs/random?api_key=${apiKey}`);
    const data = await response.json();
    return data.data;
}

// Usage
getRandomGIF().then(gif => {
    console.log('Random GIF:', gif);
    document.getElementById('random-gif').innerHTML = `
        &lt;img src="${gif.images.original.url}" alt="${gif.title}"&gt;
    `;
});</code></pre>
                    </div>
                    
                    <button class="run-btn" onclick="getRandomGIF()">
                        <i class="fas fa-random"></i> Get Random GIF
                    </button>
                    
                    <div class="example-output" id="random-gif-output">
                        <?php if (!empty($random_gif)): ?>
                            <div style="text-align: center;">
                                <h4>Your Random GIF:</h4>
                                <img src="<?php echo $random_gif['images']['fixed_height']['url']; ?>" 
                                     alt="<?php echo htmlspecialchars($random_gif['title']); ?>"
                                     style="max-width: 300px; border-radius: 8px;">
                                <p><em><?php echo htmlspecialchars($random_gif['title']); ?></em></p>
                            </div>
                        <?php else: ?>
                            <p>Click the button to load a random GIF!</p>
                        <?php endif; ?>
                    </div>
                </div>
            </section>

            <!-- Use Cases -->
            <section id="chat-app" class="docs-section">
                <h2 class="section-title">Use Case: Chat Application</h2>
                
                <div class="example-live">
                    <h3>GIF Picker for Chat</h3>
                    <p>Implement a GIF search feature in your chat application</p>
                    
                    <div class="code-block">
                        <div class="code-header">
                            <span class="code-language">JavaScript</span>
                            <button class="copy-btn">Copy</button>
                        </div>
                        <pre><code>class ChatGIFPicker {
    constructor(apiKey) {
        this.apiKey = apiKey;
        this.container = null;
    }

    init(containerId) {
        this.container = document.getElementById(containerId);
        this.renderPicker();
    }

    renderPicker() {
        this.container.innerHTML = `
            &lt;div class="gif-picker"&gt;
                &lt;input type="text" id="gif-search" placeholder="Search GIFs..."&gt;
                &lt;button onclick="this.searchGIFs()"&gt;Search&lt;/button&gt;
                &lt;div id="gif-results"&gt;&lt;/div&gt;
            &lt;/div&gt;
        `;
    }

    async searchGIFs() {
        const query = document.getElementById('gif-search').value;
        const url = `https://api.giphy.com/v1/gifs/search?api_key=${this.apiKey}&q=${query}&limit=12`;
        
        const response = await fetch(url);
        const data = await response.json();
        
        this.displayResults(data.data);
    }

    displayResults(gifs) {
        const container = document.getElementById('gif-results');
        container.innerHTML = gifs.map(gif => `
            &lt;img src="${gif.images.fixed_height.url}" 
                 alt="${gif.title}"
                 onclick="this.selectGIF('${gif.id}')"
                 style="cursor: pointer;"&gt;
        `).join('');
    }

    selectGIF(gifId) {
        // Emit event or call callback when GIF is selected
        const event = new CustomEvent('gifSelected', {
            detail: { gifId: gifId }
        });
        document.dispatchEvent(event);
    }
}

// Usage in chat app
const gifPicker = new ChatGIFPicker('<?php echo GIPHY_API_KEY; ?>');
gifPicker.init('gif-picker-container');

// Listen for GIF selection
document.addEventListener('gifSelected', (event) => {
    const gifId = event.detail.gifId;
    // Add GIF to chat message
    addGIFToChat(gifId);
});</code></pre>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script>
        // Code tab functionality
        function showCode(tabId) {
            // Hide all code contents
            document.querySelectorAll('.code-content').forEach(content => {
                content.classList.remove('active');
            });
            
            // Remove active from all tabs
            document.querySelectorAll('.code-tab').forEach(tab => {
                tab.classList.remove('active');
            });
            
            // Show selected content and activate tab
            document.getElementById(tabId).classList.add('active');
            event.target.classList.add('active');
        }

        // JavaScript Search Demo
        async function runJSSearch() {
            const output = document.getElementById('js-search-output');
            output.innerHTML = '<div class="loading"><div class="spinner"></div><p>Searching for "cats"...</p></div>';
            
            try {
                const apiKey = '<?php echo GIPHY_API_KEY; ?>';
                const response = await fetch(`https://api.giphy.com/v1/gifs/search?api_key=${apiKey}&q=cats&limit=4`);
                const data = await response.json();
                
                if (data.data && data.data.length > 0) {
                    output.innerHTML = `
                        <h4>Search Results for "cats":</h4>
                        <div class="demo-grid">
                            ${data.data.map(gif => `
                                <div class="demo-gif">
                                    <img src="${gif.images.fixed_height.url}" alt="${gif.title}">
                                </div>
                            `).join('')}
                        </div>
                    `;
                } else {
                    output.innerHTML = '<p>No results found for "cats"</p>';
                }
            } catch (error) {
                output.innerHTML = '<p style="color: var(--giphy-pink);">Search failed: ' + error + '</p>';
            }
        }

        // Trending Demo
        async function runTrendingDemo() {
            const output = document.getElementById('trending-output');
            const originalContent = output.innerHTML;
            
            output.innerHTML = '<div class="loading"><div class="spinner"></div><p>Loading trending GIFs...</p></div>';
            
            try {
                const apiKey = '<?php echo GIPHY_API_KEY; ?>';
                const response = await fetch(`../api/trending.php?limit=8`);
                const data = await response.json();
                
                if (data.data && data.data.length > 0) {
                    output.innerHTML = `
                        <h4>Currently Trending:</h4>
                        <div class="demo-grid">
                            ${data.data.map(gif => `
                                <div class="demo-gif">
                                    <img src="${gif.images.fixed_height.url}" alt="${gif.title}">
                                </div>
                            `).join('')}
                        </div>
                    `;
                } else {
                    output.innerHTML = '<p>Failed to load trending GIFs</p>';
                }
            } catch (error) {
                output.innerHTML = '<p style="color: var(--giphy-pink);">Failed to load trending: ' + error + '</p>';
            }
        }

        // PHP Demo
        function runPHPDemo() {
            const output = document.getElementById('php-demo-output');
            output.innerHTML = '<div class="loading"><div class="spinner"></div><p>Running PHP demo...</p></div>';
            
            // Simulate PHP execution by fetching new search results
            setTimeout(() => {
                output.innerHTML = `
                    <h4>Live PHP Results (New Search):</h4>
                    <p>Simulating PHP execution with fresh data...</p>
                    <div class="demo-grid" id="fresh-results">
                        <!-- New results will load here -->
                    </div>
                `;
                
                // Load fresh data
                fetch(`../api/search.php?q=php+demo&limit=6`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.data && data.data.length > 0) {
                            document.getElementById('fresh-results').innerHTML = data.data.map(gif => `
                                <div class="demo-gif">
                                    <img src="${gif.images.fixed_height.url}" alt="${gif.title}">
                                </div>
                            `).join('');
                        }
                    });
            }, 1000);
        }

        // Live Search Form
        document.getElementById('liveSearchForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            const query = document.getElementById('liveSearchInput').value;
            const limit = document.getElementById('liveSearchLimit').value;
            const resultsContainer = document.getElementById('liveSearchResults');
            
            resultsContainer.innerHTML = '<div class="loading"><div class="spinner"></div><p>Searching...</p></div>';
            
            try {
                const response = await fetch(`../api/search.php?q=${encodeURIComponent(query)}&limit=${limit}`);
                const data = await response.json();
                
                if (data.data && data.data.length > 0) {
                    resultsContainer.innerHTML = data.data.map(gif => `
                        <div class="demo-gif">
                            <img src="${gif.images.fixed_height.url}" alt="${gif.title}">
                            <div class="gif-overlay">
                                <button class="action-btn" onclick="window.open('${gif.url}', '_blank')">
                                    <i class="fas fa-external-link-alt"></i>
                                </button>
                            </div>
                        </div>
                    `).join('');
                } else {
                    resultsContainer.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; color: var(--giphy-text-secondary);">No results found for "' + query + '"</p>';
                }
            } catch (error) {
                resultsContainer.innerHTML = '<p style="grid-column: 1 / -1; text-align: center; color: var(--giphy-pink);">Search failed</p>';
            }
        });

        // Random GIF Function
        async function getRandomGIF() {
            const output = document.getElementById('random-gif-output');
            output.innerHTML = '<div class="loading"><div class="spinner"></div><p>Getting random GIF...</p></div>';
            
            try {
                const apiKey = '<?php echo GIPHY_API_KEY; ?>';
                const response = await fetch(`https://api.giphy.com/v1/gifs/random?api_key=${apiKey}`);
                const data = await response.json();
                
                if (data.data) {
                    output.innerHTML = `
                        <div style="text-align: center;">
                            <h4>Your Random GIF:</h4>
                            <img src="${data.data.images.fixed_height.url}" 
                                 alt="${data.data.title}"
                                 style="max-width: 300px; border-radius: 8px;">
                            <p><em>${data.data.title}</em></p>
                            <button class="run-btn" onclick="getRandomGIF()">
                                <i class="fas fa-sync-alt"></i> Get Another Random GIF
                            </button>
                        </div>
                    `;
                } else {
                    output.innerHTML = '<p>Failed to get random GIF</p>';
                }
            } catch (error) {
                output.innerHTML = '<p style="color: var(--giphy-pink);">Failed to get random GIF: ' + error + '</p>';
            }
        }

        // Copy button functionality
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.copy-btn').forEach(button => {
                button.addEventListener('click', function() {
                    const codeBlock = this.closest('.code-block').querySelector('code');
                    const text = codeBlock.textContent;
                    
                    navigator.clipboard.writeText(text).then(() => {
                        const originalText = this.textContent;
                        this.textContent = 'Copied!';
                        this.style.background = 'var(--giphy-green)';
                        
                        setTimeout(() => {
                            this.textContent = originalText;
                            this.style.background = '';
                        }, 2000);
                    });
                });
            });
        });
    </script>
</body>
</html>