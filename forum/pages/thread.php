<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php
$user = getCurrentUser();
$threadId = (int)($_GET['id'] ?? 0);
$thread = null;
$replies = [];
$cat = null;

if ($threadId) {
    $thread = getThreadById($threadId);
    if ($thread) {
        // Increment view
        $db = getDB();
        $stmt = $db->prepare('UPDATE threads SET views = views + 1 WHERE id = ?');
        $stmt->execute([$threadId]);
        $thread['views']++;

        $replies = getRepliesByThread($threadId);
        $cat = getCategoryById($thread['category_id']);

        // Check votes
        if ($user) {
            $thread['user_voted'] = hasVoted($user['id'], $thread['id']);
            foreach ($replies as &$r) {
                $r['user_voted'] = hasVoted($user['id'], null, $r['id']);
            }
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
<title><?= $thread ? sanitize($thread['title']) . ' — NexTalk' : 'Thread — NexTalk' ?></title>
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

<section class="thread-page">
  <div class="container" style="max-width:860px;">
    <?php if (!$thread): ?>
      <div class="empty-state"><div class="icon">🔍</div><h3>Thread not found</h3><a href="../index.php" class="btn btn-outline mt-2">← Back Home</a></div>
    <?php else: ?>
      <div class="breadcrumb mb-2">
        <a href="../index.php">Home</a><span>/</span>
        <?php if ($cat): ?><a href="category.php?id=<?= $cat['id'] ?>"><?= sanitize($cat['name']) ?></a><span>/</span><?php endif; ?>
        <span style="color:var(--text2);"><?= sanitize(substr($thread['title'], 0, 40)) ?>…</span>
      </div>

      <!-- THREAD CONTENT -->
      <div class="thread-content-box" id="threadBox">
        <div style="display:flex;gap:0.5rem;flex-wrap:wrap;margin-bottom:0.75rem;">
          <?php if ($cat): ?>
          <span class="badge badge-purple"><?= $cat['icon'] ?> <?= sanitize($cat['name']) ?></span>
          <?php endif; ?>
        </div>
        <h1><?= sanitize($thread['title']) ?></h1>
        <div style="display:flex;align-items:center;gap:0.75rem;margin-bottom:1.5rem;flex-wrap:wrap;">
          <div class="author-avatar" style="background:linear-gradient(135deg,<?= $thread['avatar_color'] ?>)"><?= getInitials($thread['author_name']) ?></div>
          <div>
            <div style="font-weight:600;font-size:0.9rem;"><?= sanitize($thread['author_name']) ?></div>
            <div style="font-size:0.78rem;color:var(--text3);"><?= timeAgo($thread['created_at']) ?> · <?= $thread['views'] ?> views</div>
          </div>
        </div>
        <div class="thread-content-body"><?= nl2br(sanitize($thread['body'])) ?></div>
        <div class="thread-actions">
          <button class="btn btn-outline btn-sm<?= (!empty($thread['user_voted']) ? ' active' : '') ?>" id="voteBtn" onclick="voteThread(this)">
            <i class="fa fa-chevron-up"></i> Upvote <span id="voteCount"><?= $thread['votes'] ?></span>
          </button>
          <button class="btn btn-outline btn-sm" onclick="document.getElementById('replyBody')?.focus();document.getElementById('replyForm')?.scrollIntoView({behavior:'smooth'})"><i class="fa fa-reply"></i> Reply</button>
          <button class="btn btn-outline btn-sm" onclick="if(navigator.clipboard)navigator.clipboard.writeText(window.location.href);showToast('🔗 Link copied!','success')"><i class="fa fa-share"></i> Share</button>
          <?php if ($user && $user['id'] == $thread['author_id']): ?>
          <button class="btn btn-danger btn-sm" style="margin-left:auto;" onclick="document.getElementById('deleteModal').classList.remove('hidden')"><i class="fa fa-trash"></i> Delete</button>
          <?php endif; ?>
        </div>
      </div>

      <!-- REPLIES -->
      <div class="replies-section" id="repliesSection">
        <h3><i class="fa fa-comments"></i> <span id="replyCountLabel"><?= count($replies) ?></span> <?= count($replies) === 1 ? 'Reply' : 'Replies' ?></h3>
        <div id="repliesList">
          <?php if (empty($replies)): ?>
            <div class="empty-state" style="padding:2rem;" id="noReplies"><div class="icon">💬</div><h3>No replies yet</h3><p>Be the first to reply!</p></div>
          <?php else: ?>
            <?php foreach ($replies as $r): ?>
            <div class="reply-card" id="reply-<?= $r['id'] ?>">
              <div class="reply-header">
                <div class="author-avatar" style="width:34px;height:34px;font-size:0.7rem;background:linear-gradient(135deg,<?= $r['avatar_color'] ?>)"><?= getInitials($r['author_name']) ?></div>
                <div>
                  <div class="reply-author"><?= sanitize($r['author_name']) ?></div>
                </div>
                <div class="reply-time"><?= timeAgo($r['created_at']) ?></div>
                <?php if ($user && $user['id'] == $r['author_id']): ?>
                <button onclick="deleteReply(<?= $r['id'] ?>)" style="background:none;border:none;color:var(--text3);cursor:pointer;margin-left:0.5rem;font-size:0.82rem;"><i class="fa fa-trash"></i></button>
                <?php endif; ?>
              </div>
              <div class="reply-body"><?= nl2br(sanitize($r['body'])) ?></div>
              <div style="margin-top:0.75rem;display:flex;align-items:center;gap:0.5rem;">
                <button class="vote-btn<?= (!empty($r['user_voted']) ? ' active' : '') ?>" onclick="voteReply(<?= $r['id'] ?>,this)">
                  <i class="fa fa-heart"></i> <span id="rv-<?= $r['id'] ?>"><?= $r['votes'] ?></span>
                </button>
              </div>
            </div>
            <?php endforeach; ?>
          <?php endif; ?>
        </div>

        <!-- REPLY FORM -->
        <div class="reply-form-box" id="replyForm">
          <h4><i class="fa fa-reply"></i> Leave a Reply</h4>
          <?php if ($user): ?>
            <div class="form-group" id="fg-replyBody">
              <textarea id="replyBody" placeholder="Share your thoughts, answer the question, or add to the discussion…" rows="4"></textarea>
              <div class="form-error">Reply cannot be empty</div>
            </div>
            <button class="btn btn-primary" id="replyBtn" onclick="submitReply()"><i class="fa fa-paper-plane"></i> Post Reply</button>
          <?php else: ?>
            <div style="text-align:center;padding:1.5rem;background:var(--bg);border-radius:var(--radius-sm);border:1px dashed var(--border);">
              <p style="color:var(--text2);margin-bottom:1rem;">Sign in to join the discussion.</p>
              <button onclick="showAuthModal()" class="btn btn-primary"><i class="fa fa-user"></i> Sign In</button>
            </div>
          <?php endif; ?>
        </div>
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

<?php if ($thread && $user && $user['id'] == $thread['author_id']): ?>
<div id="deleteModal" class="modal-overlay hidden">
  <div class="modal">
    <h3>Delete Thread?</h3>
    <p>This action cannot be undone. All replies will also be removed.</p>
    <div class="modal-actions">
      <button class="btn btn-outline" onclick="document.getElementById('deleteModal').classList.add('hidden')">Cancel</button>
      <button class="btn btn-danger" onclick="confirmDelete()">Delete</button>
    </div>
  </div>
</div>
<?php endif; ?>

<script>
  window.NX_USER = <?= json_encode($user) ?>;
  window.NX_BASE = '<?= BASE_URL ?>';
  window.THREAD_ID = <?= $threadId ?>;
</script>
<script src="../assets/js/auth.js"></script>
<script src="../assets/js/main.js"></script>
<script>
function voteThread(btn) {
  if (!window.NX_USER) { showAuthModal(); return; }
  if (btn.classList.contains('active')) { showToast('Already voted!'); return; }

  fetch(window.NX_BASE + '/api/votes.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ thread_id: window.THREAD_ID, value: 1 })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      document.getElementById('voteCount').textContent = data.votes;
      btn.classList.add('active');
      showToast('👍 Upvoted!', 'success');
    } else {
      showToast(data.error || 'Vote failed', 'error');
    }
  });
}

function submitReply() {
  const body = document.getElementById('replyBody')?.value.trim();
  const fg = document.getElementById('fg-replyBody');
  fg.classList.remove('error');
  if (!body) { fg.classList.add('error'); return; }

  const btn = document.getElementById('replyBtn');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Posting…';

  fetch(window.NX_BASE + '/api/replies.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ thread_id: window.THREAD_ID, body })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('✅ Reply posted!', 'success');
      // Append reply to DOM
      const noReplies = document.getElementById('noReplies');
      if (noReplies) noReplies.remove();

      const r = data.reply;
      const initials = r.author_name.split(' ').slice(0,2).map(n => n[0]).join('').toUpperCase();
      const html = `
        <div class="reply-card" id="reply-${r.id}">
          <div class="reply-header">
            <div class="author-avatar" style="width:34px;height:34px;font-size:0.7rem;background:linear-gradient(135deg,${r.avatar_color})">${initials}</div>
            <div><div class="reply-author">${escapeHtml(r.author_name)}</div></div>
            <div class="reply-time">just now</div>
            <button onclick="deleteReply(${r.id})" style="background:none;border:none;color:var(--text3);cursor:pointer;margin-left:0.5rem;font-size:0.82rem;"><i class="fa fa-trash"></i></button>
          </div>
          <div class="reply-body">${escapeHtml(r.body).replace(/\n/g,'<br/>')}</div>
          <div style="margin-top:0.75rem;display:flex;align-items:center;gap:0.5rem;">
            <button class="vote-btn" onclick="voteReply(${r.id},this)"><i class="fa fa-heart"></i> <span id="rv-${r.id}">0</span></button>
          </div>
        </div>`;
      document.getElementById('repliesList').insertAdjacentHTML('beforeend', html);

      // Update count
      const label = document.getElementById('replyCountLabel');
      if (label) label.textContent = parseInt(label.textContent) + 1;

      document.getElementById('replyBody').value = '';
    } else {
      showToast(data.error || 'Error posting reply', 'error');
    }
    btn.disabled = false;
    btn.innerHTML = '<i class="fa fa-paper-plane"></i> Post Reply';
  })
  .catch(() => {
    showToast('Network error', 'error');
    btn.disabled = false;
    btn.innerHTML = '<i class="fa fa-paper-plane"></i> Post Reply';
  });
}

function deleteReply(id) {
  if (!confirm('Delete this reply?')) return;
  fetch(window.NX_BASE + '/api/replies.php?id=' + id, { method: 'DELETE' })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      const el = document.getElementById('reply-' + id);
      if (el) el.remove();
      const label = document.getElementById('replyCountLabel');
      if (label) label.textContent = Math.max(0, parseInt(label.textContent) - 1);
      showToast('Reply deleted.', '');
    }
  });
}

function confirmDelete() {
  fetch(window.NX_BASE + '/api/threads.php?id=' + window.THREAD_ID, { method: 'DELETE' })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('Thread deleted.', '');
      setTimeout(() => window.location = '../index.php', 1000);
    }
  });
}

function voteReply(id, btn) {
  if (!window.NX_USER) { showAuthModal(); return; }
  if (btn.classList.contains('active')) { showToast('Already liked!'); return; }

  fetch(window.NX_BASE + '/api/votes.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ reply_id: id, value: 1 })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      const el = document.getElementById('rv-' + id);
      if (el) el.textContent = data.votes;
      btn.classList.add('active');
      showToast('❤️ Liked!', 'success');
    } else {
      showToast(data.error || 'Vote failed');
    }
  });
}
</script>
</body>
</html>
