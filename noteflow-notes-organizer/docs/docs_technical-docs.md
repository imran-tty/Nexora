# Technical Documentation: NoteFlow

## 1. System Architecture Overview
NoteFlow follows a classic three-tier web architecture built for lightweight portability:
* **Presentation Layer (Frontend):** Semantic HTML5, modular CSS3 (`styles.css` importing `base.css`, `layout.css`, `components.css`, and `responsive.css`), and vanilla JavaScript (`assets/js/main.js`) for client-side form validation and delete confirmations.
* **Application Layer (Backend):** Procedural/modular PHP 8+ using PHP Data Objects (PDO) for database abstraction and `$_SESSION` superglobals for user authentication and route protection (`includes/auth.php`).
* **Data Layer (Database):** Embedded relational **SQLite 3** (`database/notes_app.sqlite`), automatically initialized from `sql/schema.sql` upon first connection. (The SQL syntax is also compatible with MySQL/MariaDB.)

---

## 2. Database Schema & Entity-Relationship (ER) Diagram

### Entity-Relationship Diagram (ASCII / dbdiagram.io Structure)
```text
+-----------------------+       1:N       +-----------------------+
|         users         |---------------->|       subjects        |
+-----------------------+                 +-----------------------+
| PK id (INTEGER)       |                 | PK id (INTEGER)       |
|    full_name (VARCHAR)|                 | FK user_id (INTEGER)  |
|    email (VARCHAR, UQ)|                 |    name (VARCHAR)     |
|    password_hash      |                 |    course_code        |
|    role (VARCHAR)     |                 |    created_at         |
|    bio (TEXT)         |                 +-----------------------+
|    created_at         |                             |
+-----------------------+                             | 1:N
            |                                         v
            |             1:N             +-----------------------+
            +---------------------------->|         notes         |
                                          +-----------------------+
                                          | PK id (INTEGER)       |
                                          | FK user_id (INTEGER)  |
                                          | FK subject_id (INT)   |
                                          |    title (VARCHAR)    |
                                          |    tag (VARCHAR)      |
                                          |    content (TEXT)     |
                                          |    updated_at         |
                                          +-----------------------+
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

## 3. Security & Authorization Implementation
* **Password Hashing:** Plain-text passwords are never stored. `signup.php` and `settings.php` use `password_hash($password, PASSWORD_DEFAULT)`, and `login.php` verifies via `password_verify()`.
* **SQL Injection Prevention:** Every database query uses PDO prepared statements (`$pdo->prepare(...)` with `?` parameter binding).
* **Cross-Site Scripting (XSS) Protection:** All user-generated output rendered in HTML is escaped via `htmlspecialchars()`.
* **Row-Level Authorization:** All `SELECT`, `UPDATE`, and `DELETE` queries on `subjects` and `notes` enforce `WHERE user_id = ?` using `$_SESSION['user_id']` so users cannot access or alter another student's records.

---

## 4. Step-by-Step Setup & Installation Guide
### Option A: Running via VS Code Built-in PHP Server (Recommended — Zero Config)
1. Ensure PHP 8.0+ (with `pdo_sqlite` enabled) is installed on your machine.
2. Open the `noteflow-project` folder in **Visual Studio Code**.
3. Open the integrated terminal (`Ctrl + ~` or **Terminal → New Terminal**).
4. Start the local PHP development server:
   ```bash
   php -S localhost:8000
   ```
   *(Windows XAMPP fallback if `php` is not in PATH: `C:\xampp\php\php.exe -S localhost:8000`)*
5. Open your web browser and navigate to `http://localhost:8000`.
6. `config/database.php` automatically creates `database/notes_app.sqlite` and executes `sql/schema.sql`.
