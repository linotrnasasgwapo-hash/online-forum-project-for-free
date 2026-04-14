<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php $user = getCurrentUser(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, viewport-fit=cover">
<title>Create Thread — NexTalk</title>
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
      <a href="create-post.php" class="active"><i class="fa fa-plus-circle"></i> New Thread</a>
      <a href="about.php"><i class="fa fa-info-circle"></i> About</a>
      <a href="contact.php"><i class="fa fa-envelope"></i> Contact</a>
      <div class="nav-auth" id="navAuth"></div>
    </div>
    <button class="hamburger" id="hamburger"><i class="fa fa-bars"></i></button>
  </div>
</nav>

<div class="page-header">
  <div class="breadcrumb"><a href="../index.php">Home</a><span>/</span><span>New Thread</span></div>
  <h1>✍️ Start a New Thread</h1>
  <p>Share a question, idea, or topic with the community.</p>
</div>

<section class="section">
  <div class="container">
    <?php if (!$user): ?>
    <div id="loginPrompt">
      <div style="text-align:center;padding:4rem 2rem;background:var(--card);border:1px solid var(--border2);border-radius:var(--radius);max-width:500px;margin:0 auto;">
        <div style="font-size:3rem;margin-bottom:1rem;">🔒</div>
        <h3 style="font-family:var(--font-display);font-size:1.4rem;margin-bottom:0.5rem;">Sign In Required</h3>
        <p style="color:var(--text2);margin-bottom:1.5rem;">You need to be signed in to create a thread.</p>
        <button onclick="showAuthModal()" class="btn btn-primary"><i class="fa fa-user"></i> Sign In / Register</button>
      </div>
    </div>
    <?php else: ?>
    <form id="createForm" class="form-card" onsubmit="submitThread(event)" novalidate>
      <div class="form-group" id="fg-category">
        <label><i class="fa fa-tag"></i> Category <span style="color:var(--danger)">*</span></label>
        <select id="threadCategory">
          <option value="">— Select a category —</option>
          <?php foreach (getAllCategories() as $cat): ?>
          <option value="<?= $cat['id'] ?>"><?= $cat['icon'] ?> <?= sanitize($cat['name']) ?></option>
          <?php endforeach; ?>
        </select>
        <div class="form-error">Please select a category</div>
      </div>
      <div class="form-group" id="fg-title">
        <label><i class="fa fa-heading"></i> Thread Title <span style="color:var(--danger)">*</span></label>
        <input type="text" id="threadTitle" placeholder="Ask a question or describe your topic clearly…" maxlength="120"/>
        <div class="form-error">Title is required (min 10 characters)</div>
      </div>
      <div class="form-group" id="fg-body">
        <label><i class="fa fa-align-left"></i> Description <span style="color:var(--danger)">*</span></label>
        <textarea id="threadBody" rows="7" placeholder="Give more context, share details, or explain what you're looking for…" maxlength="2000"></textarea>
        <div class="form-error">Description is required (min 20 characters)</div>
        <div style="font-size:0.78rem;color:var(--text3);margin-top:0.3rem;text-align:right;"><span id="charCount">0</span>/2000</div>
      </div>

      <div style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;">
        <button type="submit" class="btn btn-primary" id="submitBtn"><i class="fa fa-paper-plane"></i> Post Thread</button>
        <a href="../index.php" class="btn btn-outline">Cancel</a>
      </div>
    </form>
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
<script>
document.addEventListener('DOMContentLoaded', () => {
  // pre-select cat from URL
  const catParam = new URLSearchParams(window.location.search).get('cat');
  const sel = document.getElementById('threadCategory');
  if (catParam && sel) sel.value = catParam;

  // char counter
  const bodyEl = document.getElementById('threadBody');
  if (bodyEl) bodyEl.addEventListener('input', function() {
    document.getElementById('charCount').textContent = this.value.length;
  });
});

function submitThread(e) {
  e.preventDefault();
  if (!window.NX_USER) { showAuthModal(); return; }

  const category = document.getElementById('threadCategory').value;
  const title = document.getElementById('threadTitle').value.trim();
  const body = document.getElementById('threadBody').value.trim();

  let valid = true;
  ['fg-category','fg-title','fg-body'].forEach(id => document.getElementById(id).classList.remove('error'));

  if (!category) { document.getElementById('fg-category').classList.add('error'); valid = false; }
  if (title.length < 10) { document.getElementById('fg-title').classList.add('error'); valid = false; }
  if (body.length < 20) { document.getElementById('fg-body').classList.add('error'); valid = false; }
  if (!valid) return;

  const btn = document.getElementById('submitBtn');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Posting…';

  fetch(window.NX_BASE + '/api/threads.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ category_id: category, title, body })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      showToast('🎉 Thread posted!', 'success');
      setTimeout(() => window.location = 'thread.php?id=' + data.thread.id, 800);
    } else {
      showToast(data.error || 'Error posting thread', 'error');
      btn.disabled = false;
      btn.innerHTML = '<i class="fa fa-paper-plane"></i> Post Thread';
    }
  })
  .catch(() => {
    showToast('Network error. Please try again.', 'error');
    btn.disabled = false;
    btn.innerHTML = '<i class="fa fa-paper-plane"></i> Post Thread';
  });
}
</script>
</body>
</html>
