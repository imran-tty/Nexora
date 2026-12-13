# Technical Documentation: NoteFlow

## 1. System Architecture Overview
NoteFlow follows a classic three-tier web architecture built for lightweight portability:
* **Presentation Layer (Frontend):** HTML5 (`about.html` and PHP-rendered views), Bootstrap 5 CSS, custom modular CSS (`assets/css/styles.css` importing `base.css`, `layout.css`, `components.css`, and `responsive.css`), and Vanilla JavaScript (`assets/js/main.js`).
* **Application Layer (Backend):** PHP 8+ with `$_SESSION` authentication, `password_hash()` / `password_verify()`, and PDO (`pdo_sqlite`) prepared statements.
* **Data Layer (Database):** mbedded SQLite database (`database/notes_app.sqlite`) initialized from `sql/schema.sql`, plus `uploads/notes/` for validated note attachments and `assets/videos/noteflow.mp4` streamed through `video.php`.
---

## 2. Database Schema & Entity-Relationship (ER) Diagram
```text
+--------------------+         1 : N         +--------------------+
|       users        |-------------------->|      subjects      |
+--------------------+                     +--------------------+
| PK id              |                     | PK id              |
|    full_name       |                     | FK user_id         |
|    email           |                     |    name            |
|    password_hash   |                     |    course_code     |
|    role            |                     |    created_at      |
|    bio             |                     +--------------------+
|    dark_mode       |                        |            |
|    created_at      |                        | 1 : N      | 1 : N
+--------------------+                        v            v
          |                     +--------------------+  +--------------------+
          |         1 : N         |       notes        |  |    study_tasks     |
          +-------------------->|                    |  |                    |
          |                     +--------------------+  +--------------------+
          |                     | PK id              |  | PK id              |
          |         1 : N         | FK user_id         |  | FK user_id         |
          +-------------------->| FK subject_id      |  | FK subject_id      |
                                |    title           |  |    task_title      |
                                |    tag             |  |    due_date        |
                                |    content         |  |    is_completed    |
                                |    attachment_path |  +--------------------+
                                |    updated_at      |
                                +--------------------+


```

### Table Specifications

#### Table 1: `users`
Stores registered student accounts and hashed credentials.
| Column | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INTEGER` | `PRIMARY KEY AUTOINCREMENT` | Unique user identifier |
| `full_name` | `VARCHAR(100)` | `NOT NULL` | Student's display name |
| `email` | `VARCHAR(150)` | `NOT NULL UNIQUE` | Login email address |
| `password_hash` | `VARCHAR(255)` | `NOT NULL` | Bcrypt/Argon2 hash via `password_hash()` |
| `role` | `VARCHAR(20)` | `DEFAULT 'student'` | Account role identifier |
| `bio` | `TEXT` | `DEFAULT ''` | Student major or study goals |
| `created_at` | `DATETIME` | `DEFAULT CURRENT_TIMESTAMP` | Account creation timestamp |

#### Table 2: `subjects`
Stores course folders belonging to a specific user.
| Column | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INTEGER` | `PRIMARY KEY AUTOINCREMENT` | Unique subject identifier |
| `user_id` | `INTEGER` | `NOT NULL, FOREIGN KEY -> users(id) ON DELETE CASCADE` | Owner of the subject |
| `name` | `VARCHAR(100)` | `NOT NULL` | Course title (e.g., Web Programming) |
| `course_code` | `VARCHAR(30)` | `DEFAULT ''` | Optional university code (e.g., CSE-301) |
| `created_at` | `DATETIME` | `DEFAULT CURRENT_TIMESTAMP` | Creation timestamp |

#### Table 3: `notes`
Stores individual lecture/lab notes linked to both a user and a subject.
| Column | Data Type | Constraints | Description |
| :--- | :--- | :--- | :--- |
| `id` | `INTEGER` | `PRIMARY KEY AUTOINCREMENT` | Unique note identifier |
| `user_id` | `INTEGER` | `NOT NULL, FOREIGN KEY -> users(id) ON DELETE CASCADE` | Owner of the note |
| `subject_id` | `INTEGER` | `NOT NULL, FOREIGN KEY -> subjects(id) ON DELETE CASCADE` | Associated course subject |
| `title` | `VARCHAR(200)` | `NOT NULL` | Headline of the note |
| `tag` | `VARCHAR(50)` | `DEFAULT 'Lecture'` | Category (`Lecture`, `Lab`, `Exam Prep`, `Assignment`) |
| `content` | `TEXT` | `NOT NULL` | Full body text of the note |
| `updated_at` | `DATETIME` | `DEFAULT CURRENT_TIMESTAMP` | Last modified timestamp |


---

## 3. Setup Steps (Run Locally Without XAMPP)
* Open the project folder in VS Code (or your code editor).
* Open the terminal and start PHP's built-in server:

Bash
php -S localhost:8000
* Open http://localhost:8000 in your browser. On first run, config/database.php creates database/notes_app.sqlite and loads sql/schema.sql automatically (and ensures attachment_path and dark_mode columns are present).
* Log in with the demo account (demo@student.edu / password) or create a new account on signup.php.

## 4. Key Security & Feature Implementation Details
* Prepared Statements: Queries use $pdo->prepare(...) with ? placeholders and pass values to $stmt->execute([...]), keeping user input out of raw SQL strings.
* Password Hashing: signup.php hashes passwords with password_hash($password, PASSWORD_DEFAULT), and login.php / settings.php verify them with password_verify(...).
* Upload Validation: includes/upload_helper.php checks file upload errors, enforces a 5 MB size cap, verifies both file extension and MIME type (finfo_file), generates a random filename in uploads/notes/, and removes files with unlink() when notes or subjects are deleted.
* Ajax & Video Streaming: api/delete_note.php handles fetch() note deletion with ownership checks and returns JSON; video.php handles HTTP Range requests with 206 Partial Content so users can scrub noteflow.mp4 in about.html.

  
