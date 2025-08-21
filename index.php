<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include 'administrator/config.php';

// Fetch site settings
try {
    $stmt = $pdo->prepare("SELECT setting_key, setting_value FROM site_settings WHERE setting_key IN ('site_title', 'seo_title', 'seo_meta_description', 'livechat_code' ,'hero_text', 'sub_hero_text')");
    $stmt->execute();
    $settings = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    $site_title = $settings['site_title'] ?? 'GameWorld';
    $seo_title = !empty($settings['seo_title']) ? $settings['seo_title'] : $site_title;
    $seo_meta_description = $settings['seo_meta_description'] ?? '';
    $livechat_code = $settings['livechat_code'] ?? '';
    $hero_text = $settings['hero_text'] ?? 'Welcome to GameWorld!';
    $sub_hero_text = $settings['sub_hero_text'] ?? 'Your ultimate gaming destination awaits.';
    error_log("Site title: $site_title, SEO title: $seo_title, SEO meta description: $seo_meta_description, Hero text: $hero_text, Sub-hero text: $sub_hero_text");
} catch (PDOException $e) {
    error_log("Site settings query error: " . $e->getMessage());
    $site_title = 'GameWorld';
    $seo_title = 'GameWorld';
    $seo_meta_description = '';
    $livechat_code = '';
    $hero_text = 'Welcome to GameWorld!';
    $sub_hero_text = 'Your ultimate gaming destination awaits.';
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

<?php include 'header.php'; ?>
<title><?php echo htmlspecialchars($site_title); ?> - <?php echo htmlspecialchars($seo_title); ?></title>
<meta name="description" content="<?php echo htmlspecialchars($seo_title); ?>" />
<link rel="stylesheet" href="styles.css">
<div class="container">
  <!-- MAIN CONTENT -->
  <div class="content">
    <h2><?php echo htmlspecialchars($hero_text); ?></h2>
    <p><?php echo htmlspecialchars($sub_hero_text); ?></p>
    <div class="games-grid">
      <!-- Game 1 -->
      <div class="game-card">
        <img src="images/racing-madness.png" alt="Racing Game">
        <div class="game-info">
          <h3>Racing Madness</h3>
          <div class="stars">⭐⭐⭐⭐☆</div>
          <a href="#" class="play-btn">Play Now</a>
        </div>
      </div>
      <!-- Game 2 -->
      <div class="game-card">
        <img src="images/dino-sprint.png" alt="Dino Sprint">
        <div class="game-info">
          <h3>Dino Sprint</h3>
          <div class="stars">⭐⭐⭐⭐⭐</div>
          <a href="games/dino-sprint" class="play-btn">Play Now</a>
        </div>
      </div>
      <!-- Game 3 -->
      <div class="game-card">
        <img src="images/bounce-castle.png" alt="Adventure Game">
        <div class="game-info">
          <h3>Bounce Castle</h3>
          <div class="stars">⭐⭐⭐⭐⭐</div>
          <a href="games/bounce-castle" class="play-btn">Play Now</a>
        </div>
      </div>
      <!-- Game 4 -->
      <div class="game-card">
        <img src="images/racing-madness.png" alt="Strategy Game">
        <div class="game-info">
          <h3>Strategy King</h3>
          <div class="stars">⭐⭐⭐⭐☆</div>
          <a href="#" class="play-btn">Play Now</a>
        </div>
      </div>
      <!-- Game 5 -->
      <div class="game-card">
        <img src="images/racing-madness.png" alt="Arcade Game">
        <div class="game-info">
          <h3>Arcade Mania</h3>
          <div class="stars">⭐⭐⭐⭐⭐</div>
          <a href="#" class="play-btn">Play Now</a>
        </div>
      </div>
      <!-- Game 6 -->
      <div class="game-card">
        <img src="images/racing-madness.png" alt="Action Game">
        <div class="game-info">
          <h3>Action Hero</h3>
          <div class="stars">⭐⭐⭐⭐☆</div>
          <a href="#" class="play-btn">Play Now</a>
        </div>
      </div>
    </div>
  </div>
  <?php include 'sidebar.php'; ?>
</div>
<?php include 'footer.php'; ?>