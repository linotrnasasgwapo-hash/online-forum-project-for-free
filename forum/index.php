<?php require_once __DIR__ . '/includes/functions.php'; ?>
<?php
$categories = getAllCategories();
$trendingThreads = getThreadsWithAuthor('', [], 't.votes DESC', 6);
$stats = getForumStats();
$user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, viewport-fit=cover">
<title>NexTalk — Student Forum</title>
<meta name="description" content="NexTalk is a student-built forum platform for academic communities. Connect, discuss, and grow together."/>
<link rel="stylesheet" href="assets/css/style.css"/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>
<!-- NAV -->
<nav class="navbar" id="navbar">
  <div class="nav-inner">
    <a href="index.php" class="logo"><span class="logo-icon">⬡</span> NexTalk</a>
    <div class="nav-links" id="navLinks">
      <a href="index.php" class="active"><i class="fa fa-home"></i> Home</a>
      <a href="pages/create-post.php"><i class="fa fa-plus-circle"></i> New Thread</a>
      <a href="pages/about.php"><i class="fa fa-info-circle"></i> About</a>
      <a href="pages/contact.php"><i class="fa fa-envelope"></i> Contact</a>
      <div class="nav-auth" id="navAuth"></div>
    </div>
    <button class="hamburger" id="hamburger"><i class="fa fa-bars"></i></button>
  </div>
</nav>

<!-- HERO -->
<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-content">
    <div class="hero-badge">🎓 Built by Students, For Students</div>
    <h1>Connect. Discuss.<br/><span class="hero-accent">Grow Together.</span></h1>
    <p>NexTalk is your campus digital hub — ask questions, share ideas, and join conversations that matter.</p>
    <div class="hero-actions">
      <a href="pages/create-post.php" class="btn btn-primary"><i class="fa fa-plus"></i> Start a Thread</a>
      <a href="#categories" class="btn btn-outline">Browse Categories</a>
    </div>
    <div class="hero-stats">
      <div class="stat"><span id="totalThreads"><?= $stats['threads'] ?></span><label>Threads</label></div>
      <div class="stat"><span id="totalReplies"><?= $stats['replies'] ?></span><label>Replies</label></div>
      <div class="stat"><span id="totalUsers"><?= $stats['users'] ?></span><label>Members</label></div>
    </div>
  </div>
  <div class="hero-visual">
    <div class="bubble b1">💬</div>
    <div class="bubble b2">🔥</div>
    <div class="bubble b3">📚</div>
    <div class="bubble b4">⭐</div>
  </div>
</section>

<!-- SEARCH -->
<section class="search-section">
  <div class="container">
    <div class="search-box">
      <i class="fa fa-search"></i>
      <input type="text" id="searchInput" placeholder="Search threads, topics, categories…"/>
      <button onclick="doSearch()" class="btn btn-primary">Search</button>
    </div>
    <div id="searchResults" class="search-results hidden"></div>
  </div>
</section>

<!-- CATEGORIES -->
<section class="section" id="categories">
  <div class="container">
    <div class="section-header">
      <h2>Forum Categories</h2>
      <p>Choose a topic that interests you and dive in.</p>
    </div>
    <div class="categories-grid" id="categoriesGrid">
      <?php foreach ($categories as $cat): ?>
      <div class="category-card" style="--cat-color:<?= $cat['color'] ?>" onclick="window.location='pages/category.php?id=<?= $cat['id'] ?>'">
        <div class="cat-icon"><?= $cat['icon'] ?></div>
        <h3><?= sanitize($cat['name']) ?></h3>
        <p><?= sanitize($cat['description']) ?></p>
        <div class="cat-stats">
          <div class="cat-stat"><i class="fa fa-list"></i> <span><?= getCategoryThreadCount($cat['id']) ?></span> threads</div>
          <div class="cat-stat"><i class="fa fa-comment"></i> <span><?= getCategoryReplyCount($cat['id']) ?></span> replies</div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- TRENDING THREADS -->
<section class="section alt-section">
  <div class="container">
    <div class="section-header">
      <h2>🔥 Trending Threads</h2>
      <p>The most active discussions right now.</p>
    </div>
    <div id="recentThreads" class="threads-list">
      <?php if (empty($trendingThreads)): ?>
        <div class="empty-state"><div class="icon">💬</div><h3>No threads yet</h3><p>Be the first to start a discussion!</p></div>
      <?php else: ?>
        <?php foreach ($trendingThreads as $t): ?>
        <div class="thread-item" onclick="window.location='pages/thread.php?id=<?= $t['id'] ?>'">
          <div class="thread-vote">
            <button class="vote-btn<?= (!empty($t['user_voted']) ? ' active' : '') ?>" onclick="event.stopPropagation();handleVote('thread',<?= $t['id'] ?>,1,this)" title="Upvote"><i class="fa fa-chevron-up"></i></button>
            <span class="vote-count"><?= $t['votes'] ?></span>
            <button class="vote-btn" onclick="event.stopPropagation();handleVote('thread',<?= $t['id'] ?>,-1,this)" title="Downvote"><i class="fa fa-chevron-down"></i></button>
          </div>
          <div class="thread-body">
            <div class="thread-tags">
              <?php $cat = getCategoryById($t['category_id']); if ($cat): ?>
              <span class="tag" style="color:<?= $cat['color'] ?>;border-color:<?= $cat['color'] ?>22;background:<?= $cat['color'] ?>18;"><?= $cat['icon'] ?> <?= $cat['name'] ?></span>
              <?php endif; ?>
            </div>
            <div class="thread-title"><?= sanitize($t['title']) ?></div>
            <div class="thread-excerpt"><?= sanitize(substr($t['body'], 0, 120)) ?></div>
            <div class="thread-meta">
              <div class="author-avatar" style="width:22px;height:22px;font-size:0.55rem;background:linear-gradient(135deg,<?= $t['avatar_color'] ?>)"><?= getInitials($t['author_name']) ?></div>
              <span class="thread-meta-item" style="margin-left:0.2rem;"><?= sanitize($t['author_name']) ?></span>
              <span class="thread-meta-item"><i class="fa fa-clock"></i> <?= timeAgo($t['created_at']) ?></span>
              <span class="thread-meta-item"><i class="fa fa-comment"></i> <?= $t['reply_count'] ?> replies</span>
              <span class="thread-meta-item"><i class="fa fa-eye"></i> <?= $t['views'] ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- FOOTER -->
<footer class="footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand">
        <span class="logo-icon">⬡</span>
        <span class="footer-name">NexTalk</span>
        <p>A student-built forum platform for academic communities.</p>
      </div>
      <div class="footer-links">
        <h4>Navigation</h4>
        <a href="index.php">Home</a>
        <a href="pages/create-post.php">New Thread</a>
        <a href="pages/about.php">About</a>
        <a href="pages/contact.php">Contact</a>
      </div>
      <div class="footer-team">
        <h4>Our Team</h4>
        <p>Tajanlangit, Jojea Angela</p>
        <p>Tianga, Krish Irrele</p>
        <p>Matillano, Shana Joy</p>
        <p>Luna, Christian Mark</p>
        <p>Rubin, Keziah Nyxe</p>
      </div>
    </div>
    <div class="footer-bottom">
      <p>© 2025 NexTalk — Performance Task | All Rights Reserved</p>
    </div>
  </div>
</footer>

<div id="toast" class="toast hidden"></div>

<script>
  // Pass PHP session data to JS
  window.NX_USER = <?= json_encode($user) ?>;
  window.NX_BASE = '<?= BASE_URL ?>';
</script>
<script src="assets/js/auth.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
