(function () {
  const root = document.documentElement;
  const themeToggles = document.querySelectorAll('[data-theme-toggle]');
  const icons = {
    sun: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><circle cx="12" cy="12" r="4"></circle><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"></path></svg>',
    moon: '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M20.3 15.4A8.5 8.5 0 0 1 8.6 3.7 8.5 8.5 0 1 0 20.3 15.4Z"></path></svg>'
  };

  function renderThemeToggle() {
    const isNight = root.dataset.theme === 'night';
    themeToggles.forEach(function (toggle) {
      const label = isNight ? 'Switch to day mode' : 'Switch to night mode';
      toggle.innerHTML = isNight ? icons.sun : icons.moon;
      toggle.setAttribute('aria-label', label);
      toggle.title = label;
      toggle.setAttribute('aria-pressed', String(isNight));
    });
  }

  themeToggles.forEach(function (toggle) {
    toggle.addEventListener('click', function () {
      const theme = root.dataset.theme === 'night' ? 'day' : 'night';
      root.dataset.theme = theme;
      localStorage.setItem('portfolio-theme', theme);
      renderThemeToggle();
    });
  });

  renderThemeToggle();
})();
