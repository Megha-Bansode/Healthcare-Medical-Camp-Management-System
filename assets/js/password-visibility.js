(() => {
  document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
    const target = document.getElementById(toggle.dataset.passwordToggle);
    if (!target) return;

    toggle.addEventListener('click', () => {
      const isVisible = target.type === 'text';
      target.type = isVisible ? 'password' : 'text';
      toggle.setAttribute('aria-pressed', String(!isVisible));
      toggle.setAttribute('aria-label', `${isVisible ? 'Show' : 'Hide'} ${target.id.replace('_', ' ')}`);
      const icon = toggle.querySelector('i');
      icon?.classList.toggle('fa-eye', isVisible);
      icon?.classList.toggle('fa-eye-slash', !isVisible);
    });
  });
})();
