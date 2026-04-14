<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php $user = getCurrentUser(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, viewport-fit=cover">
<title>About — NexTalk</title>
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
      <a href="about.php" class="active"><i class="fa fa-info-circle"></i> About</a>
      <a href="contact.php"><i class="fa fa-envelope"></i> Contact</a>
      <div class="nav-auth" id="navAuth"></div>
    </div>
    <button class="hamburger" id="hamburger"><i class="fa fa-bars"></i></button>
  </div>
</nav>

<div class="page-header">
  <div class="breadcrumb"><a href="../index.php">Home</a><span>/</span><span>About</span></div>
  <h1>About NexTalk</h1>
  <p>A community-driven forum built by students, for students.</p>
</div>

<section class="about-page">
  <div class="container">

    <!-- MISSION -->
    <div style="max-width:720px;margin:0 auto 4rem;text-align:center;">
      <div style="font-size:3rem;margin-bottom:1rem;">⬡</div>
      <h2 style="font-family:var(--font-display);font-size:2rem;font-weight:800;margin-bottom:1rem;">Our Mission</h2>
      <p style="color:var(--text2);font-size:1.05rem;line-height:1.8;">NexTalk is a student-built online forum designed to help learners connect, collaborate, and grow. From academic questions to career advice and creative hobbies, every student has a voice here.</p>
    </div>

    <!-- FEATURES -->
    <div class="info-grid" style="margin-bottom:4rem;">
      <div class="info-card"><div class="icon">💬</div><h4>Open Discussions</h4><p>Start threads, reply to peers, and engage in meaningful conversations across 6 categories.</p></div>
      <div class="info-card"><div class="icon">🔍</div><h4>Smart Search</h4><p>Find any thread or topic instantly with our built-in search functionality.</p></div>
      <div class="info-card"><div class="icon">👍</div><h4>Upvote System</h4><p>The best answers rise to the top with community-driven upvoting.</p></div>
      <div class="info-card"><div class="icon">🔒</div><h4>Safe Space</h4><p>Clear community guidelines ensure respectful and productive conversations.</p></div>
      <div class="info-card"><div class="icon">📱</div><h4>Responsive Design</h4><p>Fully responsive across all devices — phone, tablet, or desktop.</p></div>
      <div class="info-card"><div class="icon">⚡</div><h4>PHP + MySQL</h4><p>Powered by a robust PHP backend with MySQL database for reliable data persistence.</p></div>
    </div>

    <!-- COMMUNITY GUIDELINES -->
    <div style="background:var(--card);border:1px solid var(--border2);border-radius:var(--radius);padding:2.5rem;margin-bottom:4rem;">
      <h2 style="font-family:var(--font-display);font-size:1.6rem;font-weight:800;margin-bottom:1.5rem;display:flex;align-items:center;gap:0.5rem;">📜 Community Guidelines</h2>
      <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(280px,1fr));gap:1.25rem;">
        <div style="display:flex;gap:0.75rem;align-items:flex-start;">
          <span style="color:var(--success);font-size:1.2rem;">✓</span>
          <div><strong>Be Respectful</strong><p style="font-size:0.85rem;color:var(--text2);margin-top:0.2rem;">Treat every member with kindness. No harassment, insults, or personal attacks.</p></div>
        </div>
        <div style="display:flex;gap:0.75rem;align-items:flex-start;">
          <span style="color:var(--success);font-size:1.2rem;">✓</span>
          <div><strong>Stay On Topic</strong><p style="font-size:0.85rem;color:var(--text2);margin-top:0.2rem;">Post in the correct category. Keep replies relevant to the thread.</p></div>
        </div>
        <div style="display:flex;gap:0.75rem;align-items:flex-start;">
          <span style="color:var(--success);font-size:1.2rem;">✓</span>
          <div><strong>No Spam</strong><p style="font-size:0.85rem;color:var(--text2);margin-top:0.2rem;">Avoid repetitive posts, promotional content, or irrelevant links.</p></div>
        </div>
        <div style="display:flex;gap:0.75rem;align-items:flex-start;">
          <span style="color:var(--success);font-size:1.2rem;">✓</span>
          <div><strong>Academic Integrity</strong><p style="font-size:0.85rem;color:var(--text2);margin-top:0.2rem;">Do not post requests to do assignments for others. Help, don't do it for them.</p></div>
        </div>
        <div style="display:flex;gap:0.75rem;align-items:flex-start;">
          <span style="color:var(--success);font-size:1.2rem;">✓</span>
          <div><strong>Constructive Feedback</strong><p style="font-size:0.85rem;color:var(--text2);margin-top:0.2rem;">Criticism is welcome, but must be constructive and helpful.</p></div>
        </div>
        <div style="display:flex;gap:0.75rem;align-items:flex-start;">
          <span style="color:var(--success);font-size:1.2rem;">✓</span>
          <div><strong>Privacy Matters</strong><p style="font-size:0.85rem;color:var(--text2);margin-top:0.2rem;">Never share personal information about others without their consent.</p></div>
        </div>
      </div>
    </div>

    <!-- TEAM -->
    <div class="section-header"><h2>Meet the Team</h2><p>The developers behind NexTalk.</p></div>
    <div class="team-grid">
      <div class="team-card">
        <div class="team-avatar">JA</div>
        <h4>Jojea Angela Tajanlangit</h4>
        <p>Frontend Developer</p>
      </div>
      <div class="team-card">
        <div class="team-avatar">KI</div>
        <h4>Krish Irrele Tianga</h4>
        <p>Backend Developer</p>
      </div>
      <div class="team-card">
        <div class="team-avatar">SJ</div>
        <h4>Shana Joy Matillano</h4>
        <p>Frontend Developer</p>
      </div>
      <div class="team-card">
        <div class="team-avatar">CM</div>
        <h4>Christian Mark Luna</h4>
        <p>Project Manager</p>
      </div>
      <div class="team-card">
        <div class="team-avatar">KN</div>
        <h4>Keziah Nyxe Rubin</h4>
        <p>Backend Developer</p>
      </div>
    </div>

    <!-- TECH STACK -->
    <div style="background:var(--card);border:1px solid var(--border2);border-radius:var(--radius);padding:2rem;margin-top:3rem;text-align:center;">
      <h3 style="font-weight:700;margin-bottom:1rem;">⚙️ Technology Stack</h3>
      <div style="display:flex;gap:1rem;justify-content:center;flex-wrap:wrap;">
        <span class="badge badge-purple" style="font-size:0.85rem;padding:0.4rem 1rem;">HTML5</span>
        <span class="badge badge-green" style="font-size:0.85rem;padding:0.4rem 1rem;">CSS3</span>
        <span class="badge badge-yellow" style="font-size:0.85rem;padding:0.4rem 1rem;">JavaScript</span>
        <span class="badge badge-orange" style="font-size:0.85rem;padding:0.4rem 1rem;">PHP</span>
        <span class="badge badge-red" style="font-size:0.85rem;padding:0.4rem 1rem;">MySQL</span>
        <span class="badge badge-purple" style="font-size:0.85rem;padding:0.4rem 1rem;">XAMPP</span>
      </div>
    </div>

  </div>
</section>

<footer class="footer">
  <div class="container">
    <div class="footer-top">
      <div class="footer-brand"><span class="logo-icon">⬡</span><span class="footer-name">NexTalk</span><p>A student-built forum platform for academic communities.</p></div>
      <div class="footer-links"><h4>Navigation</h4><a href="../index.php">Home</a><a href="create-post.php">New Thread</a><a href="about.php">About</a><a href="contact.php">Contact</a></div>
      <div class="footer-team"><h4>Our Team</h4><p>Tajanlangit, Jojea Angela</p><p>Tianga, Krish Irrele</p><p>Matillano, Shana Joy</p><p>Luna, Christian Mark</p><p>Rubin, Keziah Nyxe</p></div>
    </div>
    <div class="footer-bottom"><p>© 2025 NexTalk — Performance Task | All Rights Reserved</p></div>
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
