<?php
// sidebar.php
?>
<aside class="sidebar">
  <h3>Search Games</h3>
  <div class="search-box">
    <input type="text" placeholder="Search games...">
  </div>

  <h3>Categories</h3>
  <ul class="category-list">
    <li><a href="#">Action</a></li>
    <li><a href="#">Puzzle</a></li>
    <li><a href="#">Adventure</a></li>
    <li><a href="#">Racing</a></li>
    <li><a href="#">Arcade</a></li>
  </ul>

  <h3>Popular Games</h3>
  <ul class="popular-list">
    <li><a href="#">Arcade Mania</a></li>
    <li><a href="#">Jungle Adventure</a></li>
    <li><a href="#">Strategy King</a></li>
  </ul>
</aside>
<style>
  .sidebar {
    flex: 1;
    min-width: 250px;
    background: rgba(255, 255, 255, 0.1);
    margin-left: 1rem;
    padding: 1rem;
    border-radius: 8px;
    box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    height: fit-content;
    backdrop-filter: blur(5px);
    position: sticky;
    top: 20px; /* Distance from the top of the viewport when sticky */
  }
  .sidebar h3 {
    margin-top: 0;
    border-bottom: 2px solid #00ffcc;
    padding-bottom: .5rem;
    font-family: 'Press Start 2P', cursive;
    color: #00ffcc;
  }
  .search-box input {
    width: 100%;
    padding: 8px;
    border: 1px solid #00ffcc;
    border-radius: 4px;
    margin-bottom: 1rem;
    background: rgba(255,255,255,0.2);
    color: #fff;
  }
  .category-list, .popular-list {
    list-style: none;
    padding: 0;
    margin: 0;
  }
  .category-list li, .popular-list li {
    margin: .5rem 0;
  }
  .category-list a, .popular-list a {
    text-decoration: none;
    color: #00ffcc;
    transition: color 0.3s ease, transform 0.3s ease;
  }
  .category-list a:hover, .popular-list a:hover {
    color: #ffd700;
    transform: translateX(5px);
  }
  .category-list a:active, .popular-list a:active {
    color: #ff4500;
    transform: translateX(0);
  }
  @media (max-width: 768px) {
    .sidebar {
      margin-left: 0;
      margin-top: 1rem;
      position: static; /* Disable sticky on smaller screens for better layout */
    }
  }
</style>