(() => {
  'use strict';

  const STORAGE_KEY = 'drumhub-tema';
  const THEMES = ['jade', 'neutral', 'arctic'];
  const root = document.documentElement;

  // Memuat tema.css hanya ketika tema warna dipakai
  const ensureCss = () => {
    if (document.getElementById('tema-css')) return;
    const link = document.createElement('link');
    link.id = 'tema-css';
    link.rel = 'stylesheet';
    link.href = 'tema.css';
    document.head.appendChild(link);
  };

  const getTema = () => {
    try {
      const value = localStorage.getItem(STORAGE_KEY);
      return THEMES.includes(value) ? value : null;
    } catch {
      return null;
    }
  };

  const applyTema = (tema) => {
    try {
      if (tema) {
        localStorage.setItem(STORAGE_KEY, tema);
      } else {
        localStorage.removeItem(STORAGE_KEY);
      }
    } catch {}

    if (tema) {
      ensureCss();
      root.setAttribute('data-tema', tema);
    } else {
      root.removeAttribute('data-tema');
    }
  };

  // Tema warna dirancang untuk mode terang
  const forceLightMode = () => {
    try {
      localStorage.setItem('lte-theme', 'light');
    } catch {}
    root.setAttribute('data-bs-theme', 'light');
    root.style.colorScheme = 'light';
  };

  const refreshButtons = () => {
    const tema = getTema();

    document.querySelectorAll('[data-tema-value]').forEach((button) => {
      const isActive = button.getAttribute('data-tema-value') === tema;
      button.classList.toggle('active', isActive);
      button.setAttribute('aria-pressed', String(isActive));
    });

    if (tema) {
      document.querySelectorAll('[data-bs-theme-value]').forEach((button) => {
        button.classList.remove('active');
        button.setAttribute('aria-pressed', 'false');
      });
    }
  };

  // Terapkan tema tersimpan sedini mungkin
  const saved = getTema();
  if (saved) {
    ensureCss();
    root.setAttribute('data-tema', saved);
  }

  document.addEventListener('click', (event) => {
    const target = event.target;
    if (!(target instanceof Element)) return;

    const temaButton = target.closest('[data-tema-value]');
    if (temaButton) {
      const tema = temaButton.getAttribute('data-tema-value');
      if (THEMES.includes(tema)) {
        forceLightMode();
        applyTema(tema);
        refreshButtons();
      }
      return;
    }

    // Terang / Gelap / Otomatis kembali ke tampilan bawaan
    if (target.closest('[data-bs-theme-value]')) {
      applyTema(null);
      refreshButtons();
    }
  });

  // Setelah AdminLTE selesai menandai tombol mode warna
  window.addEventListener('load', refreshButtons);
})();
