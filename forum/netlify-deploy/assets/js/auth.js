// ===== NEXTALK AUTH (localStorage Session) =====

function injectAuthModal() {
  if (document.getElementById('authModal')) return;
  const modal = document.createElement('div');
  modal.id = 'authModal';
  modal.className = 'modal-overlay hidden';
  modal.innerHTML = `
    <div class="modal">
      <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.5rem;">
        <h3 id="authTitle">Welcome Back</h3>
        <button onclick="closeAuthModal()" style="background:none;border:none;color:var(--text2);font-size:1.2rem;cursor:pointer;"><i class="fa fa-times"></i></button>
      </div>
      <p id="authSubtitle">Sign in to post threads and join discussions.</p>
      <div class="modal-tabs">
        <div class="modal-tab active" onclick="switchTab('login')">Sign In</div>
        <div class="modal-tab" onclick="switchTab('register')">Register</div>
      </div>
      <div id="loginForm">
        <div class="form-group" id="fg-lusername">
          <label>Username</label>
          <input type="text" id="loginUsername" placeholder="your_username"/>
          <div class="form-error">Username is required</div>
        </div>
        <div class="form-group" id="fg-lpassword">
          <label>Password</label>
          <input type="password" id="loginPassword" placeholder="••••••••"/>
          <div class="form-error">Password is required</div>
        </div>
        <div id="loginError" style="color:var(--danger);font-size:0.82rem;margin-bottom:0.75rem;display:none;">Invalid username or password.</div>
        <button class="btn btn-primary" style="width:100%" id="loginBtn" onclick="doLogin()">Sign In</button>
        <p style="font-size:0.78rem;color:var(--text3);margin-top:0.75rem;text-align:center;">Demo: use <strong>jojea_angela</strong> / <strong>pass123</strong></p>
      </div>
      <div id="registerForm" class="hidden">
        <div class="form-group" id="fg-rname">
          <label>Full Name</label>
          <input type="text" id="regName" placeholder="Your Name"/>
          <div class="form-error">Name is required</div>
        </div>
        <div class="form-group" id="fg-rusername">
          <label>Username</label>
          <input type="text" id="regUsername" placeholder="choose_username"/>
          <div class="form-error">Username is required</div>
        </div>
        <div class="form-group" id="fg-rpassword">
          <label>Password</label>
          <input type="password" id="regPassword" placeholder="••••••••"/>
          <div class="form-error">Password must be at least 6 characters</div>
        </div>
        <div id="regError" style="color:var(--danger);font-size:0.82rem;margin-bottom:0.75rem;display:none;">Username already taken.</div>
        <button class="btn btn-primary" style="width:100%" id="regBtn" onclick="doRegister()">Create Account</button>
      </div>
    </div>`;
  document.body.appendChild(modal);

  modal.addEventListener('keydown', e => {
    if (e.key === 'Enter') {
      if (!document.getElementById('loginForm').classList.contains('hidden')) doLogin();
      else doRegister();
    }
  });
}

function showAuthModal() {
  const m = document.getElementById('authModal');
  if (m) m.classList.remove('hidden');
}

function closeAuthModal() {
  const m = document.getElementById('authModal');
  if (m) m.classList.add('hidden');
}

function switchTab(tab) {
  document.querySelectorAll('.modal-tab').forEach((t, i) => {
    t.classList.toggle('active', (tab === 'login' && i === 0) || (tab === 'register' && i === 1));
  });
  document.getElementById('loginForm').classList.toggle('hidden', tab !== 'login');
  document.getElementById('registerForm').classList.toggle('hidden', tab !== 'register');
  document.getElementById('authTitle').textContent = tab === 'login' ? 'Welcome Back' : 'Join NexTalk';
  document.getElementById('authSubtitle').textContent = tab === 'login' ? 'Sign in to post threads and join discussions.' : 'Create your account and start discussing.';
  document.getElementById('loginError').style.display = 'none';
  document.getElementById('regError').style.display = 'none';
}

function doLogin() {
  const username = document.getElementById('loginUsername').value.trim();
  const password = document.getElementById('loginPassword').value;
  let valid = true;
  const ufg = document.getElementById('fg-lusername');
  const pfg = document.getElementById('fg-lpassword');
  ufg.classList.remove('error'); pfg.classList.remove('error');
  document.getElementById('loginError').style.display = 'none';

  if (!username) { ufg.classList.add('error'); valid = false; }
  if (!password) { pfg.classList.add('error'); valid = false; }
  if (!valid) return;

  const res = NX.login(username, password);
  if (res.success) {
    closeAuthModal();
    showToast('Welcome back, ' + res.user.name.split(' ')[0] + '! 👋', 'success');
    setTimeout(() => window.location.reload(), 800);
  } else {
    document.getElementById('loginError').textContent = res.error;
    document.getElementById('loginError').style.display = 'block';
  }
}

function doRegister() {
  const name = document.getElementById('regName').value.trim();
  const username = document.getElementById('regUsername').value.trim();
  const password = document.getElementById('regPassword').value;
  let valid = true;
  ['fg-rname','fg-rusername','fg-rpassword'].forEach(id => document.getElementById(id).classList.remove('error'));
  document.getElementById('regError').style.display = 'none';

  if (!name) { document.getElementById('fg-rname').classList.add('error'); valid = false; }
  if (!username) { document.getElementById('fg-rusername').classList.add('error'); valid = false; }
  if (password.length < 6) { document.getElementById('fg-rpassword').classList.add('error'); valid = false; }
  if (!valid) return;

  const res = NX.register(name, username, password);
  if (res.success) {
    closeAuthModal();
    showToast('Account created! Welcome, ' + res.user.name.split(' ')[0] + '! 🎉', 'success');
    setTimeout(() => window.location.reload(), 800);
  } else {
    document.getElementById('regError').textContent = res.error;
    document.getElementById('regError').style.display = 'block';
  }
}

function doLogout() {
  NX.logout();
  showToast('Signed out successfully.', '');
  setTimeout(() => window.location.reload(), 500);
}

function updateNavAuth() {
  const user = NX.getCurrentUser();
  const container = document.getElementById('navAuth');
  if (!container) return;

  const isSubpage = window.location.pathname.includes('/pages/');
  const profilePath = isSubpage ? 'profile.html' : 'pages/profile.html';

  if (user) {
    const initials = user.name.split(' ').slice(0,2).map(n => n[0]).join('').toUpperCase();
    container.innerHTML = `
      <a href="${profilePath}" class="btn btn-outline btn-sm" style="display:flex;align-items:center;gap:0.4rem;">
        <div style="width:22px;height:22px;border-radius:50%;background:linear-gradient(135deg,${user.avatar_color || '#6C3BFF,#8B5FFF'});display:flex;align-items:center;justify-content:center;font-size:0.65rem;font-weight:700;color:#fff;">${initials}</div>
        ${user.name.split(' ')[0]}
      </a>
      <button onclick="doLogout()" class="btn btn-outline btn-sm"><i class="fa fa-sign-out"></i></button>`;
  } else {
    container.innerHTML = `<button onclick="showAuthModal()" class="btn btn-primary btn-sm"><i class="fa fa-user"></i> Sign In</button>`;
  }
}

document.addEventListener('DOMContentLoaded', () => {
  injectAuthModal();
  updateNavAuth();
  const ham = document.getElementById('hamburger');
  const links = document.getElementById('navLinks');
  if (ham && links) ham.addEventListener('click', () => links.classList.toggle('open'));
});
