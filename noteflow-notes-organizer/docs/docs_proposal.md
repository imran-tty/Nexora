# Project Proposal: NoteFlow — Academic Class Notes Organizer

## 1. Executive Summary & Problem Statement
University students frequently capture lecture insights across fragmented media—loose notebooks, unindexed local text files, and disorganized cloud folders. During midterms and finals, locating specific definitions, lab procedures, or exam hints across multiple courses becomes time-consuming and error-prone. **NoteFlow** solves this problem by providing a centralized, web-based academic workspace where students organize lecture notes by course subject, classify entries with academic tags, and retrieve information instantaneously.

## 2. Target Audience
* **Undergraduate and Graduate Students:** Managing 4–6 concurrent courses per semester who need structured, searchable lecture and lab documentation.
* **Teaching Assistants & Study Group Leads:** Organizing review summaries and topic breakdowns per course code.

## 3. Competitive Analysis (Similar & Dissimilar Platforms)
To design an optimal student workflow, existing note-taking and productivity platforms were analyzed:

| Platform | Category | Strengths | Limitations for This Use Case | How NoteFlow Differs |
| :--- | :--- | :--- | :--- | :--- |
| **Notion** (Similar: Workspace/Notes) | All-in-one workspace & wiki | Highly customizable blocks, nested pages, databases | Steep learning curve; complex setup distracts from fast note-taking during live lectures | Zero-configuration course-and-tag structure tailored specifically to university subjects |
| **Microsoft OneNote** (Similar: Digital Notebook) | Freeform digital binder | Notebook/section hierarchy, rich formatting | Heavy desktop/cloud sync overhead; weaker lightweight web-only keyword/tag filtering | Fast, browser-native PHP/SQLite architecture with instant SQL keyword & tag search |
| **Google Keep** (Dissimilar: Quick Sticky Notes) | Ephemeral capture & checklists | Fast loading, color-coded cards | Lacks deep academic hierarchy (no dedicated course codes or formal subject grouping) | Enforces structured `Course Subject` + `Topic Tag` (`Lecture`, `Lab`, `Exam Prep`, `Assignment`) organization |
| **Trello** (Dissimilar: Kanban Task Board) | Visual project & task management | Great for tracking task status (`To Do`, `Done`) | Built for workflow status rather than storing long-form lecture notes and study material | Built specifically for long-form educational content storage, editing, and study retrieval |

## 4. Core Features & Scope
1. **User Authentication & Session Security:** Account registration (`signup.php`), login (`login.php`), and logout (`logout.php`) backed by `password_hash()` and session-protected routes.
2. **Subject & Course Management:** Create and manage subjects paired with university course codes (e.g., `CSE-301: Web Programming`).
3. **Full Note CRUD Operations:** Create new notes, read/filter notes by subject or search keyword, update existing notes (`edit_note.php`), and delete outdated notes with confirmation prompts.
4. **Topic Tagging System:** Categorize every note under `Lecture`, `Lab`, `Exam Prep`, or `Assignment`.
5. **Profile & Account Settings:** Update student profile details (`profile.php`) and securely rotate account passwords (`settings.php`).
6. **Responsive Modular UI:** Clean interface styled with modular CSS (`base.css`, `layout.css`, `components.css`, `responsive.css`) derived from NoteFlow's brand identity (`#4F46E5` Indigo, `#1E293B` Navy, `#10B981` Emerald).

## 5. Why This Project Is Valuable
NoteFlow bridges the gap between overly complex enterprise wikis (like Notion) and overly simple sticky-note apps (like Google Keep). Technically, it demonstrates full-stack software engineering—combining relational database design, prepared SQL statements against SQL injection, session-based access control, and zero-dependency SQLite deployment.
