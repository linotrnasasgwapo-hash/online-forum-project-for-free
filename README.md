# ⬡ NexTalk — Premium Student Forum Platform

NexTalk is a high-performance, student-built forum platform designed for academic communities. It provides a sleek, modern space for students to connect, discuss topics, share resources, and grow together. Built with a focus on speed, aesthetics, and user experience using **PHP**, **MySQL**, and **Vanilla CSS/JS**.

---

## 📸 Features at a Glance

| Feature | Description |
|---|---|
| 💬 **Thread Discussions** | Create, view, and participate in discussion threads across various categories. |
| 🗳️ **Voting System** | Upvote or downvote threads and replies to highlight the best content. |
| 📂 **Categorized Topics** | Organized discussions for Tech, Academics, Gaming, Campus Life, and more. |
| 🔍 **Real-Time Search** | Instantly find threads, topics, and categories with a live search interface. |
| 👤 **User Profiles** | Personal profiles with bios, registration history, and user-specific stats. |
| 📈 **Forum Stats** | Live tracking of total threads, replies, and members on the platform. |
| 🎨 **Glassmorphism UI** | Premium dark-themed design with frosted-glass effects and smooth animations. |
| 📱 **Fully Responsive** | Optimized for desktop, tablet, and mobile with a custom hamburger menu. |
| ✉️ **Contact System** | Integrated contact form for users to reach out to the development team. |

---

## 🛠️ Tech Stack

| Layer | Technology |
|---|---|
| **Backend** | PHP 7.4+ (PDO for secure database interactions) |
| **Database** | MySQL / MariaDB |
| **Frontend** | HTML5, Vanilla CSS (CSS Variables, Flexbox/Grid), Vanilla JavaScript |
| **Typography** | [Space Grotesk](https://fonts.google.com/specimen/Space+Grotesk) & [Syne](https://fonts.google.com/specimen/Syne) (Google Fonts) |
| **Icons** | [Font Awesome 6.5](https://fontawesome.com/) |
| **Server** | XAMPP (Apache + MySQL) |

---

## 📁 Project Structure

```
forum/
├── api/                        # Backend API endpoints (JSON-based)
│   ├── auth.php                # Login, Register, Logout & Session management
│   ├── threads.php             # Thread CRUD operations & listing
│   ├── replies.php             # Reply CRUD operations
│   ├── votes.php               # Voting logic for threads/replies
│   ├── stats.php               # Forum-wide statistics
│   ├── views.php               # View count tracking
│   └── contacts.php            # Contact form submission handler
│
├── assets/
│   ├── css/
│   │   └── style.css           # Main stylesheet (Glassmorphism design)
│   ├── js/
│   │   ├── auth.js             # Authentication & UI state logic
│   │   └── main.js             # Core forum functionality, AJAX, & animations
│
├── database/
│   ├── nextalk.sql             # Main database schema & seed data
│   └── nextalk_fix.sql         # Database structure updates/fixes
│
├── includes/
│   ├── config.php              # Database connection & global constants
│   └── functions.php           # Core utility functions & DB helpers
│
├── pages/                      # Customer-facing views
│   ├── thread.php              # Single thread view & reply system
│   ├── category.php            # Category-wise thread listing
│   ├── create-post.php         # Thread creation page (Auth required)
│   ├── profile.php             # User profile dashboard
│   ├── about.php               # Platform info & Team credits
│   └── contact.php             # Contact support page
│
├── netlify-deploy/             # Static export for Netlify deployment
├── index.php                   # Homepage (Digital Hub)
└── README.md                   # ← You are here
```

---

## 🚀 Getting Started

### Prerequisites

- [XAMPP](https://www.apachefriends.org/) (Apache + MySQL + PHP)
- PHP **7.4** or higher
- MySQL **5.7+**

### Installation

1. **Clone or copy the project** into your XAMPP `htdocs` directory:
   ```bash
   C:\xampp\htdocs\forum\
   ```

2. **Start XAMPP** — Ensure both **Apache** and **MySQL** are running.

3. **Setup the Database**:
   - Open [phpMyAdmin](http://localhost/phpmyadmin).
   - Create a new database named `nextalk`.
   - Import the file `database/nextalk.sql`.

4. **Verify Configuration**:
   - Open `includes/config.php`.
   - Ensure `DB_NAME`, `DB_USER`, and `DB_PASS` match your local setup.
   - Default `BASE_URL` is set to `/forum`.

5. **Access the Forum**:
   - Open `http://localhost/forum/` in your browser.

---

## 🔑 Sample Accounts

The database comes pre-seeded with student accounts for testing. All accounts share the same password:

| User | Username | Password |
|---|---|---|
| **Jojea Angela** | `jojea_angela` | `pass123` |
| **Shana Joy** | `shana_joy` | `pass123` |
| **Krish Irrele** | `krish_irrele` | `pass123` |
| **Christian Mark**| `christian_mark` | `pass123` |
| **Keziah Nyxe** | `keziah_nyxe` | `pass123` |

---

## 🗄️ Database Schema

The system relies on 6 interconnected tables:

- **`users`**: Account details and profile information.
- **`categories`**: Discussion boards (Tech, Academics, Gaming, etc.).
- **`threads`**: Main discussion posts linked to users and categories.
- **`replies`**: Comments on threads linked to users.
- **`votes`**: Tracks unique upvotes/downvotes to prevent duplication.
- **`contacts`**: Stores feedback and support inquiries.

---

## 🛡️ Security & Performance

- **Prepared Statements**: All database interactions use PDO prepared statements to eliminate SQL Injection risks.
- **Password Hashing**: User passwords are secured using the industry-standard `bcrypt` algorithm.
- **Sanitized Output**: Built-in `sanitize()` helpers protect against Cross-Site Scripting (XSS).
- **Session Auth**: Secure PHP sessions handle user state without exposing sensitive data in the frontend.
- **Optimized Assets**: Modular CSS and minified logic ensuring fast load times.

---

## 👥 Meet the Team

NexTalk was developed as a Performance Task by:

- **Tajanlangit, Jojea Angela**
- **Tianga, Krish Irrele**
- **Matillano, Shana Joy**
- **Luna, Christian Mark**
- **Rubin, Keziah Nyxe**

---

<p align="center">
  <strong>⬡ NexTalk</strong> — Empowering academic communities through technology.
</p>
