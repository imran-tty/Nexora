// main.js: Client-side form validation, file checks, and delete confirmations

document.addEventListener('DOMContentLoaded', function () {
  // 1. Delete confirmation prompt
  document.querySelectorAll('.confirm-delete').forEach(function (btn) {
    btn.addEventListener('click', function (event) {
      if (!confirm('Are you sure you want to delete this item?')) {
        event.preventDefault();
      }
    });
  });

  // 2. Client-side file type & size check (max 5 MB)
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

  // 3. Required field check on forms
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
