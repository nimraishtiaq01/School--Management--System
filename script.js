// Dark mode button
var themeBtn = document.getElementById('themeBtn');

if (themeBtn) {
  themeBtn.addEventListener('click', function (e) {
    e.preventDefault();

    var html = document.documentElement;
    var isDark = html.getAttribute('data-bs-theme') === 'dark';

    if (isDark) {
      html.removeAttribute('data-bs-theme');
      localStorage.setItem('theme', 'light');
    } else {
      html.setAttribute('data-bs-theme', 'dark');
      localStorage.setItem('theme', 'dark');
    }
  });
}