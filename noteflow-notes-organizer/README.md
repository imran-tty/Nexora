# NoteFlow — Class Notes Organizer

A lightweight, full-stack academic workspace built with **PHP 8+**, **SQLite (PDO)**, **HTML5**, **Modular CSS3**, and **Vanilla JavaScript** so university students can organize lecture notes by course subject, classify entries with academic tags, and retrieve study materials in seconds.

---

## Key Features
- **Secure Authentication & Session Control:** Account registration (`signup.php`), login (`login.php`), and logout (`logout.php`) using `password_hash()`, `password_verify()`, and session-protected routes (`includes/auth.php`).
- **Course & Subject Management:** Create and delete university subjects paired with course codes (e.g., `CSE-301: Web Programming`).
- **Full Note CRUD Operations:** Create notes, filter by subject or search keyword/tag, edit existing notes (`edit_note.php`), and delete outdated notes with confirmation dialogs.
- **Academic Topic Tagging:** Categorize notes under `Lecture`, `Lab`, `Exam Prep`, or `Assignment`.
- **Database Inspector & Study Tasks:** Includes a 4-table relational schema (`users`, `subjects`, `notes`, `study_tasks`) and a built-in `db_viewer.php` table inspector.
- **Video Walkthrough & About Page:** Hand-coded `about.html` page with an embedded HTML5 `<video>` player backed by HTTP 206 byte-range streaming (`video.php`).
- **Responsive Modular UI:** Cohesive brand palette derived from `assets/images/logo.svg` (`#4F46E5` Indigo, `#1E293B` Navy, `#10B981` Emerald) split across `base.css`, `layout.css`, `components.css`, and `responsive.css`.

---

## How NoteFlow Compares to Existing Platforms

| Platform | Type | Key Strength | Limitation for Quick Academic Use | How NoteFlow Differs |
| :--- | :--- | :--- | :--- | :--- |
| **Notion** | Similar (Notes & Wiki) | Nested pages and customizable blocks | Steep setup curve during live lectures | Zero-configuration course-and-tag structure ready immediately |
| **Microsoft OneNote** | Similar (Digital Binder) | Notebook/section hierarchy | Heavy sync overhead; slower keyword/tag filtering | Fast browser-native PHP/SQLite architecture with instant SQL search |
| **Google Keep** | Dissimilar (Sticky Notes) | Fast ephemeral checklists | No course codes or structured academic hierarchy | Enforces `Course Subject` + `Topic Tag` organization |
| **Trello** | Dissimilar (Kanban Board) | Visual task status tracking | Designed for workflow status, not long-form notes | Built for structured long-form lecture notes and study retrieval |

---

## Project Structure

```text
noteflow-project/
├── Dockerfile               # Apache + PHP 8.2 + SQLite container config for Render deployment
├── index.php                # Public landing page
├── about.html               # Self-authored About page with embedded video walkthrough
├── signup.php               # Student registration with hashed passwords
├── login.php                # Session-based login authentication
├── logout.php               # Session termination
├── dashboard.php            # Main protected workspace (Subjects + Notes CRUD & Search)
├── edit_note.php            # Update existing class notes
├── profile.php              # Student profile & study goals editor
├── settings.php             # Account password management
├── db_viewer.php            # Live HTML inspector for all SQLite tables and records
├── video.php                # HTTP 206 byte-range video streamer for noteflow.mp4
├── 404.php                  # Custom 404 Not Found page
├── ai_log.md                # AI collaboration & learning reflection log
├── config/
│   └── database.php         # PDO SQLite connection & automatic schema initialization
├── includes/
│   ├── auth.php             # Session guard (requireLogin)
│   ├── header.php           # Shared sticky navbar & CSS imports
│   └── footer.php           # Shared footer & JS bundle
├── assets/
│   ├── css/
│   │   ├── styles.css       # Master stylesheet importing all 4 CSS modules
│   │   ├── base.css         # CSS variables (logo colors), resets, typography
│   │   ├── layout.css       # Containers, navbar, CSS Grid layouts, footer
│   │   ├── components.css   # Cards, buttons, forms, badges, alerts, hero
│   │   └── responsive.css   # Tablet and mobile breakpoints
│   ├── js/
│   │   └── main.js          # Client-side form validation & delete confirmation prompts
│   ├── images/
│   │   └── logo.svg         # Custom NoteFlow vector brand logo
│   └── videos/
│       └── noteflow.mp4     # Walkthrough video file
├── sql/
│   └── schema.sql           # 4-table DDL schema + pre-loaded sample data
├── database/
│   └── notes_app.sqlite     # Auto-generated SQLite database file
└── docs/
    ├── proposal.md          # Project proposal & competitive analysis
    ├── technical-docs.md    # Architecture, ER diagram, table specs & security
    └── user-guide.md        # Step-by-step user manual & FAQ
```

---

## Quick Start (Run Locally in VS Code — No XAMPP Required)

1. **Clone or extract** the `noteflow-project` folder and open it in **Visual Studio Code**.
2. Open the VS Code integrated terminal (`Ctrl + ~` or **Terminal → New Terminal**).
3. Start PHP's built-in development server:
   ```bash
   php -S localhost:8000
   ```
   *(Windows fallback if `php` is not in your system PATH: `C:\xampp\php\php.exe -S localhost:8000`)*
4. Open your browser and go to **`http://localhost:8000`**.
5. On first load, `config/database.php` automatically creates `database/notes_app.sqlite` and populates all tables from `sql/schema.sql`.

### Demo Account (Pre-Loaded Data)
- **Email:** `demo@student.edu`
- **Password:** `password`

---

## Deploying to Render (Free Tier)

1. Push the `noteflow-project` repository (including the root `Dockerfile`) to **GitHub**.
2. On [Render](https://render.com), select **New + → Web Service** and connect your GitHub repository.
3. Render automatically detects `Dockerfile` (PHP 8.2 + Apache + `pdo_sqlite`). Choose the **Free** plan and click **Deploy Web Service**.

---

## Documentation
- **[Project Proposal](docs/proposal.md)** — Problem statement, target audience, and similar/dissimilar platform comparison.
- **[Technical Documentation](docs/technical-docs.md)** — System architecture, Entity-Relationship (ER) diagram, table specifications, and security model.
- **[User Guide](docs/user-guide.md)** — Page-by-page instructions and FAQ.
- **[AI Collaboration Log](ai_log.md)** — Summary of AI-assisted planning and verified learning milestones.
