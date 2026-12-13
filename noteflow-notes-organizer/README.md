# NoteFlow — Class Notes Organizer

A lightweight, full-stack academic workspace built with **PHP 8+**, **SQLite (PDO)**, **HTML5**, **Modular CSS3**, and **Vanilla JavaScript** so university students can organize lecture notes by course subject, classify entries with academic tags, and retrieve study materials in seconds.
---

## Key Features
- Authentication & Sessions: Account registration (signup.php), login (login.php), and logout (logout.php) using password_hash(), password_verify(), and session guards (includes/auth.php).
- Subject Management: Create and delete university subjects paired with course codes (e.g., CSE-301: Web Programming) and filter notes by subject.
- Full Note CRUD, Search, Pagination, CSV & Ajax Delete: Create notes, search by keyword/tag, paginate results (6 notes per page), edit existing notes (edit_note.php), export notes to CSV (export_notes.php), and delete notes asynchronously via Fetch/Ajax (api/delete_note.php) with a loading spinner.
- Validated Notes File Uploads: Attach study files (PDF, DOC, DOCX, TXT, PNG, JPG up to 5 MB) via includes/upload_helper.php with client-side and server-side extension, MIME type, and file size validation plus automatic file cleanup.
- Per-User Dark Mode: Save dark/light mode per user in SQLite (users.dark_mode) via toggle_theme.php and includes/header.php.
- About Page & HTTP 206 Video Walkthrough: Includes about.html styled to match the application with an embedded HTML5 video player streamed through video.php using HTTP 206 byte ranges for smooth seeking.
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
- **[Software Requirements Specification](docs/NoteFlow_SRS.docx)** — Functional and non-functional requirements document.
