<?php if (!empty($livechat_code)): ?>
        <div class="livechat-widget">
            <?php echo $livechat_code; ?>
        </div>
    <?php endif; ?>

<?php
// footer.php
?>
  <footer>
    <p>&copy; 2025 GameWorld. All rights reserved.</p>
    <p>
      <a href="privacy">Privacy Policy</a> | 
      <a href="terms">Terms & Conditions</a> | 
      <a href="contact">Contact</a>
    </p>
  </footer>
  <style>
    footer {
      background: rgba(34, 34, 34, 0.8);
      color: #bbb;
      padding: 2rem 1rem;
      text-align: center;
      font-size: 0.9rem;
      margin-top: 2rem;
      box-shadow: 0 -4px 8px rgba(0,0,0,0.3);
    }
    footer a {
      color: #00ffcc;
      margin: 0 10px;
      text-decoration: none;
      transition: color 0.3s ease;
    }
    footer a:hover {
      color: #ffd700;
    }
    
    .livechat-widget {
        position: fixed;
        bottom: 20px;
        right: 20px;
        z-index: 1000;
    }
  </style>
</body>
</html>