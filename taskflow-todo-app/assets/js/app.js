// TaskFlow (A Child Product of NoteFlow) — Todo App Logic
const STORAGE_KEY = 'taskflow_noteflow_tasks_v2';

let tasks = JSON.parse(localStorage.getItem(STORAGE_KEY)) || [
  {
    id: 1,
    title: 'Complete CSE-301 Algorithm Analysis Assignment',
    category: 'Study',
    priority: 'High',
    dueDate: '2026-12-18',
    completed: false
  },
  {
    id: 2,
    title: 'Organize weekly lecture summaries in NoteFlow',
    category: 'Study',
    priority: 'Medium',
    dueDate: '2026-12-19',
    completed: false
  },
  {
    id: 3,
    title: 'Prepare lab presentation slides and review checklist',
    category: 'Work',
    priority: 'Low',
    dueDate: '2026-12-15',
    completed: true
  }
];

let currentStatusFilter = 'all';
let currentCategoryFilter = 'all';
let currentSearch = '';

const todoForm = document.getElementById('todo-form');
const todoTitleInput = document.getElementById('todo-title');
const todoCategoryInput = document.getElementById('todo-category');
const todoPriorityInput = document.getElementById('todo-priority');
const todoDateInput = document.getElementById('todo-date');
const todoListEl = document.getElementById('todo-list');
const searchInput = document.getElementById('todo-search');
const clearCompletedBtn = document.getElementById('clear-completed-btn');

const statTotalEl = document.getElementById('stat-total');
const statActiveEl = document.getElementById('stat-active');
const statCompletedEl = document.getElementById('stat-completed');

function saveTasks() {
  localStorage.setItem(STORAGE_KEY, JSON.stringify(tasks));
}

function getPriorityBadgeClass(priority) {
  if (priority === 'High') return 'badge-danger';
  if (priority === 'Medium') return 'badge-warn';
  return 'badge-accent';
}

function renderTasks() {
  if (!todoListEl) return;

  const completedCount = tasks.filter((t) => t.completed).length;
  const activeCount = tasks.length - completedCount;

  if (statTotalEl) statTotalEl.textContent = tasks.length;
  if (statActiveEl) statActiveEl.textContent = activeCount;
  if (statCompletedEl) statCompletedEl.textContent = completedCount;

  const filtered = tasks.filter((item) => {
    const matchesStatus =
      currentStatusFilter === 'all' ||
      (currentStatusFilter === 'completed' && item.completed) ||
      (currentStatusFilter === 'active' && !item.completed);

    const matchesCategory =
      currentCategoryFilter === 'all' || item.category === currentCategoryFilter;

    const matchesSearch = item.title
      .toLowerCase()
      .includes(currentSearch.toLowerCase());

    return matchesStatus && matchesCategory && matchesSearch;
  });

  todoListEl.innerHTML = '';

  if (filtered.length === 0) {
    todoListEl.innerHTML =
      '<li class="todo-item"><span style="color: #64748B;">No tasks found. Add a new task above or adjust your filters.</span></li>';
    return;
  }

  filtered.forEach((task) => {
    const li = document.createElement('li');
    li.className = `todo-item ${task.completed ? 'completed' : ''}`;

    li.innerHTML = `
      <div class="todo-left">
        <input type="checkbox" ${task.completed ? 'checked' : ''} aria-label="Toggle task completion" onchange="toggleTask(${task.id})">
        <div>
          <div class="todo-title" style="font-weight: 600; color: #1E293B; margin-bottom: 4px;">${escapeHtml(task.title)}</div>
          <div style="font-size: 13px; color: #64748B; display: flex; flex-wrap: wrap; align-items: center; gap: 6px;">
            <span class="badge badge-primary" style="margin-bottom: 0; padding: 2px 8px;">${escapeHtml(task.category)}</span>
            <span class="badge ${getPriorityBadgeClass(task.priority)}" style="margin-bottom: 0; padding: 2px 8px;">${escapeHtml(task.priority)} Priority</span>
            ${task.dueDate ? `<span>&bull; Due: ${escapeHtml(task.dueDate)}</span>` : ''}
          </div>
        </div>
      </div>
      <div class="todo-actions">
        <button type="button" class="btn btn-outline btn-sm" onclick="editTask(${task.id})">Edit</button>
        <button type="button" class="btn btn-danger btn-sm" onclick="deleteTask(${task.id})">Delete</button>
      </div>
    `;
    todoListEl.appendChild(li);
  });
}

function escapeHtml(str) {
  const div = document.createElement('div');
  div.textContent = str;
  return div.innerHTML;
}

if (todoForm) {
  todoForm.addEventListener('submit', (e) => {
    e.preventDefault();
    const title = todoTitleInput.value.trim();
    if (!title) return;

    tasks.unshift({
      id: Date.now(),
      title,
      category: todoCategoryInput.value,
      priority: todoPriorityInput.value,
      dueDate: todoDateInput.value,
      completed: false
    });

    todoTitleInput.value = '';
    todoDateInput.value = '';
    saveTasks();
    renderTasks();
  });
}

window.toggleTask = function (id) {
  tasks = tasks.map((t) => (t.id === id ? { ...t, completed: !t.completed } : t));
  saveTasks();
  renderTasks();
};

window.editTask = function (id) {
  const target = tasks.find((t) => t.id === id);
  if (!target) return;
  const updated = prompt('Edit task:', target.title);
  if (updated !== null && updated.trim() !== '') {
    target.title = updated.trim();
    saveTasks();
    renderTasks();
  }
};

window.deleteTask = function (id) {
  tasks = tasks.filter((t) => t.id !== id);
  saveTasks();
  renderTasks();
};

if (clearCompletedBtn) {
  clearCompletedBtn.addEventListener('click', () => {
    tasks = tasks.filter((t) => !t.completed);
    saveTasks();
    renderTasks();
  });
}

document.querySelectorAll('[data-status-filter]').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('[data-status-filter]').forEach((b) => {
      b.classList.remove('btn-primary');
      b.classList.add('btn-outline');
    });
    btn.classList.remove('btn-outline');
    btn.classList.add('btn-primary');
    currentStatusFilter = btn.getAttribute('data-status-filter');
    renderTasks();
  });
});

document.querySelectorAll('[data-category-filter]').forEach((btn) => {
  btn.addEventListener('click', () => {
    document.querySelectorAll('[data-category-filter]').forEach((b) => {
      b.classList.remove('btn-primary');
      b.classList.add('btn-outline');
    });
    btn.classList.remove('btn-outline');
    btn.classList.add('btn-primary');
    currentCategoryFilter = btn.getAttribute('data-category-filter');
    renderTasks();
  });
});

if (searchInput) {
  searchInput.addEventListener('input', (e) => {
    currentSearch = e.target.value;
    renderTasks();
  });
}

renderTasks();
