<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'administrator/config.php';

// Fetch site settings
try {
    $stmt = $pdo->prepare("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('site_title', 'seo_title', 'seo_meta_description', 'seo_title' 'livechat_code')");
    $stmt->execute();
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $site_title = $settings['site_title'] ?? 'GameWorld';
    $seo_title = !empty($settings['seo_title']) ? $settings['seo_title'] : $site_title;
    $seo_meta_description = $settings['seo_meta_description'] ?? '';
    $livechat_code = $settings['livechat_code'] ?? '';
    error_log("Site title: $site_title, SEO title: $seo_title, SEO meta description: $seo_meta_description");
} catch (PDOException $e) {
    error_log("Site settings query error: " . $e->getMessage());
    $site_title = 'GameWorld';
    $seo_title = 'GameWorld';
    $seo_meta_description = '';
    $livechat_code = '';
}

// Fetch header code
try {
    $stmt = $pdo->prepare("SELECT setting_value FROM site_settings WHERE setting_key = 'header_code'");
    $stmt->execute();
    $header_code = $stmt->fetchColumn() ?: '';
    error_log("Header code fetched: " . ($header_code ? substr($header_code, 0, 50) . '...' : 'empty'));
} catch (PDOException $e) {
    error_log("Header code query error: " . $e->getMessage());
    $header_code = '';
}

// Log visit for today
try {
    $today = date('Y-m-d');
    $stmt = $pdo->prepare("INSERT INTO user_visits (visit_date, visit_count) 
                           VALUES (:visit_date, 1) 
                           ON DUPLICATE KEY UPDATE visit_count = visit_count + 1");
    $stmt->execute(['visit_date' => $today]);
} catch (PDOException $e) {
    error_log("Visit logging error: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="description" content="Play free online HTML5 games instantly. Fun, fast, and mobile-friendly browser games for everyone.">
  
  <?php if (!empty($header_code)): ?>
        <?php echo $header_code; ?>
    <?php endif; ?><?php if (!empty($header_code)): ?>
        <?php echo $header_code; ?>
    <?php endif; ?>
  
  <link href="https://fonts.googleapis.com/css2?family=Press+Start+2P&family=Roboto:wght@400;700&display=swap" rel="stylesheet">
  <link rel="apple-touch-icon" sizes="180x180" href="/img/apple-touch-icon.png">
<link rel="icon" type="image/png" sizes="32x32" href="/img/favicon-32x32.png">
<link rel="icon" type="image/png" sizes="16x16" href="/img/favicon-16x16.png">
<link rel="manifest" href="img/site.webmanifest">
  <style>
    body {
      font-family: 'Roboto', sans-serif;
      margin: 0;
      padding: 0;
      background: url('https://images.unsplash.com/photo-1511512578047-dfb367046420?q=80&w=871&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center fixed;
      background-size: cover;
      color: #fff;
      text-shadow: 1px 1px 2px rgba(0,0,0,0.7);
    }
    header {
      background: rgba(34, 34, 34, 0.8);
      color: #fff;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
      box-shadow: 0 4px 8px rgba(0,0,0,0.3);
    }
    header h1 {
      margin: 0;
      font-size: 2rem;
      font-family: 'Press Start 2P', cursive;
      color: #00ffcc;
    }
    nav a {
      color: #fff;
      margin-left: 20px;
      text-decoration: none;
      font-weight: 700;
      transition: color 0.3s ease, transform 0.3s ease;
    }
    nav a:hover {
      color: #ffd700;
      transform: scale(1.1);
    }
    nav a:active {
      color: #ff4500;
      transform: scale(0.95);
    }
    @media (max-width: 768px) {
      header {
        flex-direction: column;
        text-align: center;
      }
      nav {
        margin-top: 1rem;
      }
      nav a {
        margin: 0 10px;
      }
    }
    @media (max-width: 480px) {
      header h1 {
        font-size: 1.5rem;
      }
    }
    
    }
  </style>
</head>
<body>
  <header>
    <h1><?php echo htmlspecialchars($site_title); ?></h1>
    <nav>
      <a href="index.php">Home</a>
      <a href="about">About</a>
      <a href="contact">Contact</a>
      <a href="privacy">Privacy Policy</a>
    </nav>
  </header>