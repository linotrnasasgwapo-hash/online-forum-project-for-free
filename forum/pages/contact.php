<?php require_once __DIR__ . '/../includes/functions.php'; ?>
<?php $user = getCurrentUser(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no, viewport-fit=cover">
<title>Contact — NexTalk</title>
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
      <a href="contact.php" class="active"><i class="fa fa-envelope"></i> Contact</a>
      <div class="nav-auth" id="navAuth"></div>
    </div>
    <button class="hamburger" id="hamburger"><i class="fa fa-bars"></i></button>
  </div>
</nav>

<div class="page-header">
  <div class="breadcrumb"><a href="../index.php">Home</a><span>/</span><span>Contact</span></div>
  <h1>📬 Contact Us</h1>
  <p>Have a question, suggestion, or issue? We'd love to hear from you.</p>
</div>

<section class="section">
  <div class="container">
    <div class="contact-grid">

      <div>
        <div style="display:flex;flex-direction:column;gap:1rem;">
          <div class="info-card" style="background:var(--card);border:1px solid var(--border2);border-radius:var(--radius);padding:1.25rem;">
            <div style="display:flex;align-items:center;gap:0.75rem;">
              <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:rgba(108,59,255,0.15);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">📧</div>
              <div><p style="font-size:0.78rem;color:var(--text3);">Email</p><p style="font-weight:600;font-size:0.9rem;">nextalk.forum@gmail.com</p></div>
            </div>
          </div>
          <div class="info-card" style="background:var(--card);border:1px solid var(--border2);border-radius:var(--radius);padding:1.25rem;">
            <div style="display:flex;align-items:center;gap:0.75rem;">
              <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:rgba(0,217,165,0.12);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">🏫</div>
              <div><p style="font-size:0.78rem;color:var(--text3);">School</p><p style="font-weight:600;font-size:0.9rem;">Student Forum Project</p></div>
            </div>
          </div>
          <div class="info-card" style="background:var(--card);border:1px solid var(--border2);border-radius:var(--radius);padding:1.25rem;">
            <div style="display:flex;align-items:center;gap:0.75rem;">
              <div style="width:40px;height:40px;border-radius:var(--radius-sm);background:rgba(255,107,53,0.12);display:flex;align-items:center;justify-content:center;font-size:1.2rem;">🕐</div>
              <div><p style="font-size:0.78rem;color:var(--text3);">Response Time</p><p style="font-weight:600;font-size:0.9rem;">Within 24 hours</p></div>
            </div>
          </div>
        </div>
      </div>

      <div id="formBox" class="form-card">
        <h3 style="font-family:var(--font-display);font-weight:800;margin-bottom:0.25rem;">Send a Message</h3>
        <p style="color:var(--text2);font-size:0.88rem;margin-bottom:1.5rem;">Fill out the form and we'll get back to you.</p>
        <div class="form-group" id="fg-cname">
          <label>Full Name <span style="color:var(--danger)">*</span></label>
          <input type="text" id="cName" placeholder="Your full name"/>
          <div class="form-error">Name is required</div>
        </div>
        <div class="form-group" id="fg-cemail">
          <label>Email Address <span style="color:var(--danger)">*</span></label>
          <input type="email" id="cEmail" placeholder="your@email.com"/>
          <div class="form-error">Valid email is required</div>
        </div>
        <div class="form-group" id="fg-csubject">
          <label>Subject <span style="color:var(--danger)">*</span></label>
          <select id="cSubject">
            <option value="">— Choose a subject —</option>
            <option value="bug">🐛 Bug Report</option>
            <option value="suggestion">💡 Suggestion</option>
            <option value="account">👤 Account Issue</option>
            <option value="other">💬 General Inquiry</option>
          </select>
          <div class="form-error">Please select a subject</div>
        </div>
        <div class="form-group" id="fg-cmessage">
          <label>Message <span style="color:var(--danger)">*</span></label>
          <textarea id="cMessage" placeholder="Describe your message in detail…" rows="5"></textarea>
          <div class="form-error">Message must be at least 10 characters</div>
        </div>
        <button class="btn btn-primary" id="contactBtn" onclick="submitContact()"><i class="fa fa-paper-plane"></i> Send Message</button>
      </div>

      <div id="successBox" class="contact-success-box hidden">
        <div style="font-size:3.5rem;margin-bottom:1rem;">✅</div>
        <h3 style="font-family:var(--font-display);font-size:1.5rem;margin-bottom:0.5rem;">Message Sent!</h3>
        <p style="color:var(--text2);margin-bottom:1.5rem;">Thanks for reaching out. We'll get back to you soon.</p>
        <button onclick="resetForm()" class="btn btn-outline">Send Another</button>
      </div>

    </div>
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
function submitContact() {
  const name = document.getElementById('cName').value.trim();
  const email = document.getElementById('cEmail').value.trim();
  const subject = document.getElementById('cSubject').value;
  const message = document.getElementById('cMessage').value.trim();
  let valid = true;
  ['fg-cname','fg-cemail','fg-csubject','fg-cmessage'].forEach(id => document.getElementById(id).classList.remove('error'));
  if (!name) { document.getElementById('fg-cname').classList.add('error'); valid = false; }
  if (!email || !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) { document.getElementById('fg-cemail').classList.add('error'); valid = false; }
  if (!subject) { document.getElementById('fg-csubject').classList.add('error'); valid = false; }
  if (message.length < 10) { document.getElementById('fg-cmessage').classList.add('error'); valid = false; }
  if (!valid) return;

  const btn = document.getElementById('contactBtn');
  btn.disabled = true;
  btn.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Sending…';

  fetch(window.NX_BASE + '/api/contacts.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({ name, email, subject, message })
  })
  .then(r => r.json())
  .then(data => {
    if (data.success) {
      document.getElementById('formBox').classList.add('hidden');
      document.getElementById('successBox').classList.remove('hidden');
    } else {
      showToast(data.error || 'Error sending message', 'error');
      btn.disabled = false;
      btn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Message';
    }
  })
  .catch(() => {
    showToast('Network error', 'error');
    btn.disabled = false;
    btn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Message';
  });
}

function resetForm() {
  ['cName','cEmail','cMessage'].forEach(id => document.getElementById(id).value = '');
  document.getElementById('cSubject').value = '';
  document.getElementById('formBox').classList.remove('hidden');
  document.getElementById('successBox').classList.add('hidden');
  const btn = document.getElementById('contactBtn');
  btn.disabled = false;
  btn.innerHTML = '<i class="fa fa-paper-plane"></i> Send Message';
}
</script>
</body>
</html>
