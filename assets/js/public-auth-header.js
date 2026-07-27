/**
 * public-auth-header.js
 * Injects the Language Selector + Dark Mode Toggle into .public-auth-header-controls
 * on Login, Register, Forgot Password, and Reset Password pages.
 * Reuses the same localStorage keys as doctor-portal.js / app-language.js.
 */
(() => {
  'use strict';

  const root    = document.documentElement;
  const themeKey = 'hmcmClinicalTheme';

  /* ── 1. Apply stored theme ────────────────────────────────── */
  const applyTheme = (theme) => {
    const dark = theme === 'dark';
    root.dataset.clinicalTheme = dark ? 'dark' : 'normal';
    root.style.colorScheme     = dark ? 'dark' : 'light';

    const btn = document.querySelector('.pub-theme-toggle');
    if (btn) {
      btn.setAttribute('aria-pressed', String(dark));
      btn.setAttribute('aria-label', dark ? 'Switch to light mode' : 'Switch to dark mode');
      btn.innerHTML = `<span class="theme-icon"><i class="fa-solid fa-${dark ? 'sun' : 'moon'}" aria-hidden="true"></i></span><span class="theme-label">${dark ? 'Light' : 'Dark'}</span>`;
    }
  };

  const getTheme = () => {
    try { return localStorage.getItem(themeKey) || 'normal'; } catch { return 'normal'; }
  };

  /* ── 2. Build the Dark Mode Toggle button ────────────────── */
  const buildThemeToggle = () => {
    const btn = document.createElement('button');
    btn.type      = 'button';
    btn.className = 'theme-toggle portal-theme-toggle pub-theme-toggle';
    btn.addEventListener('click', () => {
      const next = root.dataset.clinicalTheme === 'dark' ? 'normal' : 'dark';
      try { localStorage.setItem(themeKey, next); } catch { /**/ }
      applyTheme(next);
    });
    return btn;
  };

  /* ── 3. Mount into the controls slot on DOMContentLoaded ──── */
  document.addEventListener('DOMContentLoaded', () => {
    const controls = document.querySelector('.public-auth-header-controls');
    if (!controls) return;

    /* Language box is appended here by app-language.js if it finds
       a .public-auth-header (or .topbar) element — nothing extra needed.
       We just make sure the controls wrapper is found. */

    /* Dark Mode Toggle */
    if (!controls.querySelector('.theme-toggle')) {
      controls.appendChild(buildThemeToggle());
    }

    applyTheme(getTheme());
  });
})();
