# TaskFlow (by NoteFlow) — Daily Task & Todo Manager
### Project Overview & Software Requirements Specification (SRS)

[![Parent Brand](https://img.shields.io/badge/Parent_Company-NoteFlow-4F46E5?style=flat-square)](https://github.com/imran-tty/Nexora/tree/main/noteflow-notes-organizer)
[![Child Product](https://img.shields.io/badge/Child_App-TaskFlow-10B981?style=flat-square)](https://github.com/imran-tty/Nexora/tree/main/taskflow-todo-app)
[![Stack](https://img.shields.io/badge/Tech_Stack-HTML5_%7C_Modular_CSS3_%7C_Vanilla_JS-1E293B?style=flat-square)](#2-system-architecture)

## Table of Contents

1. [Introduction & Product Positioning](#1-introduction--product-positioning)
   - [Purpose & Scope](#11-purpose--scope)
   - [Brand & UI/UX Consistency with NoteFlow](#12-brand--uiux-consistency-with-noteflow)
   - [Live Link](#13-live-link-httpstaskflow-by-noteflownetlifyapp)
2. [System Architecture](#2-system-architecture)
3. [End-to-End Application Workflow & Flowchart](#3-end-to-end-application-workflow--flowchart)
4. [Decision Tree (Yes / No Flow)](#4-decision-tree-yes--no-flow)
5. [Core Algorithms](#5-core-algorithms)
   - [Multi-Criteria Task Filtering & Rendering (`renderTasks`)](#algorithm-1-multi-criteria-task-filtering--rendering-rendertasks)
   - [XSS-Safe HTML Escaping (`escapeHtml`)](#algorithm-2-xss-safe-html-escaping-escapehtml)
6. [Comparative Analysis (Similar vs. Dissimilar Systems)](#6-comparative-analysis-similar-vs-dissimilar-systems)
7. [Features List & Software Requirements Specification (SRS)](#7-features-list--software-requirements-specification-srs)
   - [Key Features List](#71-key-features-list)
   - [Functional Requirements (FR)](#72-functional-requirements-fr)
   - [Non-Functional Requirements (NFR)](#73-non-functional-requirements-nfr)
8. [Application Screenshots & Capture Guide](#8-application-screenshots--capture-guide)
   - [Main Dashboard & Task Creation View](#81-main-dashboard--task-creation-view)
   - [Multi-Filter & Keyword Search View](#82-multi-filter--keyword-search-view)
   - [Mobile Responsive View](#83-mobile-responsive-view)
9. [Deployment & Hosting Guide](#9-deployment--hosting-guide)
   - [Directory Structure](#91-directory-structure)
   - [Run Locally in VS Code Terminal](#92-run-locally-in-vs-code-terminal)
   - [Deploy to Netlify, Vercel, or Cloudflare Pages](#93-deploy-to-netlify-vercel-or-cloudflare-pages)

---
---

## 1. Introduction & Product Positioning

### 1.1 Purpose & Scope
**TaskFlow** is a client-side web task and todo management application built as a dedicated child product under the parent brand **NoteFlow**. While **NoteFlow** serves as the parent platform for full-length lecture notes and academic documents, **TaskFlow** provides a fast, zero-backend daily execution workspace for tracking assignments, work deliverables, and personal checklists.

### 1.2 Brand & UI/UX Consistency with NoteFlow
TaskFlow strictly inherits NoteFlow's design language:
* **Color Palette:** Navy (`#1E293B`), Primary Indigo (`#4F46E5`), Accent Emerald (`#10B981`), Background Slate (`#F8FAFC`), Surface White (`#FFFFFF`), Muted Slate (`#64748B`), Border (`#E2E8F0`), and Danger Red (`#EF4444`).
* **Typography:** `'Segoe UI', Tahoma, Geneva, Verdana, sans-serif` (`16px` base size, `1.6` line height).
* **Layout Geometry:** `1140px` centered `.container` with `24px` left/right padding, sticky top navigation bar, 3-column stat/feature grids, and navy brand footer.

### 1.3 Live Link: https://taskflow-by-noteflow.netlify.app/
---

## 2. System Architecture

TaskFlow uses a **3-Layer Client-Side Single-Page Architecture** with modular CSS stylesheets and browser `LocalStorage` persistence, requiring zero server runtime for static deployment.

```text
+-----------------------------------------------------------------------+
|                     PRESENTATION LAYER (index.html)                   |
|  - Sticky Navbar (assets/images/logo.svg + Navigation Links)          |
|  - Hero Banner ("A NoteFlow Company") & Live 3-Box Stat Counters      |
|  - Task Input Form (Title, Category, Priority, Due Date)              |
|  - Multi-Criteria Filter Bar & Dynamic Task List Container            |
+-----------------------------------------------------------------------+
                  |                                   |
  User DOM Events |                                   | Rendered HTML &
  (Submit, Click, |                                   | Updated Stat Counts
   Search Input)  v                                   v
+-----------------------------------------------------------------------+
|                    STYLING LAYER (Modular CSS3)                       |
|  assets/css/styles.css                                                |
|   ├── base.css       (CSS Custom Properties, Reset, Segoe UI Font)    |
|   ├── layout.css     (1140px Container, 24px Padding, Sticky Navbar)  |
|   ├── components.css (Hero, Stat Boxes, Badges, Form, Todo Cards)     |
|   └── responsive.css (900px & 640px Mobile/Tablet Breakpoints)        |
+-----------------------------------------------------------------------+
                  |                                   |
   State Mutation |                                   | Filtered Task Array
   (CRUD & Query) |                                   | & DOM Re-render
                  v                                   v
+-----------------------------------------------------------------------+
|                 APPLICATION LOGIC LAYER (assets/js/app.js)            |
|  - In-Memory State: tasks[], currentStatusFilter,                     |
|                     currentCategoryFilter, currentSearch              |
|  - Sanitization: escapeHtml() XSS Prevention                          |
|  - Core Functions: renderTasks(), toggleTask(), editTask(),           |
|                    deleteTask(), saveTasks()                          |
+-----------------------------------------------------------------------+
                  |                                   |
  JSON.stringify  |                                   | JSON.parse
  (Write State)   v                                   v (Read State)
+-----------------------------------------------------------------------+
|                 PERSISTENCE LAYER (Browser LocalStorage)              |
|  - Storage Key: "taskflow_noteflow_tasks_v2"                          |
|  - Schema: [{ id, title, category, priority, dueDate, completed }]    |
+-----------------------------------------------------------------------+
```

---

## 3. End-to-End Application Workflow & Flowchart

```text
+-----------------------------------------------------------------------+
|                     START: User Opens index.html                      |
+-----------------------------------------------------------------------+
                  |                                   |
   DOMContentLoaded                                   | Read Storage Key
   Initialization |                                   | "taskflow_noteflow_tasks_v2"
                  v                                   v
+-----------------------------------------------------------------------+
|          Load Tasks from LocalStorage (or Default Seed Tasks)         |
+-----------------------------------------------------------------------+
                  |                                   |
   Compute Totals |                                   | Apply Default Filters
   (Total/Active) |                                   | (All Status, All Cat)
                  v                                   v
+-----------------------------------------------------------------------+
|           Render Stat Counters & Task Cards in #todo-list             |
+-----------------------------------------------------------------------+
                  |                                   |
     Await User   |                                   | User Triggers Action
     Interaction  v                                   v (Add/Toggle/Edit/Filter)
+-----------------------------------------------------------------------+
|                    Dispatch Event Handler in app.js                   |
+-----------------------------------------------------------------------+
                  |                                   |
   Mutate tasks[] |                                   | Persist Serialized JSON
   & Filter State |                                   | via saveTasks()
                  v                                   v
+-----------------------------------------------------------------------+
|            Re-Render Filtered Task List & Updated Counters            |
+-----------------------------------------------------------------------+
```

---

## 4. Decision Tree (Yes / No Flow)

The following decision tree governs task creation, filtering, editing, and storage synchronization inside `assets/js/app.js`:

```text
+-----------------------------------------------------------------------+
|               User Interacts with TaskFlow Workspace                  |
+-----------------------------------------------------------------------+
                  |                                   |
    Action Type:  |                                   | Action Type:
    Form Submit   v                                   v Filter / Task Control
+-----------------------------------+   +-------------------------------+
| Is trimmed task title non-empty?  |   | Is action "Clear Completed"?  |
+-----------------------------------+   +-------------------------------+
         |                 |                     |             |
   [NO]  |                 | [YES]         [YES] |             | [NO]
   Abort |                 | Create              | Filter      | Check
   Submitv                 v Task Object         v Completed   v Task Action
+-----------------+ +---------------+   +---------------+ +-------------+
| Keep Form Focus | | Prepend Task  |   | Keep Only     | | Toggle /    |
| (No State Edit) | | to tasks[]    |   | !completed    | | Edit/Delete |
+-----------------+ +---------------+   +---------------+ +-------------+
                           |                     |               |
                     Save  |               Save  |         Save  |
                     JSON  v               JSON  v         JSON  v
                  +-----------------------------------------------------+
                  |  Call saveTasks() -> localStorage.setItem(...)      |
                  +-----------------------------------------------------+
                                     |               |
                       Apply Status  |               | Apply Category &
                       Filter Match  v               v Search Substring
                  +-----------------------------------------------------+
                  |        Does filtered.length === 0 ?                 |
                  +-----------------------------------------------------+
                           |                                   |
                     [YES] |                                   | [NO]
                     Render|                                   | Render
                     Empty v                                   v Matching Cards
                  +-----------------------+   +-------------------------+
                  | Display Empty State   |   | Escape HTML & Render    |
                  | Message in #todo-list |   | Each Task Card + Badges |
                  +-----------------------+   +-------------------------+
                                     |               |
                        Update Total |               | Update Active &
                        Counter Box  v               v Completed Boxes
                  +-----------------------------------------------------+
                  |        END: UI Synchronized with LocalStorage       |
                  +-----------------------------------------------------+
```

---

## 5. Core Algorithms

### Algorithm 1: Multi-Criteria Task Filtering & Rendering (`renderTasks`)
```text
ALGORITHM RenderAndFilterTasks
INPUT:
  tasks                 : Array of Task objects {id, title, category, priority, dueDate, completed}
  currentStatusFilter   : String ("all" | "active" | "completed")
  currentCategoryFilter : String ("all" | "Study" | "Work" | "Personal")
  currentSearch         : String (user search query)

BEGIN
  1. completedCount <- COUNT(t IN tasks WHERE t.completed == TRUE)
  2. activeCount    <- LENGTH(tasks) - completedCount
  3. UPDATE DOM counters:
       #stat-total     <- LENGTH(tasks)
       #stat-active    <- activeCount
       #stat-completed <- completedCount

  4. INITIALIZE filtered <- []
  5. FOR EACH item IN tasks DO
       matchesStatus   <- (currentStatusFilter == "all")
                          OR (currentStatusFilter == "completed" AND item.completed == TRUE)
                          OR (currentStatusFilter == "active" AND item.completed == FALSE)
       matchesCategory <- (currentCategoryFilter == "all")
                          OR (item.category == currentCategoryFilter)
       matchesSearch   <- LOWERCASE(item.title) CONTAINS LOWERCASE(currentSearch)

       IF matchesStatus AND matchesCategory AND matchesSearch THEN
         APPEND item TO filtered
       END IF
     END FOR

  6. CLEAR #todo-list innerHTML
  7. IF LENGTH(filtered) == 0 THEN
       RENDER empty state message: "No tasks found. Add a new task above or adjust your filters."
       RETURN
     END IF

  8. FOR EACH task IN filtered DO
       safeTitle    <- EscapeHTML(task.title)
       safeCategory <- EscapeHTML(task.category)
       safePriority <- EscapeHTML(task.priority)
       badgeClass   <- GetPriorityBadgeClass(task.priority)
       APPEND sanitized <li> task card with checkbox, badges, due date, Edit & Delete buttons
     END FOR
END
```

### Algorithm 2: XSS-Safe HTML Escaping (`escapeHtml`)
```text
ALGORITHM EscapeHTML(rawString)
BEGIN
  1. CREATE detached DOM <div> element
  2. SET div.textContent <- rawString
  3. RETURN div.innerHTML
END
```

---

## 6. Comparative Analysis (Similar vs. Dissimilar Systems)

| Platform / System | Type | Primary Purpose | Persistence Model | Relation to TaskFlow |
| :--- | :--- | :--- | :--- | :--- |
| **Todoist / Microsoft To Do** | Similar | Daily task lists, due dates, priority tags, and completion tracking | Cloud account + sync | **Similar:** Shares core task creation, priority flags, due dates, and active/completed filtering. |
| **igakigongo/js-todo-app & karkeeg/TODO-Application** | Similar | Lightweight browser-based JavaScript todo lists | Client-side `LocalStorage` | **Similar:** Shares zero-backend Vanilla JS execution, status tabs, and `LocalStorage` state persistence. |
| **NoteFlow (Parent App)** | Dissimilar (Complementary) | Long-form lecture notes, file uploads, subject management, and CSV export | Server-side PHP 8+ & SQLite | **Dissimilar:** NoteFlow manages structured academic documents on a backend database, whereas TaskFlow focuses on fast client-side task execution. |
| **Jira / Trello** | Dissimilar | Multi-user enterprise agile sprints, Kanban boards, and team workflows | Cloud relational database | **Dissimilar:** Heavyweight multi-team collaboration overhead vs. TaskFlow's instant single-user daily checklist workflow. |

---

## 7. Features List & Software Requirements Specification (SRS)

### 7.1 Key Features List
* **Quick Task Creation:** Add tasks with custom titles, categories (`Study`, `Work`, `Personal`), priority levels (`High`, `Medium`, `Low`), and optional due dates.
* **Live Productivity Counters:** Real-time overview cards displaying **Total Tasks**, **Active / Pending**, and **Completed** counts.
* **Inline Task Editing & Deletion:** Edit task titles on the fly, toggle completion status with strikethrough visual feedback, delete individual tasks, or batch-clear all completed tasks.
* **Multi-Dimensional Filtering & Search:** Combine status tabs (`All`, `Active`, `Completed`), category filters (`All Categories`, `Study`, `Work`, `Personal`), and real-time keyword search.
* **Automatic LocalStorage Persistence:** Saves every state mutation automatically under `taskflow_noteflow_tasks_v2` so tasks survive browser refreshes and restarts.
* **NoteFlow Suite Brand Integration:** Consistent visual identity, logo (`assets/images/logo.svg`), sticky navigation, and responsive layout across desktop, tablet, and mobile devices.

### 7.2 Functional Requirements (FR)

| ID | Requirement Name | Description |
| :--- | :--- | :--- |
| **FR-01** | **Create Task** | The system shall allow users to submit a new task with a required title, category (`Study`, `Work`, `Personal`), priority (`High`, `Medium`, `Low`), and optional due date, prepending it to the top of the task list. |
| **FR-02** | **Toggle Completion** | The system shall allow users to mark any task as completed or active via a checkbox, updating its visual strikethrough style and recalculating dashboard counters immediately. |
| **FR-03** | **Edit Task Title** | The system shall allow users to edit an existing task's title and reject empty or whitespace-only updates. |
| **FR-04** | **Delete & Clear Tasks** | The system shall allow users to delete an individual task or remove all completed tasks simultaneously using the **Clear Completed** control. |
| **FR-05** | **Filter by Status** | The system shall filter displayed tasks dynamically by `All`, `Active`, or `Completed` status. |
| **FR-06** | **Filter by Category** | The system shall filter displayed tasks dynamically by `All Categories`, `Study`, `Work`, or `Personal`. |
| **FR-07** | **Real-Time Keyword Search** | The system shall perform case-insensitive substring matching on task titles as the user types in the search bar. |
| **FR-08** | **Client-Side Persistence** | The system shall serialize the `tasks` array to JSON and save it to `window.localStorage` after every create, update, toggle, or delete operation. |

### 7.3 Non-Functional Requirements (NFR)

| ID | Category | Specification |
| :--- | :--- | :--- |
| **NFR-01** | **Performance** | All task CRUD operations, filter switches, and keyword searches shall execute locally in `< 15 ms` with zero network latency. |
| **NFR-02** | **Security (XSS Prevention)** | User-entered strings (`title`, `category`, `priority`, `dueDate`) shall be sanitized via `escapeHtml()` before DOM injection to prevent Cross-Site Scripting (XSS). |
| **NFR-03** | **Responsive Usability** | The layout shall adapt seamlessly across desktop (`> 900px`), tablet (`641px–900px`), and mobile (`<= 640px`) viewports without horizontal overflow. |
| **NFR-04** | **Brand Consistency** | All colors, typography (`Segoe UI`), `1140px` container width, and `24px` horizontal padding shall match the parent **NoteFlow** design system. |
| **NFR-05** | **Portability & Zero-Backend Hosting** | The application shall run as static assets (`HTML5`, `CSS3`, `ES6+ JS`) deployable on Netlify, Vercel, Cloudflare Pages, or GitHub Pages without build tools. |

---

## 8. Application Screenshots & Capture Guide

Save the following 3 screenshots inside `taskflow-todo-app/assets/images/screenshots/` using these exact filenames so they render automatically in this document:

### 8.1 Main Dashboard & Task Creation View 

![TaskFlow Main Dashboard Screenshot](assets/images/screenshots/01-dashboard-overview.png)
*Figure 1: Sticky NoteFlow-consistent navbar, TaskFlow logo, hero banner, live task counters, and quick-add task bar.*

### 8.2 Multi-Filter & Keyword Search View 

![TaskFlow Filtered Tasks Screenshot](assets/images/screenshots/02-filters-and-search.png)
*Figure 2: Filtering tasks by Active/Completed status, Study/Work/Personal categories, and real-time keyword search.*

### 8.3 Mobile Responsive View 

![TaskFlow Mobile Responsive Screenshot](assets/images/screenshots/03-mobile-responsive.png)
*Figure 3: Stacked mobile layout (`<= 640px`) preserving NoteFlow spacing, badges, and touch-friendly controls.*

---

## 9. Deployment & Hosting Guide

### 9.1 Directory Structure
```text
taskflow-todo-app/
├── index.html                    # Main application entry point & semantic layout
├── README.md                     # Combined Project Documentation & SRS
└── assets/
    ├── css/
    │   ├── base.css              # Design tokens, variables & base typography
    │   ├── layout.css            # 1140px container, sticky navbar, grids & footer
    │   ├── components.css        # Hero, stat boxes, badges, forms & todo items
    │   ├── responsive.css        # Tablet (900px) & mobile (640px) media queries
    │   └── styles.css            # Master stylesheet importing all CSS modules
    ├── images/
    │   ├── logo.svg              # Custom "TaskFlow by NoteFlow" vector logo
    │   └── screenshots/          # Captured UI screenshots for documentation
    └── js/
        └── app.js                # State management, CRUD, filtering & LocalStorage
```

### 9.2 Run Locally in VS Code Terminal
```bash
cd taskflow-todo-app
npx --yes serve . -l 3000
# Open http://localhost:3000 in your browser
```

### 9.3 Deploy to Netlify, Vercel, or Cloudflare Pages
1. **Netlify Drop:** Drag and drop the `taskflow-todo-app` folder directly onto [app.netlify.com/drop](https://app.netlify.com/drop).
2. **Vercel / Cloudflare Pages:** Connect your GitHub repository (`https://github.com/imran-tty/Nexora`), set the **Root Directory** to `taskflow-todo-app`, leave the build command empty, and deploy.
