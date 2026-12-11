# User Guide: NoteFlow — Class Notes Organizer

Welcome to **NoteFlow**, your personal web workspace for organizing university subjects, lecture notes, and exam prep materials.

---

## 1. Page-by-Page Walkthrough

### A. Home Page (`index.php`)
* **Purpose:** Introduces NoteFlow's core features (Subject Grouping, Fast Tagging & Search, and Private Account Storage).
* **Actions:** Click **Create Your Free Account** to register, **Log In** if you already have an account, or **Go to My Dashboard** if you are already signed in.

### B. Sign Up (`signup.php`) & Log In (`login.php`)
* **Creating an Account:** Enter your **Full Name**, **Email Address**, and a **Password** (minimum 6 characters). Upon signing up, NoteFlow automatically creates a starter subject (`General Study — GEN-101`) so you can begin writing notes immediately.
* **Logging In:** Enter your registered email and password to start a secure session and enter your Dashboard.

### C. Dashboard (`dashboard.php`) — Main Workspace
The Dashboard is split into two main panels:
1. **Left Sidebar (My Subjects):**
   * View all your courses and click any subject name to filter your notes list to that course only.
   * Click **All Subjects** at the top of the list to view notes across all courses.
   * Use the **+ Add New Subject** form at the bottom of the sidebar to add a new course (e.g., *Database Systems*, `CSE-205`).
   * Click the red **`×`** next to a subject to delete that subject and its associated notes.
2. **Main Area (Write & Manage Notes):**
   * **Top Search Bar:** Type any keyword, title phrase, or tag (e.g., `Exam Prep` or `PDO`) and click **Search** to filter your notes. Click **Reset** to clear active filters.
   * **Write a New Class Note Form:** Select a **Subject**, choose a **Topic Tag** (`Lecture`, `Lab`, `Exam Prep`, or `Assignment`), enter a **Note Title** and **Note Content**, and click **Save Note**.
   * **Saved Notes Grid:** Each note card displays its subject badge, topic tag badge, title, content, and last-updated timestamp. Click **Edit** to modify the note or **Delete** to remove it.

### D. Edit Note Page (`edit_note.php`)
* **Purpose:** Update an existing note's subject, topic tag, title, or body content.
* **Actions:** Make your edits and click **Save Changes** to return to the Dashboard, or click **Cancel** to discard changes.

### E. Profile Page (`profile.php`)
* **Purpose:** View your account registration date and update your personal details.
* **Actions:** Edit your **Full Name** or **Major / Study Goals** bio and click **Update Profile**. (Your login email is displayed as read-only.)

### F. Settings Page (`settings.php`)
* **Purpose:** Maintain account security by updating your password.
* **Actions:** Enter your **Current Password** and a **New Password** (at least 6 characters), then click **Change Password**.

---

## 2. Frequently Asked Questions (FAQ)

**Q: Where is my data saved?**  
A: All accounts, subjects, and notes are stored locally inside `database/notes_app.sqlite` on the server, linked exclusively to your logged-in user account.

**Q: Can other students see my notes?**  
A: No. Every page checks your active login session (`includes/auth.php`), and database queries filter strictly by your unique `user_id`.

**Q: What happens if I delete a subject?**  
A: Deleting a subject removes that course folder and automatically deletes all notes filed under that subject. A confirmation prompt will appear first to prevent accidental deletion.

**Q: Can I use NoteFlow on my phone or tablet?**  
A: Yes. NoteFlow uses responsive CSS breakpoints (`responsive.css`) that automatically stack the sidebar and note cards into a single-column layout on smaller screens.
