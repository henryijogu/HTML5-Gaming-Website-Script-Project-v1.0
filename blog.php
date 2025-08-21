<?php
session_start();
include 'administrator/config.php';

try {
    // Check if a permalink is provided for single post view
    $permalink = trim($_GET['permalink'] ?? '');
    if (!empty($permalink)) {
        // Single post view
        $stmt = $pdo->prepare("SELECT * FROM blog WHERE permalink = :permalink AND published = 1");
        $stmt->execute(['permalink' => $permalink]);
        $post = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$post) {
            // Fallback to list view if no post found
            $permalink = '';
            error_log("No post found for permalink: $permalink");
        }
    }

    // List view: Fetch up to 5 published posts
    if (empty($permalink)) {
        $stmt = $pdo->prepare("SELECT * FROM blog WHERE published = 1 ORDER BY created_at DESC LIMIT 5");
        $stmt->execute();
        $blog_posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    error_log("Database error in blog.php: " . $e->getMessage());
    $blog_posts = [];
    $post = null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $post ? htmlspecialchars($post['title']) . ' - GameWorld' : 'GameWorld Blog'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <div class="container">
        <!-- MAIN CONTENT -->
        <div class="content">
            <?php if ($post): ?>
                <!-- Single Post View -->
                <h2 class="text-2xl font-press-start text-cyan-400 mb-6"><?php echo htmlspecialchars($post['title']); ?></h2>
                <div class="blog-post">
                    <?php if ($post['featured_image']): ?>
                        <img src="<?php echo htmlspecialchars($post['featured_image']); ?>" alt="<?php echo htmlspecialchars($post['title']); ?>" class="featured-image">
                    <?php endif; ?>
                    <div class="blog-content">
                        <?php echo $post['body']; ?>
                    </div>
                    <div class="blog-meta">
                        <span>Category: <?php echo htmlspecialchars($post['category'] ?? 'N/A'); ?></span>
                        <span>Posted on: <?php echo htmlspecialchars($post['created_at']); ?></span>
                    </div>
                    <a href="/blog.php" class="back-link">Back to Blog</a>
                </div>
            <?php else: ?>
                <!-- List View -->
                <h2 class="text-2xl font-press-start text-cyan-400 mb-6">Featured Blog Posts</h2>
                <div class="blog-grid">
                    <?php if (empty($blog_posts)): ?>
                        <p class="text-white">No blog posts available.</p>
                    <?php else: ?>
                        <?php foreach ($blog_posts as $blog_post): ?>
                            <a href="/blog.php?permalink=<?php echo htmlspecialchars($blog_post['permalink']); ?>" class="blog-card">
                                <?php if ($blog_post['featured_image']): ?>
                                    <img src="<?php echo htmlspecialchars($blog_post['featured_image']); ?>" alt="<?php echo htmlspecialchars($blog_post['title']); ?>">
                                <?php endif; ?>
                                <div class="blog-info">
                                    <h3><?php echo htmlspecialchars($blog_post['title']); ?></h3>
                                </div>
                            </a>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
        <!-- SIDEBAR -->
        <aside class="sidebar">
            <!-- Existing sidebar content -->
        </aside>
    </div>
    <?php include 'footer.php'; ?>
</body>
</html>
<style>
    .blog-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
        gap: 1.5rem;
    }
    .blog-card {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        text-align: center;
        transition: transform 0.3s ease;
        animation: fadeIn 1s ease-in-out;
        backdrop-filter: blur(5px);
        text-decoration: none;
        color: inherit;
    }
    .blog-card:hover {
        transform: translateY(-10px) scale(1.05);
    }
    .blog-card img {
        width: 100%;
        height: 180px;
        object-fit: cover;
        border-bottom: 2px solid #00ffcc;
    }
    .blog-info {
        padding: 1rem;
    }
    .blog-info h3 {
        margin: 0.5rem 0;
        font-family: 'Press Start 2P', cursive;
        color: #ffd700;
        font-size: 1.2rem;
    }
    .blog-post {
        background: rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.3);
        animation: fadeIn 1s ease-in-out;
        backdrop-filter: blur(5px);
    }
    .blog-post .featured-image {
        width: 100%;
        max-height: 400px;
        object-fit: cover;
        border-radius: 8px;
        margin-bottom: 1rem;
    }
    .blog-content {
        color: #fff;
        font-family: 'Roboto', sans-serif;
        line-height: 1.6;
        margin-bottom: 1rem;
    }
    .blog-content p, .blog-content h1, .blog-content h2, .blog-content h3, .blog-content ul, .blog-content ol, .blog-content a {
        margin: 0.5rem 0;
    }
    .blog-content a {
        color: #00ffcc;
        text-decoration: underline;
    }
    .blog-content img {
        max-width: 100%;
        height: auto;
        border-radius: 8px;
    }
    .blog-meta {
        color: #f4c150;
        font-size: 0.9rem;
        margin-top: 1rem;
    }
    .back-link {
        display: inline-block;
        margin-top: 1rem;
        color: #00ffcc;
        font-family: 'Press Start 2P', cursive;
        text-decoration: none;
        padding: 0.5rem 1rem;
        background: linear-gradient(45deg, #00ffcc, #00bfff);
        border-radius: 4px;
        transition: transform 0.3s ease;
    }
    .back-link:hover {
        transform: scale(1.05);
        text-decoration: none;
    }
    @keyframes fadeIn {
        0% { opacity: 0; transform: translateY(20px); }
        100% { opacity: 1; transform: translateY(0); }
    }
    @media (max-width: 768px) {
        .blog-grid {
            grid-template-columns: 1fr;
        }
        .blog-card img {
            height: 150px;
        }
        .blog-info h3 {
            font-size: 1rem;
        }
        .blog-post .featured-image {
            max-height: 300px;
        }
    }
</style>