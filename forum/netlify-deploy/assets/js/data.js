// ===== NEXTALK DATA LAYER (localStorage) =====
// This replaces the PHP/MySQL backend for static deployment

const NX = {
  // ---- INIT ----
  init() {
    if (!localStorage.getItem('nx_initialized')) {
      this.seed();
      localStorage.setItem('nx_initialized', '1');
    }
  },

  seed() {
    const users = [
      {id:1, name:'Jojea Angela Tajanlangit', username:'jojea_angela', password:'pass123', bio:'Frontend Developer | Coffee addict ☕', avatar_color:'#6C3BFF,#8B5FFF', created_at:'2025-01-15T08:00:00'},
      {id:2, name:'Shana Joy Matillano', username:'shana_joy', password:'pass123', bio:'CS Student | Loves to design 🎨', avatar_color:'#FF6B35,#FF9A6C', created_at:'2025-01-16T09:00:00'},
      {id:3, name:'Krish Irrele Tianga', username:'krish_irrele', password:'pass123', bio:'Backend Dev | Gamer by night 🎮', avatar_color:'#00D9A5,#00B88A', created_at:'2025-01-17T10:00:00'},
      {id:4, name:'Christian Mark Luna', username:'christian_mark', password:'pass123', bio:'PM | Making sure things ship on time 🚀', avatar_color:'#FF6BFF,#CC44CC', created_at:'2025-01-18T11:00:00'},
      {id:5, name:'Keziah Nyxe Rubin', username:'keziah_nyxe', password:'pass123', bio:'Full Stack | React enthusiast ⚛️', avatar_color:'#FFB800,#FF9900', created_at:'2025-01-19T12:00:00'}
    ];

    const categories = [
      {id:'tech', name:'Technology & Coding', description:'Programming, web dev, software tips, and tech discussions.', icon:'💻', color:'#6C3BFF', sort_order:1},
      {id:'academics', name:'Academics & Study', description:'Share notes, ask questions, and help each other pass.', icon:'📚', color:'#00D9A5', sort_order:2},
      {id:'gaming', name:'Gaming & Esports', description:'Game reviews, tournaments, tips and strategies.', icon:'🎮', color:'#FF6B35', sort_order:3},
      {id:'campus', name:'Campus Life', description:'Events, announcements, and life on campus.', icon:'🏫', color:'#FF6BFF', sort_order:4},
      {id:'career', name:'Career & Internships', description:'Job hunting, internship tips, resume advice.', icon:'💼', color:'#FFB800', sort_order:5},
      {id:'creative', name:'Arts & Creativity', description:'Music, design, writing, film, and creative projects.', icon:'🎨', color:'#FF4757', sort_order:6}
    ];

    const now = Date.now();
    const threads = [
      {id:1, category_id:'tech', title:'Best resources to learn JavaScript in 2025', body:'Hey everyone! I want to start learning JavaScript this semester. What are the best free resources you recommend? I\'ve tried W3Schools but want something more interactive.', author_id:1, votes:14, views:203, created_at: new Date(now - 2*86400000).toISOString()},
      {id:2, category_id:'academics', title:'How do you study for multiple exams in one week?', body:'Finals week is coming and I have 4 exams back to back. I\'m really struggling to organize my schedule. Any tips on time management and study techniques?', author_id:2, votes:22, views:318, created_at: new Date(now - 86400000).toISOString()},
      {id:3, category_id:'gaming', title:'Anyone playing Valorant on campus? Looking for teammates', body:'Looking for students who play Valorant. I\'m Platinum rank and trying to climb. Would be fun to have a campus squad. Drop your IGN below!', author_id:3, votes:18, views:145, created_at: new Date(now - 5*3600000).toISOString()},
      {id:4, category_id:'campus', title:'Campus fair this Friday — anyone going?', body:'The annual campus fair is this Friday from 9am to 4pm. There will be booths from different orgs and some food stalls. See you there!', author_id:4, votes:9, views:87, created_at: new Date(now - 2*3600000).toISOString()},
      {id:5, category_id:'career', title:'Tips for writing a tech resume with no experience', body:'I\'m applying for internships but I feel like I don\'t have enough experience. How do I make my resume stand out? Should I include personal projects?', author_id:5, votes:31, views:412, created_at: new Date(now - 8*3600000).toISOString()},
      {id:6, category_id:'tech', title:'PHP vs Node.js — which should I learn first?', body:'Our school teaches PHP but I hear Node.js is more in-demand. Should I focus on PHP for school or self-study Node.js on the side?', author_id:1, votes:25, views:276, created_at: new Date(now - 12*3600000).toISOString()}
    ];

    const replies = [
      {id:1, thread_id:1, body:'The Odin Project is amazing and completely free! I finished their JavaScript curriculum last year and got an internship right after.', author_id:3, votes:8, created_at: new Date(now - 20*3600000).toISOString()},
      {id:2, thread_id:1, body:'FreeCodeCamp is also great! Their JavaScript Algorithms and Data Structures certification is recognized by many companies.', author_id:5, votes:5, created_at: new Date(now - 15*3600000).toISOString()},
      {id:3, thread_id:2, body:'I use the Pomodoro technique! 25 min study, 5 min break. Helps a lot with retention especially when switching between subjects.', author_id:4, votes:12, created_at: new Date(now - 22*3600000).toISOString()},
      {id:4, thread_id:5, body:'Definitely include personal projects! Even a simple CRUD app shows you can build things. GitHub is your best portfolio.', author_id:2, votes:15, created_at: new Date(now - 6*3600000).toISOString()}
    ];

    localStorage.setItem('nx_users', JSON.stringify(users));
    localStorage.setItem('nx_categories', JSON.stringify(categories));
    localStorage.setItem('nx_threads', JSON.stringify(threads));
    localStorage.setItem('nx_replies', JSON.stringify(replies));
    localStorage.setItem('nx_votes', JSON.stringify([]));
    localStorage.setItem('nx_contacts', JSON.stringify([]));
    localStorage.setItem('nx_next_user_id', '6');
    localStorage.setItem('nx_next_thread_id', '7');
    localStorage.setItem('nx_next_reply_id', '5');
  },

  // ---- GETTERS ----
  getUsers()      { return JSON.parse(localStorage.getItem('nx_users') || '[]'); },
  getCategories() { return JSON.parse(localStorage.getItem('nx_categories') || '[]').sort((a,b) => a.sort_order - b.sort_order); },
  getThreads()    { return JSON.parse(localStorage.getItem('nx_threads') || '[]'); },
  getReplies()    { return JSON.parse(localStorage.getItem('nx_replies') || '[]'); },
  getVotes()      { return JSON.parse(localStorage.getItem('nx_votes') || '[]'); },

  getUserById(id) { return this.getUsers().find(u => u.id === id); },
  getCategoryById(id) { return this.getCategories().find(c => c.id === id); },
  getThreadById(id) { return this.getThreads().find(t => t.id === id); },

  // ---- THREAD HELPERS ----
  getThreadsWithAuthor(catId, sort) {
    let threads = this.getThreads();
    if (catId) threads = threads.filter(t => t.category_id === catId);

    // Enrich with author info
    threads = threads.map(t => {
      const author = this.getUserById(t.author_id);
      const replyCount = this.getReplies().filter(r => r.thread_id === t.id).length;
      return {
        ...t,
        author_name: author ? author.name : 'Unknown',
        author_username: author ? author.username : 'unknown',
        avatar_color: author ? author.avatar_color : '#6C3BFF,#8B5FFF',
        reply_count: replyCount
      };
    });

    // Sort
    switch(sort) {
      case 'top':     threads.sort((a,b) => b.votes - a.votes); break;
      case 'newest':  threads.sort((a,b) => new Date(b.created_at) - new Date(a.created_at)); break;
      case 'active':  threads.sort((a,b) => b.reply_count - a.reply_count); break;
      default:        threads.sort((a,b) => new Date(b.created_at) - new Date(a.created_at)); break;
    }
    return threads;
  },

  getThreadEnriched(id) {
    const t = this.getThreadById(id);
    if (!t) return null;
    const author = this.getUserById(t.author_id);
    const replyCount = this.getReplies().filter(r => r.thread_id === t.id).length;
    return {
      ...t,
      author_name: author ? author.name : 'Unknown',
      author_username: author ? author.username : 'unknown',
      avatar_color: author ? author.avatar_color : '#6C3BFF,#8B5FFF',
      reply_count: replyCount
    };
  },

  getRepliesByThread(threadId) {
    return this.getReplies()
      .filter(r => r.thread_id === threadId)
      .map(r => {
        const author = this.getUserById(r.author_id);
        return {
          ...r,
          author_name: author ? author.name : 'Unknown',
          author_username: author ? author.username : 'unknown',
          avatar_color: author ? author.avatar_color : '#6C3BFF,#8B5FFF'
        };
      })
      .sort((a,b) => new Date(a.created_at) - new Date(b.created_at));
  },

  getCategoryThreadCount(catId) {
    return this.getThreads().filter(t => t.category_id === catId).length;
  },

  getCategoryReplyCount(catId) {
    const threadIds = this.getThreads().filter(t => t.category_id === catId).map(t => t.id);
    return this.getReplies().filter(r => threadIds.includes(r.thread_id)).length;
  },

  getStats() {
    return {
      threads: this.getThreads().length,
      replies: this.getReplies().length,
      users: this.getUsers().length
    };
  },

  // ---- AUTH ----
  login(username, password) {
    const user = this.getUsers().find(u => u.username === username && u.password === password);
    if (!user) return { success: false, error: 'Invalid username or password.' };
    const safeUser = { id:user.id, name:user.name, username:user.username, bio:user.bio, avatar_color:user.avatar_color, created_at:user.created_at };
    sessionStorage.setItem('nx_current_user', JSON.stringify(safeUser));
    return { success: true, user: safeUser };
  },

  register(name, username, password) {
    const users = this.getUsers();
    if (users.find(u => u.username === username)) return { success: false, error: 'Username already taken.' };
    const id = parseInt(localStorage.getItem('nx_next_user_id') || '100');
    const colors = ['#6C3BFF,#8B5FFF','#FF6B35,#FF9A6C','#00D9A5,#00B88A','#FF6BFF,#CC44CC','#FFB800,#FF9900'];
    const newUser = { id, name, username, password, bio:'New member 👋', avatar_color: colors[Math.floor(Math.random()*colors.length)], created_at: new Date().toISOString() };
    users.push(newUser);
    localStorage.setItem('nx_users', JSON.stringify(users));
    localStorage.setItem('nx_next_user_id', String(id+1));
    const safeUser = { id:newUser.id, name:newUser.name, username:newUser.username, bio:newUser.bio, avatar_color:newUser.avatar_color, created_at:newUser.created_at };
    sessionStorage.setItem('nx_current_user', JSON.stringify(safeUser));
    return { success: true, user: safeUser };
  },

  logout() {
    sessionStorage.removeItem('nx_current_user');
  },

  getCurrentUser() {
    const u = sessionStorage.getItem('nx_current_user');
    return u ? JSON.parse(u) : null;
  },

  // ---- CREATE ----
  createThread(category_id, title, body) {
    const user = this.getCurrentUser();
    if (!user) return { success: false, error: 'Not authenticated.' };
    const threads = this.getThreads();
    const id = parseInt(localStorage.getItem('nx_next_thread_id') || '100');
    const t = { id, category_id, title, body, author_id: user.id, votes: 0, views: 0, created_at: new Date().toISOString() };
    threads.push(t);
    localStorage.setItem('nx_threads', JSON.stringify(threads));
    localStorage.setItem('nx_next_thread_id', String(id+1));
    return { success: true, thread: { ...t, author_name: user.name, avatar_color: user.avatar_color, reply_count: 0 } };
  },

  createReply(thread_id, body) {
    const user = this.getCurrentUser();
    if (!user) return { success: false, error: 'Not authenticated.' };
    const replies = this.getReplies();
    const id = parseInt(localStorage.getItem('nx_next_reply_id') || '100');
    const r = { id, thread_id, body, author_id: user.id, votes: 0, created_at: new Date().toISOString() };
    replies.push(r);
    localStorage.setItem('nx_replies', JSON.stringify(replies));
    localStorage.setItem('nx_next_reply_id', String(id+1));
    return { success: true, reply: { ...r, author_name: user.name, avatar_color: user.avatar_color } };
  },

  // ---- VOTE ----
  vote(threadId, replyId, value) {
    const user = this.getCurrentUser();
    if (!user) return { success: false, error: 'Not authenticated.' };
    const votes = this.getVotes();
    const existing = votes.find(v => v.user_id === user.id && v.thread_id === threadId && v.reply_id === replyId);
    if (existing) return { success: false, error: 'Already voted.' };
    votes.push({ user_id: user.id, thread_id: threadId, reply_id: replyId, value });
    localStorage.setItem('nx_votes', JSON.stringify(votes));

    // Update count
    if (threadId) {
      const threads = this.getThreads();
      const t = threads.find(x => x.id === threadId);
      if (t) { t.votes += value; localStorage.setItem('nx_threads', JSON.stringify(threads)); return { success: true, votes: t.votes }; }
    }
    if (replyId) {
      const replies = this.getReplies();
      const r = replies.find(x => x.id === replyId);
      if (r) { r.votes += value; localStorage.setItem('nx_replies', JSON.stringify(replies)); return { success: true, votes: r.votes }; }
    }
    return { success: true, votes: 0 };
  },

  hasVoted(userId, threadId, replyId) {
    return this.getVotes().some(v => v.user_id === userId && v.thread_id === (threadId||null) && v.reply_id === (replyId||null));
  },

  // ---- DELETE ----
  deleteThread(id) {
    const user = this.getCurrentUser();
    const threads = this.getThreads();
    const t = threads.find(x => x.id === id);
    if (!t || !user || t.author_id !== user.id) return { success: false };
    localStorage.setItem('nx_threads', JSON.stringify(threads.filter(x => x.id !== id)));
    localStorage.setItem('nx_replies', JSON.stringify(this.getReplies().filter(r => r.thread_id !== id)));
    return { success: true };
  },

  deleteReply(id) {
    const user = this.getCurrentUser();
    const replies = this.getReplies();
    const r = replies.find(x => x.id === id);
    if (!r || !user || r.author_id !== user.id) return { success: false };
    localStorage.setItem('nx_replies', JSON.stringify(replies.filter(x => x.id !== id)));
    return { success: true };
  },

  // ---- VIEW ----
  incrementView(threadId) {
    const threads = this.getThreads();
    const t = threads.find(x => x.id === threadId);
    if (t) { t.views++; localStorage.setItem('nx_threads', JSON.stringify(threads)); }
  },

  // ---- SEARCH ----
  search(query) {
    const q = query.toLowerCase();
    return this.getThreadsWithAuthor().filter(t =>
      t.title.toLowerCase().includes(q) || t.body.toLowerCase().includes(q)
    ).slice(0, 6);
  },

  // ---- CONTACT ----
  submitContact(data) {
    const contacts = JSON.parse(localStorage.getItem('nx_contacts') || '[]');
    contacts.push({ ...data, created_at: new Date().toISOString() });
    localStorage.setItem('nx_contacts', JSON.stringify(contacts));
    return { success: true };
  }
};

// Initialize on load
NX.init();
