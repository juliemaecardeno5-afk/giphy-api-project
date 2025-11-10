<?php
// Simple version that definitely works
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GIPHY API Documentation</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            background: #0f0f23; 
            color: white; 
            line-height: 1.6;
        }
        .header { 
            background: #1a1a2e; 
            padding: 1rem 2rem; 
            border-bottom: 1px solid #3d3d5c;
        }
        .logo { 
            font-size: 1.5rem; 
            font-weight: bold; 
            color: #00ccff;
        }
        .hero { 
            text-align: center; 
            padding: 4rem 2rem; 
            background: linear-gradient(135deg, #1a1a2e, #0f0f23);
        }
        .hero h1 { 
            font-size: 3rem; 
            margin-bottom: 1rem;
            background: linear-gradient(45deg, #00ccff, #ff66cc);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .api-key { 
            background: #2d2d44; 
            padding: 1rem; 
            border-radius: 8px; 
            margin: 2rem auto;
            max-width: 600px;
            font-family: monospace;
            border: 1px solid #3d3d5c;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            background: #663399;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin: 0.5rem;
            transition: background 0.3s;
        }
        .btn:hover {
            background: #00ccff;
        }
        .content {
            padding: 2rem;
            max-width: 1000px;
            margin: 0 auto;
        }
        .endpoint {
            background: #2d2d44;
            padding: 1.5rem;
            border-radius: 8px;
            margin: 1rem 0;
            border: 1px solid #3d3d5c;
        }
        .method {
            background: #00ff99;
            color: #0f0f23;
            padding: 0.25rem 0.75rem;
            border-radius: 4px;
            font-weight: bold;
            display: inline-block;
        }
        code {
            background: #1a1a2e;
            padding: 0.5rem;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            color: #00ff99;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="logo">GIPHY API Documentation</div>
    </header>

    <section class="hero">
        <h1>GIPHY API Documentation</h1>
        <p>Integrate millions of GIFs into your applications</p>
        
        <div class="api-key">
            <strong>API Key:</strong> pEkn32ihtGDydldRQHXS1XCouWrrNnwQ
        </div>

        <div>
            <a href="../" class="btn">← Back to Home</a>
            <a href="examples.php" class="btn">View Examples</a>
            <a href="../?dashboard" class="btn">Your Dashboard</a>
        </div>
    </section>

    <section class="content">
        <h2>Getting Started</h2>
        
        <div class="endpoint">
            <div style="margin-bottom: 1rem;">
                <span class="method">GET</span>
                <code style="margin-left: 1rem;">/v1/gifs/search</code>
            </div>
            <p>Search for GIFs by keyword</p>
            <code style="display: block; margin-top: 1rem;">
                https://api.giphy.com/v1/gifs/search?api_key=pEkn32ihtGDydldRQHXS1XCouWrrNnwQ&q=cats&limit=10
            </code>
        </div>

        <div class="endpoint">
            <div style="margin-bottom: 1rem;">
                <span class="method">GET</span>
                <code style="margin-left: 1rem;">/v1/gifs/trending</code>
            </div>
            <p>Get trending GIFs</p>
            <code style="display: block; margin-top: 1rem;">
                https://api.giphy.com/v1/gifs/trending?api_key=pEkn32ihtGDydldRQHXS1XCouWrrNnwQ&limit=10
            </code>
        </div>

        <h2 style="margin-top: 3rem;">Features</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1rem; margin-top: 1rem;">
            <div style="background: #2d2d44; padding: 1.5rem; border-radius: 8px;">
                <h3 style="color: #00ccff;">🔍 Search</h3>
                <p>Search millions of GIFs by keyword</p>
            </div>
            <div style="background: #2d2d44; padding: 1.5rem; border-radius: 8px;">
                <h3 style="color: #00ccff;">📈 Trending</h3>
                <p>Get currently popular GIFs</p>
            </div>
            <div style="background: #2d2d44; padding: 1.5rem; border-radius: 8px;">
                <h3 style="color: #00ccff;">🚀 Fast</h3>
                <p>Lightning fast API responses</p>
            </div>
        </div>
    </section>

    <footer style="text-align: center; padding: 2rem; margin-top: 3rem; border-top: 1px solid #3d3d5c;">
        <p>GIPHY API Documentation - Your Key: pEkn32ihtGDydldRQHXS1XCouWrrNnwQ</p>
    </footer>
</body>
</html>