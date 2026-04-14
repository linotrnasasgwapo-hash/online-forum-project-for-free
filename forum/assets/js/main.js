// ===== NEXTALK MAIN JS (PHP/MySQL Backend) =====

// ---- TOAST ----
function showToast(msg, type = '') {
  const t = document.getElementById('toast');
  if (!t) return;
  t.textContent = msg;
  t.className = 'toast ' + type;
  clearTimeout(t._timer);
  t._timer = setTimeout(() => t.classList.add('hidden'), 3200);
}

// ---- TIME FORMAT ----
function timeAgo(dateStr) {
  const diff = Date.now() - new Date(dateStr).getTime();
  const m = Math.floor(diff / 60000);
  if (m < 1) return 'just now';
  if (m < 60) return m + 'm ago';
  const h = Math.floor(m / 60);
  if (h < 24) return h + 'h ago';
  const d = Math.floor(h / 24);
  if (d < 30) return d + 'd ago';
  return new Date(dateStr).toLocaleDateString('en-US', { month: 'short', day: 'numeric' });
}

// ---- ESCAPE HTML ----
function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str;
  return div.innerHTML;
}

// ---- AVATAR ----
function getInitials(name) {
  return name.split(' ').slice(0, 2).map(n => n[0]).join('').toUpperCase();
}

function avatarHTML(name, size = 36, colors = '#6C3BFF,#8B5FFF') {
  return `<div style="width:${size}px;height:${size}px;border-radius:50%;background:linear-gradient(135deg,${colors});display:flex;align-items:center;justify-content:center;font-size:${Math.floor(size*0.35)}px;font-weight:700;color:#fff;flex-shrink:0;">${getInitials(name)}</div>`;
}

// ---- THREAD CARD (client-side rendering for AJAX) ----
function threadCardHTML(t, basePath = '') {
  const prefix = basePath || '';
  return `
    <div class="thread-item" onclick="window.location='${prefix}thread.php?id=${t.id}'">
      <div class="thread-vote">
        <button class="vote-btn${t.user_voted ? ' active' : ''}" onclick="event.stopPropagation();handleVote('thread',${t.id},1,this)" title="Upvote"><i class="fa fa-chevron-up"></i></button>
        <span class="vote-count">${t.votes}</span>
        <button class="vote-btn" onclick="event.stopPropagation();handleVote('thread',${t.id},-1,this)" title="Downvote"><i class="fa fa-chevron-down"></i></button>
      </div>
      <div class="thread-body">
        <div class="thread-title">${escapeHtml(t.title)}</div>
        <div class="thread-excerpt">${escapeHtml(t.body.substring(0, 120))}</div>
        <div class="thread-meta">
          ${avatarHTML(t.author_name, 22, t.avatar_color || '#6C3BFF,#8B5FFF')}
          <span class="thread-meta-item" style="margin-left:0.2rem;">${escapeHtml(t.author_name)}</span>
          <span class="thread-meta-item"><i class="fa fa-clock"></i> ${timeAgo(t.created_at)}</span>
          <span class="thread-meta-item"><i class="fa fa-comment"></i> ${t.reply_count} replies</span>
          <span class="thread-meta-item"><i class="fa fa-eye"></i> ${t.views}</span>
        </div>
      </div>
    </div>`;
}

// ---- VOTE (AJAX) ----
function handleVote(type, id, delta, btn) {
  if (!window.NX_USER) { showAuthModal(); return; }
  if (btn.classList.contains('active')) { showToast('You already voted on this.', ''); return; }

  const data = type === 'thread' ? { thread_id: id, value: delta } : { reply_id: id, value: delta };

  fetch(window.NX_BASE + '/api/votes.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(data)
  })
  .then(r => r.json())
  .then(res => {
    if (res.success) {
      const countEl = btn.parentElement.querySelector('.vote-count');
      if (countEl) countEl.textContent = res.votes;
      btn.classList.add('active');
      showToast(delta > 0 ? '👍 Upvoted!' : '👎 Downvoted!', 'success');
    } else {
      showToast(res.error || 'Vote failed', 'error');
    }
  })
  .catch(() => showToast('Network error', 'error'));
}

// ---- SEARCH (AJAX) ----
function doSearch() {
  const q = document.getElementById('searchInput')?.value.trim();
  if (!q) return;

  // If not on index page redirect
  const path = window.location.pathname;
  if (!path.endsWith('index.php') && path !== '/forum/' && path !== '/forum') {
    window.location = '../index.php?q=' + encodeURIComponent(q);
    return;
  }

  const el = document.getElementById('searchResults');
  if (!el) return;

  el.innerHTML = '<div style="padding:1rem 1.2rem;color:var(--text3);font-size:0.88rem;"><i class="fa fa-spinner fa-spin"></i> Searching…</div>';
  el.classList.remove('hidden');

  fetch(window.NX_BASE + '/api/threads.php?search=' + encodeURIComponent(q) + '&limit=6')
  .then(r => r.json())
  .then(data => {
    if (!data.threads.length) {
      el.innerHTML = '<div style="padding:1rem 1.2rem;color:var(--text3);font-size:0.88rem;">No threads found for "' + escapeHtml(q) + '"</div>';
      return;
    }
    el.innerHTML = data.threads.map(t => `
      <div class="search-result-item" onclick="window.location='pages/thread.php?id=${t.id}'">
        <h4>${escapeHtml(t.title)}</h4>
        <p>${escapeHtml(t.body.substring(0, 80))}… · ${timeAgo(t.created_at)}</p>
      </div>`).join('');
  })
  .catch(() => {
    el.innerHTML = '<div style="padding:1rem 1.2rem;color:var(--danger);font-size:0.88rem;">Search failed. Please try again.</div>';
  });
}

// Close search on outside click
document.addEventListener('click', e => {
  const sr = document.getElementById('searchResults');
  if (sr && !sr.contains(e.target) && !e.target.closest('.search-box')) {
    sr.classList.add('hidden');
  }
});

// Handle ?q= param on load & Enter key
document.addEventListener('DOMContentLoaded', () => {
  const q = new URLSearchParams(window.location.search).get('q');
  const input = document.getElementById('searchInput');
  if (q && input) { input.value = q; setTimeout(doSearch, 300); }
  if (input) input.addEventListener('keydown', e => { if (e.key === 'Enter') doSearch(); });
});

// ---- COUNTER ANIMATION (hero stats) ----
function animateCounter(el, target) {
  let current = 0;
  const step = Math.max(1, Math.floor(target / 30));
  const timer = setInterval(() => {
    current = Math.min(current + step, target);
    el.textContent = current;
    if (current >= target) clearInterval(timer);
  }, 30);
}

// Animate hero stats if on homepage
document.addEventListener('DOMContentLoaded', () => {
  ['totalThreads','totalReplies','totalUsers'].forEach(id => {
    const el = document.getElementById(id);
    if (el) {
      const target = parseInt(el.textContent) || 0;
      el.textContent = '0';
      animateCounter(el, target);
    }
  });
});
