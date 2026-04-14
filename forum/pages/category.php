<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php
$user = getCurrentUser();
$catId = $_GET['id'] ?? '';
$cat = $catId ? getCategoryById($catId) : null;
$threads = [];
if ($cat) {
    $threads = getThreadsWithAuthor('t.category_id = ?', [$catId], 't.created_at DESC');
    if ($user) {
        foreach ($threads as &$t) {
            $t['user_voted'] = hasVoted($user['id'], $t['id']);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, viewport-fit=cover">
<title><?= $cat ? sanitize($cat['name']) . ' — NexTalk' : 'Category — NexTalk' ?></title>
<link rel="stylesheet" href="../assets/css/style.css"/>
<link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@300;400;500;600;700&family=Syne:wght@700;800&display=swap" rel="stylesheet"/>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css"/>
</head>
<body>
<nav class="navbar">
  <div class="nav-inner">
    <a href="../index.php" class="logo"><span class="logo-icon">⬡</span> NexTalk</a>
    <div class="nav-links" id="navLinks">
      <a href="../index.php"><i class="fa fa-home"></i> Home</a>
      <a href="create-post.php"><i class="fa fa-plus-circle"></i> New Thread</a>
      <a href="about.php"><i class="fa fa-info-circle"></i> About</a>
      <a href="contact.php"><i class="fa fa-envelope"></i> Contact</a>
      <div class="nav-auth" id="navAuth"></div>
    </div>
    <button class="hamburger" id="hamburger"><i class="fa fa-bars"></i></button>
  </div>
</nav>

<?php if (!$cat): ?>
  <div class="container" style="padding:3rem 0;text-align:center;"><h2>Category not found.</h2><a href="../index.php" class="btn btn-outline mt-2">← Back Home</a></div>
<?php else: ?>
  <div style="background:var(--bg2);border-bottom:1px solid var(--border2);padding:2.5rem 0 1.5rem;">
    <div class="container">
      <div class="breadcrumb"><a href="../index.php">Home</a><span>/</span><span><?= sanitize($cat['name']) ?></span></div>
      <div class="category-banner">
        <div class="cat-icon-lg"><?= $cat['icon'] ?></div>
        <div>
          <h1 style="font-family:var(--font-display);font-size:1.8rem;font-weight:800;margin-bottom:0.3rem;"><?= sanitize($cat['name']) ?></h1>
          <p style="color:var(--text2);font-size:0.9rem;"><?= sanitize($cat['description']) ?></p>
          <div style="display:flex;gap:1.5rem;margin-top:0.75rem;">
            <span style="font-size:0.82rem;color:var(--text3);"><i class="fa fa-list"></i> <strong style="color:var(--text2);"><?= getCategoryThreadCount($catId) ?></strong> threads</span>
            <span style="font-size:0.82rem;color:var(--text3);"><i class="fa fa-comment"></i> <strong style="color:var(--text2);"><?= getCategoryReplyCount($catId) ?></strong> replies</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <section class="category-page">
    <div class="container">
      <div class="filter-bar">
        <button class="filter-btn active" onclick="sortThreads('all',this)">All</button>
        <button class="filter-btn" onclick="sortThreads('top',this)">🔥 Top Voted</button>
        <button class="filter-btn" onclick="sortThreads('newest',this)">🆕 Newest</button>
        <button class="filter-btn" onclick="sortThreads('active',this)">💬 Most Replies</button>
        <div class="spacer"></div>
        <a href="create-post.php?cat=<?= $catId ?>" class="btn btn-primary btn-sm"><i class="fa fa-plus"></i> New Thread</a>
      </div>
      <div id="threadsList" class="threads-list">
        <?php if (empty($threads)): ?>
          <div class="empty-state"><div class="icon">💬</div><h3>No threads yet in this category</h3><p><a href="create-post.php?cat=<?= $catId ?>" style="color:var(--primary-light)">Start the first thread!</a></p></div>
        <?php else: ?>
          <?php foreach ($threads as $t): ?>
          <div class="thread-item" onclick="window.location='thread.php?id=<?= $t['id'] ?>'">
            <div class="thread-vote">
              <button class="vote-btn<?= (!empty($t['user_voted']) ? ' active' : '') ?>" onclick="event.stopPropagation();handleVote('thread',<?= $t['id'] ?>,1,this)" title="Upvote"><i class="fa fa-chevron-up"></i></button>
              <span class="vote-count"><?= $t['votes'] ?></span>
              <button class="vote-btn" onclick="event.stopPropagation();handleVote('thread',<?= $t['id'] ?>,-1,this)" title="Downvote"><i class="fa fa-chevron-down"></i></button>
            </div>
            <div class="thread-body">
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
<?php endif; ?>

<footer class="footer">
  <div class="container">
    <div class="footer-bottom"><p>© 2025 NexTalk | Tajanlangit · Tianga · Matillano · Luna · Rubin</p></div>
  </div>
</footer>

<div id="toast" class="toast hidden"></div>
<script>
  window.NX_USER = <?= json_encode($user) ?>;
  window.NX_BASE = '<?= BASE_URL ?>';
  window.CAT_ID = '<?= $catId ?>';
</script>
<script src="../assets/js/auth.js"></script>
<script src="../assets/js/main.js"></script>
<script>
function sortThreads(sort, btn) {
  document.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
  btn.classList.add('active');

  const list = document.getElementById('threadsList');
  list.innerHTML = '<div class="loading-spinner"><div class="spinner"></div></div>';

  fetch(window.NX_BASE + '/api/threads.php?category=' + window.CAT_ID + '&sort=' + sort)
  .then(r => r.json())
  .then(data => {
    if (!data.threads.length) {
      list.innerHTML = '<div class="empty-state"><div class="icon">💬</div><h3>No threads yet</h3></div>';
      return;
    }
    list.innerHTML = data.threads.map(t => threadCardHTML(t, '')).join('');
  });
}
</script>
</body>
</html>
