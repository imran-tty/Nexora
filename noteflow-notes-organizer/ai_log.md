# AI Collaboration & Learning Log (`ai_log.md`)

## Project Chosen
**NoteFlow — Class Notes Organizer** (Option #5 from the Web Application Final Project Guidelines).

## How AI Was Used
1. **Architecture & Database Planning:** Designed a 3-table relational schema (`users`, `subjects`, `notes`) and configured PDO with SQLite so the application runs natively inside VS Code without requiring XAMPP's MySQL service.
2. **Modular CSS System:** Structured styling into 4 separate CSS files (`base.css`, `layout.css`, `components.css`, `responsive.css`) imported into `assets/css/styles.css`, matching the color palette of the custom SVG logo (`#4F46E5` Indigo, `#1E293B` Navy, `#10B981` Emerald).
3. **Backend PHP & Security:** Implemented `password_hash()` / `password_verify()` for authentication and PDO prepared statements (`$pdo->prepare()`) for all Create, Read, Update, and Delete (CRUD) operations.

## What I changed
