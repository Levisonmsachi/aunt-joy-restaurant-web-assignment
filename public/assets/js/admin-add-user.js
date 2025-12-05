document.addEventListener('DOMContentLoaded', function() {
  const form = document.querySelector('.form');
  if (form) {
    form.addEventListener('submit', validateForm);
  }
});

function validateForm(e) {
  const fullName = document.querySelector('input[name="full_name"]');
  const email = document.querySelector('input[name="email"]');
  const phone = document.querySelector('input[name="phone"]');
  const password = document.querySelector('input[name="password"]');
  
  if (!fullName.value.trim()) {
    alert('Full name is required');
    e.preventDefault();
    return false;
  }
  
  if (!email.value.includes('@')) {
    alert('Valid email is required');
    e.preventDefault();
    return false;
  }
  
  if (!phone.value.trim()) {
    alert('Phone is required');
    e.preventDefault();
    return false;
  }
  
  if (password.value.length < 6) {
    alert('Password must be at least 6 characters');
    e.preventDefault();
    return false;
  }
  
  return true;
}