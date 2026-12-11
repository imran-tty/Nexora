// main.js: Client-side form validation and delete confirmations

document.addEventListener('DOMContentLoaded', function () {
  const forms = document.querySelectorAll('.needs-validation');
  forms.forEach(function (form) {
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

  const deleteButtons = document.querySelectorAll('.confirm-delete');
  deleteButtons.forEach(function (btn) {
    btn.addEventListener('click', function (event) {
      if (!confirm('Are you sure you want to delete this item?')) {
        event.preventDefault();
      }
    });
  });
});
