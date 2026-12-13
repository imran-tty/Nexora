# User Guide: NoteFlow — Class Notes Organizer

Welcome to **NoteFlow**, your personal web workspace for organizing university subjects, lecture notes, study files, and exam prep materials.

---

## 1. Page-by-Page Walkthrough

### A. Home Page (`index.php`)
- **Purpose:** Introduces NoteFlow's core features (**Subject Grouping**, **Fast Tagging & Search**, and **Private Account Storage**).
- **Actions:** Click **Create Your Free Account** to register, **Log In** if you already have an account, or **Go to My Dashboard** if you are already signed in.

### B. About & Video Walkthrough Page (`about.html`)
- **Purpose:** Explains NoteFlow's purpose and architecture in a layout styled to match the rest of the website.
- **Actions:** Watch or scrub to any timestamp in the embedded `noteflow.mp4` walkthrough video player, or use the navigation links to sign up or open your dashboard.

### C. Sign Up (`signup.php`) & Log In (`login.php`)
- **Creating an Account:** Enter your **Full Name**, **Email Address**, and a **Password** (minimum 6 characters). Upon signing up, NoteFlow automatically creates a starter subject (`General Study — GEN-101`) so you can begin writing notes immediately.
- **Logging In:** Enter your registered email and password (or use the demo account `demo@student.edu` / `password`) to start a secure session and enter your Dashboard.

### D. Dashboard (`dashboard.php`) — Main Workspace
- **1. Left Sidebar (My Subjects):**
  - View all your courses and click any subject name to filter your notes list to that course only, or click **All Subjects** at the top to view everything.
  - Use the **+ Add New Subject** form at the bottom of the sidebar to add a new course (e.g., `Database Systems`, `CSE-205`).
  - Click the red **×** next to a subject to delete that course and its associated notes and attachments.
- **2. Main Area (Write & Manage Notes):**
  - **Top Search Bar & CSV Export:** Type any keyword, title phrase, or tag (e.g., `Exam Prep` or `PDO`) and click **Search** to filter notes, click **Reset** to clear active filters, or click **Export CSV** to download your saved (or filtered) notes as a `.csv` spreadsheet.
  - **Write a New Class Note Form:** Select a **Subject**, choose a **Topic Tag** (`Lecture`, `Lab`, `Exam Prep`, or `Assignment`), enter a **Note Title** and **Note Content**, optionally attach a study file (`PDF`, `DOC`, `DOCX`, `TXT`, `PNG`, `JPG` up to 5 MB), and click **Save Note**.
  - **Saved Notes Grid & Pagination:** Each card shows its subject badge, topic tag badge, title, content, attachment link (if uploaded), and last-updated timestamp, paginated at **6 notes per page**. Click **Edit** to modify a note, or click **Delete** to remove it asynchronously via `fetch()` (`api/delete_note.php`) with a loading spinner without reloading the page.

### E. Edit Note Page (`edit_note.php`)
- **Purpose:** Update an existing note's subject, topic tag, title, body content, or study attachment.
- **Actions:** Modify your fields, view or replace the current file attachment, or check **Remove file** to delete it, then click **Update Note** to save or **Cancel** to discard changes.

### F. Profile (`profile.php`) & Settings (`settings.php`)
- **Profile Page:** View your account registration date and read-only login email, edit your **Full Name** or **Major / Study Goals** bio, and click **Update Profile**.
- **Settings Page:** Maintain account security by entering your **Current Password** and a **New Password** (minimum 6 characters), then click **Change Password**.
- **Per-User Dark Mode:** Click the **Dark** / **Light** toggle button in the top navigation bar on any logged-in page to switch themes—your choice is saved directly to your user account in SQLite.

### G. Custom 404 Page (`404.php`)
- **Purpose:** Displays a clean "Page Not Found" message if you visit an invalid URL, with a button to return safely to the Home page or Dashboard.

---

## 2. Frequently Asked Questions (FAQ)

**Q: Where is my data and uploaded files saved?**  
A: All accounts, subjects, and notes are stored locally inside `database/notes_app.sqlite`, while uploaded note attachments are stored safely in `uploads/notes/`, linked exclusively to your logged-in user account.

**Q: Can other students see my notes or files?**  
A: No. Every protected page checks your active login session (`includes/auth.php`), and all database queries and Ajax endpoints filter strictly by your unique `user_id`.

**Q: What happens if I delete a subject or a note with an attachment?**  
A: Deleting a subject removes that course folder along with all notes and attached files filed under it. Deleting a single note removes both the database record and its physical file on disk after a confirmation prompt.

**Q: Can I use NoteFlow on my phone or tablet?**  
A: Yes. NoteFlow combines Bootstrap 5 and responsive CSS breakpoints (`responsive.css`) to automatically stack the navigation bar, sidebar, and note cards into a single-column layout on smaller screens.
