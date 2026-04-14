<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php
$user = getCurrentUser();
$userThreads = [];
$userReplies = [];
$totalVotes = 0;

if ($user) {
    $userThreads = getThreadsWithAuthor('t.author_id = ?', [$user['id']], 't.created_at DESC');
    $db = getDB();
    $stmt = $db->prepare('SELECT COUNT(*) FROM replies WHERE author_id = ?');
    $stmt->execute([$user['id']]);
    $replyCount = (int) $stmt->fetchColumn();

    $stmt = $db->prepare('SELECT COALESCE(SUM(votes), 0) FROM threads WHERE author_id = ?');
    $stmt->execute([$user['id']]);
    $totalVotes = (int) $stmt->fetchColumn();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, viewport-fit=cover">
<title>Profile — NexTalk</title>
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

<section class="profile-page">
  <div class="container" style="max-width:860px;">
    <?php if (!$user): ?>
      <div style="text-align:center;padding:4rem 2rem;">
        <div style="font-size:3rem;margin-bottom:1rem;">👤</div>
        <h3 style="margin-bottom:0.5rem;">Not signed in</h3>
        <p style="color:var(--text2);margin-bottom:1.5rem;">Sign in to view your profile.</p>
        <button onclick="showAuthModal()" class="btn btn-primary">Sign In</button>
      </div>
    <?php else: ?>
      <div class="profile-card">
        <div class="profile-avatar" style="background:linear-gradient(135deg,<?= $user['avatar_color'] ?>)"><?= getInitials($user['name']) ?></div>
        <div class="profile-name"><?= sanitize($user['name']) ?></div>
        <div class="profile-badge">@<?= sanitize($user['username']) ?></div>
        <p style="color:var(--text2);font-size:0.9rem;margin-bottom:1.5rem;"><?= sanitize($user['bio'] ?: 'No bio yet.') ?></p>
        <div class="profile-stats">
          <div class="profile-stat"><strong><?= count($userThreads) ?></strong><span>Threads</span></div>
          <div class="profile-stat"><strong><?= $replyCount ?></strong><span>Replies</span></div>
          <div class="profile-stat"><strong><?= $totalVotes ?></strong><span>Upvotes</span></div>
        </div>
        <div style="margin-top:1.5rem;padding-top:1.25rem;border-top:1px solid var(--border2);">
          <p style="font-size:0.8rem;color:var(--text3);">Member since <?= date('F j, Y', strtotime($user['created_at'])) ?></p>
        </div>
        <div style="margin-top:1rem;">
          <button onclick="doLogout()" class="btn btn-outline btn-sm"><i class="fa fa-sign-out"></i> Sign Out</button>
        </div>
      </div>

      <h3 style="font-family:var(--font-display);font-weight:700;font-size:1.1rem;margin-bottom:1rem;">Your Threads</h3>
      <div id="userThreads" class="threads-list">
        <?php if (empty($userThreads)): ?>
          <div class="empty-state"><div class="icon">✍️</div><h3>No threads yet</h3><p><a href="create-post.php" style="color:var(--primary-light)">Start your first thread!</a></p></div>
        <?php else: ?>
          <?php foreach ($userThreads as $t): ?>
          <?php $tCat = getCategoryById($t['category_id']); ?>
          <div class="thread-item" onclick="window.location='thread.php?id=<?= $t['id'] ?>'">
            <div class="thread-vote">
              <span class="vote-count"><?= $t['votes'] ?></span>
            </div>
            <div class="thread-body">
              <div class="thread-tags">
                <?php if ($tCat): ?>
                <span class="tag" style="color:<?= $tCat['color'] ?>;border-color:<?= $tCat['color'] ?>22;background:<?= $tCat['color'] ?>18;"><?= $tCat['icon'] ?> <?= $tCat['name'] ?></span>
                <?php endif; ?>
              </div>
              <div class="thread-title"><?= sanitize($t['title']) ?></div>
              <div class="thread-excerpt"><?= sanitize(substr($t['body'], 0, 120)) ?></div>
              <div class="thread-meta">
                <span class="thread-meta-item"><i class="fa fa-clock"></i> <?= timeAgo($t['created_at']) ?></span>
                <span class="thread-meta-item"><i class="fa fa-comment"></i> <?= $t['reply_count'] ?> replies</span>
                <span class="thread-meta-item"><i class="fa fa-eye"></i> <?= $t['views'] ?></span>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<footer class="footer">
  <div class="container">
    <div class="footer-bottom"><p>© 2025 NexTalk | Tajanlangit · Tianga · Matillano · Luna · Rubin</p></div>
  </div>
</footer>
<div id="toast" class="toast hidden"></div>
<script>
  window.NX_USER = <?= json_encode($user) ?>;
  window.NX_BASE = '<?= BASE_URL ?>';
</script>
<script src="../assets/js/auth.js"></script>
<script src="../assets/js/main.js"></script>
</body>
</html>
