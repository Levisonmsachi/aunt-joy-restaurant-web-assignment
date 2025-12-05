document.addEventListener('DOMContentLoaded', function() {
  const searchInput = document.getElementById('searchUsers');
  if (searchInput) {
    searchInput.addEventListener('input', function() {
      filterUsers(this.value);
    });
  }
});

function filterUsers(searchTerm) {
  const table = document.querySelector('.data-table tbody');
  if (!table) return;
  
  const rows = table.querySelectorAll('tr');
  const term = searchTerm.toLowerCase();
  
  rows.forEach(row => {
    const text = row.textContent.toLowerCase();
    row.style.display = text.includes(term) ? '' : 'none';
  });
}

function deleteUser(userId) {
  if (confirm('Are you sure you want to delete this user?')) {
    fetch(`/aunt-joy-restaurant/api/users/delete.php?id=${userId}`, {
      method: 'DELETE'
    })
    .then(response => response.json())
    .then(data => {
      if (data.success) {
        location.reload();
      } else {
        alert('Error deleting user');
      }
    })
    .catch(error => console.error('Error:', error));
  }
}