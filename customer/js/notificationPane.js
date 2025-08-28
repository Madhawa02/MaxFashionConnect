const bellIcon = document.querySelector('.bi-bell');
  const panel = document.getElementById('notificationPanel');

  bellIcon.addEventListener('click', function (event) {
    event.stopPropagation();
    panel.style.display = panel.style.display === 'block' ? 'none' : 'block';
  });

  document.addEventListener('click', function () {
    panel.style.display = 'none';
  });

  panel.addEventListener('click', function (event) {
    event.stopPropagation(); // Prevent closing when clicking inside
  });

  function showTab(tabId) {
    const contents = document.querySelectorAll('.tab-content');
    contents.forEach(el => el.style.display = 'none');

    document.getElementById(tabId).style.display = 'block';

    document.querySelectorAll('.tab').forEach(el => el.classList.remove('active'));
    document.querySelector(`.tab[onclick*="${tabId}"]`).classList.add('active');
  }

  function clearAllNotifications() {
    document.querySelectorAll('.tab-content').forEach(tab => tab.innerHTML = '');
  }