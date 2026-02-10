// Petit effet au chargement
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.task-list li').forEach(li => {
    li.style.opacity = 0;
    setTimeout(() => { li.style.opacity = 1; }, 100);
  });
});