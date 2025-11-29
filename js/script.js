document.addEventListener('DOMContentLoaded', function () {
  const form = document.getElementById('appForm');
  const message = document.getElementById('formMessage');

  function isValidPhone(val) {
    if (!val) return false;
    const digits = val.replace(/\D/g,'');
    return digits.length === 10;
  }

  form.addEventListener('submit', function (e) {
    message.innerHTML = '';
    message.className = '';

    if (!form.checkValidity()) {
      e.preventDefault();
      message.className = 'alert alert-error';
      message.textContent = 'Please fill all required fields correctly.';
      form.reportValidity();
      return;
    }

    const phone = document.getElementById('phone').value.trim();
    if (!isValidPhone(phone)) {
      e.preventDefault();
      message.className = 'alert alert-error';
      message.textContent = 'Please enter a valid 10 digit phone number.';
      document.getElementById('phone').focus();
      return;
    }

    const photoInput = document.getElementById('photo');
    if (photoInput.files && photoInput.files[0]) {
      const f = photoInput.files[0];
      const maxBytes = 2 * 1024 * 1024;
      if (f.size > maxBytes) {
        e.preventDefault();
        message.className = 'alert alert-error';
        message.textContent = 'Photo is too large. Please upload image under 2MB.';
        photoInput.focus();
        return;
      }
    }

    message.className = 'alert';
    message.textContent = 'Submitting application...';
  });
});
