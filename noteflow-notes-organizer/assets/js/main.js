// main.js: Client-side validation, file checks, delete confirmations, Dark Mode toggle, and Ajax Note Delete

document.addEventListener('DOMContentLoaded', function () {
  // 1. Per-user Dark Mode toggle (persisted to SQLite via toggle_theme.php)
  const darkToggleBtn = document.getElementById('darkModeToggle');
  if (darkToggleBtn) {
    darkToggleBtn.addEventListener('click', function () {
      const isDark = document.body.classList.toggle('dark-mode');
      darkToggleBtn.innerHTML = isDark ? '&#9728; Light' : '&#9790; Dark';

      fetch('toggle_theme.php', {
        method: 'POST',
        headers: { 'X-Requested-With': 'XMLHttpRequest' }
      }).catch(function (err) {
        console.error('Failed to save dark mode preference:', err);
      });
    });
  }

  // 2. Fetch (Ajax) Note Delete with Loading Indicator (no page reload)
  document.querySelectorAll('.ajax-delete-note').forEach(function (btn) {
    btn.addEventListener('click', function () {
      if (!confirm('Are you sure you want to delete this note?')) {
        return;
      }

      const noteId = btn.getAttribute('data-note-id');
      const card = document.getElementById('note-card-' + noteId);
      const originalText = btn.innerHTML;

      // Show loading spinner and disable button during request
      btn.disabled = true;
      btn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Deleting...';

      fetch('api/delete_note.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify({ note_id: noteId })
      })
        .then(function (res) {
          return res.json();
        })
        .then(function (data) {
          if (data.success) {
            if (card) {
              card.style.transition = 'opacity 0.25s ease';
              card.style.opacity = '0';
              setTimeout(function () {
                card.remove();
              }, 250);
            }
            const countEl = document.getElementById('totalNotesCount');
            if (countEl) {
              const current = parseInt(countEl.textContent, 10) || 1;
              countEl.textContent = Math.max(0, current - 1);
            }
            const banner = document.getElementById('ajaxStatusBanner');
            if (banner) {
              banner.textContent = 'Note deleted successfully.';
              banner.style.display = 'block';
            }
          } else {
            alert(data.error || 'Something went wrong, try again.');
            btn.disabled = false;
            btn.innerHTML = originalText;
          }
        })
        .catch(function () {
          alert('Network error: Something went wrong, try again.');
          btn.disabled = false;
          btn.innerHTML = originalText;
        });
    });
  });

  // 3. Standard Delete confirmation prompt (for subjects)
  document.querySelectorAll('.confirm-delete').forEach(function (btn) {
    btn.addEventListener('click', function (event) {
      if (!confirm('Are you sure you want to delete this item?')) {
        event.preventDefault();
      }
    });
  });

  // 4. Client-side file type & size check (max 5 MB)
  const allowedExtensions = ['pdf', 'doc', 'docx', 'txt', 'png', 'jpg', 'jpeg'];
  const maxBytes = 5 * 1024 * 1024;

  document.querySelectorAll('.note-file-input').forEach(function (input) {
    input.addEventListener('change', function () {
      const file = input.files[0];
      if (!file) return;

      const ext = file.name.split('.').pop().toLowerCase();
      if (!allowedExtensions.includes(ext)) {
        alert('Invalid file type. Allowed formats: PDF, DOC, DOCX, TXT, PNG, JPG.');
        input.value = '';
        return;
      }

      if (file.size > maxBytes) {
        alert('File is too large. Maximum allowed size is 5 MB.');
        input.value = '';
      }
    });
  });

  // 5. Required field check on forms
  document.querySelectorAll('.needs-validation').forEach(function (form) {
    form.addEventListener('submit', function (event) {
      let isValid = true;
      const requiredInputs = form.querySelectorAll('[required]');

      requiredInputs.forEach(function (input) {
        if (!input.value.trim()) {
          isValid = false;
          input.style.borderColor = '#EF4444';
        } else {
          input.style.borderColor = '#E2E8F0';
        }
      });

      if (!isValid) {
        event.preventDefault();
        alert('Please fill in all required fields before submitting.');
      }
    });
  });
});
