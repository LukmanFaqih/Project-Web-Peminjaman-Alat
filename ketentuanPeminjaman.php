<?php
  session_start();
  if ($_SESSION['nama']!="") {

  }
  else {
    header ("Location: index.php");
  }
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE v4 | Data</title>

    <!--begin::Theme Init (prevents flash of incorrect theme on load, #6043)-->
    <script>
      (() => {
        'use strict';
        const root = document.documentElement;

        // Applications with their own theming opt out of AdminLTE's color mode
        // entirely, here as well as in the bundle.
        if (root.getAttribute('data-lte-color-mode') === 'off') {
          return;
        }

        const STORAGE_KEY = 'lte-theme';
        let stored = null;
        try {
          stored = localStorage.getItem(STORAGE_KEY);
        } catch {
          // localStorage may be unavailable (private mode, sandboxed iframe).
        }
        // Mirror the precedence in color-mode.ts: the visitor's stored choice
        // wins, then a theme this page declared itself, then the OS preference.
        const authored = root.getAttribute('data-bs-theme');
        let resolved = 'light';
        if (stored === 'dark' || stored === 'light') {
          resolved = stored;
        } else if (authored === 'dark' || authored === 'light') {
          resolved = authored;
        } else if (globalThis.matchMedia('(prefers-color-scheme: dark)').matches) {
          resolved = 'dark';
        }
        root.setAttribute('data-bs-theme', resolved);
        root.style.colorScheme = resolved;
        // Flag values computed here, so the bundle does not mistake them for a
        // theme the page declared and stop following the OS preference.
        if (resolved !== authored) {
          root.setAttribute('data-lte-theme-resolved', '');
        }
      })();
    </script>
    <!--end::Theme Init-->

    <!--begin::Accessibility Meta Tags-->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
    <meta name="color-scheme" content="light dark" />
    <meta name="theme-color" content="#007bff" media="(prefers-color-scheme: light)" />
    <meta name="theme-color" content="#1a1a1a" media="(prefers-color-scheme: dark)" />
    <!--end::Accessibility Meta Tags-->

    <!--begin::Primary Meta Tags-->
    <meta name="title" content="AdminLTE v4 | Dashboard" />
    <meta name="author" content="ColorlibHQ" />
    <meta
      name="description"
      content="AdminLTE is a free Bootstrap 5 admin dashboard template with almost 50 example pages, built with vanilla JS and designed with accessibility in mind."
    />
    <meta
      name="keywords"
      content="bootstrap 5, bootstrap, bootstrap 5 admin dashboard, bootstrap 5 dashboard, bootstrap 5 charts, bootstrap 5 calendar, bootstrap 5 datepicker, bootstrap 5 tables, bootstrap 5 datatable, vanilla js datatable, colorlibhq, colorlibhq dashboard, colorlibhq admin dashboard, accessible admin panel"
    />
    <!--end::Primary Meta Tags-->

    <!--begin::Accessibility Features-->
    <!-- Skip links will be dynamically added by accessibility.js -->
    <meta name="supported-color-schemes" content="light dark" />
    <link rel="preload" href="./css/adminlte.css" as="style" />
    <!--end::Accessibility Features-->

    <!--begin::Fonts-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.1/index.css"
      integrity="sha256-VzMk9RVNVApO0cXfOO7il3dD8OPyu0aDyyLDd8EEGk8="
      crossorigin="anonymous"
      media="print"
      onload="this.media = 'all'"
    />
    <!--end::Fonts-->

    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/styles/overlayscrollbars.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(OverlayScrollbars)-->

    <!--begin::Third Party Plugin(Bootstrap Icons)-->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css"
      crossorigin="anonymous"
    />
    <!--end::Third Party Plugin(Bootstrap Icons)-->

    <!--begin::Required Plugin(AdminLTE)-->
    <link rel="stylesheet" href="adminlte.css" />
    <!--end::Required Plugin(AdminLTE)-->

    <!-- jsvectormap -->
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/jsvectormap.min.css"
      integrity="sha256-Zshqz6X+Rs2Rf5sPtiSba+rwLBL1ZTyLBppbYOstR9M="
      crossorigin="anonymous"
    />
  </head>
  <!--end::Head-->
  <!--begin::Body-->
  <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
    <!--begin::App Wrapper-->
    <div class="app-wrapper">
      <!--begin::Header-->
      <?php
        include('header.php');
      ?>
      <!--end::Header-->
      <!--begin::Sidebar-->
        <?php
          include('sidebar.php');
        ?>
      <!--end::Sidebar-->
      <!--begin::App Main-->
      <main class="app-main">
        <!--begin::App Content Header-->
        <div class="app-content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="mb-0 fs-3">Ketentuan Peminjaman & Penggunaan</h1>
      </div>
      <div class="col-sm-6">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb float-sm-end">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item active" aria-current="page">Ketentuan Peminjaman</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="app-content">
  <div class="container-fluid">

    <!-- Judul SOP -->
    <!-- <div class="row mb-3">
      <div class="col-12">
        <p class="text-body-secondary mb-0">
          Panduan resmi peminjaman dan penggunaan alat Drumband-Ku.
        </p>
      </div>
    </div> -->

    <!-- Perhatian -->
    <div class="alert alert-warning d-flex align-items-start gap-3 mb-4" role="alert">
      <i class="bi bi-exclamation-triangle-fill fs-4 flex-shrink-0"></i>
      <div>
        <h5 class="fw-bold mb-1">Perhatian</h5>
        <p class="mb-0">
          Setiap anggota wajib membaca dan mematuhi seluruh ketentuan
          sebelum meminjam alat.
        </p>
      </div>
    </div>

    <!-- A. Ketentuan Umum -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
          A. Ketentuan Umum
        </h5>
      </div>

      <div class="card-body">
        <ol class="mb-0">
          <li class="mb-2">
            Hanya anggota terdaftar yang dapat meminjam.
          </li>
          <li class="mb-2">
            Wajib mengisi formulir peminjaman.
          </li>
          <li class="mb-2">
            Alat harus digunakan sesuai ketentuan.
          </li>
        </ol>
      </div>
    </div>

    <!-- B. Prosedur Peminjaman -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
          B. Prosedur Peminjaman
        </h5>
      </div>

      <div class="card-body">
        <ol class="mb-0">
          <li class="mb-3">
            <strong>Cek ketersediaan alat</strong>
          </li>
          <li class="mb-3">
            <strong>Isi formulir peminjaman</strong>
          </li>
          <li class="mb-3">
            <strong>Tunggu verifikasi dan persetujuan administrator</strong>
          </li>
          <li class="mb-3">
            <strong>Setelah disetujui silahkan gunakan alat sesuai ketentuan</strong>
          </li>
          <li>
            <strong>Jika selesai dimohon untuk melakukan konfirmasi pengembalian</strong>
          </li>
        </ol>
      </div>
    </div>

    <!-- C. SOP Penggunaan per Alat -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
          <i class=""></i>
          C. SOP Penggunaan per Alat
        </h5>
      </div>

      <div class="card-body">
        <div class="row">

          <!-- Snare Drum -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">1</span>
                  <h6 class="fw-bold mb-0">Snare Drum</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Pegang dengan benar, hindari pukulan menggunakan benda
                  keras, dan simpan setelah latihan.
                </p>
              </div>
            </div>
          </div>

          <!-- Bass Drum -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">2</span>
                  <h6 class="fw-bold mb-0">Bass Drum</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Gunakan tali pengait dengan benar, hindari benturan,
                  dan bersihkan kulit drum.
                </p>
              </div>
            </div>
          </div>

          <!-- Tenor -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">3</span>
                  <h6 class="fw-bold mb-0">Tenor</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Pastikan rangka stabil, hindari air, dan simpan
                  di tempat kering.
                </p>
              </div>
            </div>
          </div>

          <!-- Quintom -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">4</span>
                  <h6 class="fw-bold mb-0">Quintom</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Pastikan rangka dan strap erat. Pukul hanya pada
                  bagian kulit.
                </p>
              </div>
            </div>
          </div>

          <!-- Quatro -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">5</span>
                  <h6 class="fw-bold mb-0">Quatro</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Jaga keseimbangan rangka, gunakan stik standar,
                  dan bersihkan setelah digunakan.
                </p>
              </div>
            </div>
          </div>

          <!-- Bellira -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">6</span>
                  <h6 class="fw-bold mb-0">Bellira</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Hindari benturan keras pada logam dan bersihkan
                  dengan kain kering.
                </p>
              </div>
            </div>
          </div>

          <!-- Cymbal -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">7</span>
                  <h6 class="fw-bold mb-0">Cymbal</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Gunakan strap, hindari menjatuhkan, dan simpan
                  dengan pelindung.
                </p>
              </div>
            </div>
          </div>

          <!-- Tongkat Mayoret -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">8</span>
                  <h6 class="fw-bold mb-0">Tongkat Mayoret</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Hanya digunakan mayoret atau petugas yang ditunjuk.
                </p>
              </div>
            </div>
          </div>

          <!-- Alat Tiup -->
          <div class="col-md-6 col-xl-4 mb-3">
            <div class="card h-100 shadow-sm">
              <div class="card-body">
                <div class="d-flex align-items-center gap-2 mb-2">
                  <span class="badge text-bg-secondary rounded-pill">9</span>
                  <h6 class="fw-bold mb-0">Alat Tiup</h6>
                </div>
                <p class="text-body-secondary mb-0">
                  Bersihkan mouthpiece setelah digunakan, jangan berbagi
                  tanpa sterilisasi, dan simpan dalam case.
                </p>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>


    <!-- D. Larangan -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
          D. Larangan
        </h5>
      </div>

      <div class="card-body">
        <ul class="mb-0">
          <li class="mb-2">
            Dilarang meminjam untuk keperluan <b>pribadi</b>.
          </li>
          <li class="mb-2">
            Dilarang <b>meminjamkan</b> alat kepada <b>pihak lain</b> tanpa izin.
          </li>
          <li class="mb-2">
            Dilarang menggunakan alat secara <b>sembarangan.</b>
          </li>
          <li class="mb-2">
            Dilarang menggunakan alat untuk kegiatan <b>diluar keterangan</b> yang diajukan.
          </li>
          <li class="mb-2">
            Dilarang membawa alat <b>keluar tanpa izin</b>.
          </li>
          <li>
            Dilarang mengembalikan alat <b>kotor</b> atau <b>rusak</b> tanpa laporan.
          </li>
        </ul>
      </div>
    </div>

    <!-- E. Sanksi dan Tanggung Jawab -->
    <div class="card mb-4">
      <div class="card-header">
        <h5 class="card-title fw-bold mb-0">
          E. Sanksi & Tanggung Jawab
        </h5>
      </div>

      <div class="card-body">
        <ul class="mb-0">
          <li class="mb-2">
            Kerusakan akibat kelalaian menjadi tanggung jawab peminjam.
          </li>
          <li class="mb-2">
            Keterlambatan dapat dikenai teguran atau sanksi.
          </li>
          <li>
            Kehilangan atau kerusakan wajib segera dilaporkan.
          </li>
        </ul>
      </div>
    </div>

  </div>
</div>
        <!--end::App Content-->
      </main>
      <!--end::App Main-->
      <!--begin::Footer-->
      <?php
        include('footer.php');
      ?>
      <!--end::Footer-->
    </div>
    <!--end::App Wrapper-->
    <!--begin::Script-->
    <!--begin::Third Party Plugin(OverlayScrollbars)-->
    <script
      src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.17.1/browser/overlayscrollbars.browser.es6.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
    <script
      src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.min.js"
      crossorigin="anonymous"
    ></script>
    <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
    <script src="./js/adminlte.js"></script>
    <!--end::Required Plugin(AdminLTE)-->
    <!--begin::OverlayScrollbars Configure-->
    <script>
      const SELECTOR_SIDEBAR_WRAPPER = '.sidebar-wrapper';
      const Default = {
        scrollbarTheme: 'os-theme-light',
        scrollbarAutoHide: 'leave',
        scrollbarClickScroll: true,
      };
      document.addEventListener('DOMContentLoaded', function () {
        const sidebarWrapper = document.querySelector(SELECTOR_SIDEBAR_WRAPPER);

        // Disable OverlayScrollbars on mobile devices to prevent touch interference
        const isMobile = window.innerWidth <= 992;

        if (
          sidebarWrapper &&
          globalThis.OverlayScrollbarsGlobal?.OverlayScrollbars !== undefined &&
          !isMobile
        ) {
          OverlayScrollbarsGlobal.OverlayScrollbars(sidebarWrapper, {
            scrollbars: {
              theme: Default.scrollbarTheme,
              autoHide: Default.scrollbarAutoHide,
              clickScroll: Default.scrollbarClickScroll,
            },
          });
        }
      });
    </script>
    <!--end::OverlayScrollbars Configure-->

    <!--begin::Color Mode Toggle-->
    <!-- The light/dark/auto switcher ships in adminlte.js as the ColorMode
     module (since 4.1) — no page script needed. Only the no-flash snippet
     in <head> stays inline, because it must run before first paint. -->
    <!--end::Color Mode Toggle-->

    <!-- OPTIONAL SCRIPTS -->

    <!-- sortablejs -->
    <script
      src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.7/Sortable.min.js"
      crossorigin="anonymous"
    ></script>

    <!-- sortablejs -->
    <script>
      new Sortable(document.querySelector('.connectedSortable'), {
        group: 'shared',
        handle: '.card-header',
      });

      const cardHeaders = document.querySelectorAll('.connectedSortable .card-header');
      cardHeaders.forEach((cardHeader) => {
        cardHeader.style.cursor = 'move';
      });
    </script>

    <!-- Chart.js + AdminLTE chart theme -->
    <!--begin::Third Party Plugin(Chart.js)-->
    <script
      src="https://cdn.jsdelivr.net/npm/chart.js@4.6.2/dist/chart.umd.min.js"
      integrity="sha256-PyiPTyaILCa1iTH7WGqbTzA3C13jjWncAFsL0FsI4RM="
      crossorigin="anonymous"
    ></script>
    <!--end::Third Party Plugin(Chart.js)-->
    <!--begin::Chart.js theme preset-->
    <script>
      // Styles every Chart.js chart on the page from AdminLTE's CSS variables —
      // font, text, gridlines, tooltip and legend — and keeps them in step with the
      // colour mode (ColorMode, the OS in auto mode, or your own code) and with
      // `dir="rtl"`. Canvas can't read CSS, so the values are resolved here and
      // re-applied to every chart whenever <html data-bs-theme> or dir changes.
      (() => {
        'use strict';
        const { Chart } = globalThis;
        if (!Chart) {
          return;
        }

        const root = document.documentElement;
        const cssVar = (name, fallback = '') =>
          getComputedStyle(root).getPropertyValue(name).trim() || fallback;

        // "#0d6efd" (or "#06f") + 0.3 -> "rgba(13, 110, 253, 0.3)"; anything else is returned as is.
        const alpha = (color, opacity) => {
          let hex = String(color).trim().replace(/^#/, '');
          if (!/^[\da-f]{3}([\da-f]{3})?$/i.test(hex)) {
            return color;
          }

          if (hex.length === 3) {
            hex = [...hex].map((c) => c + c).join('');
          }

          const [r, g, b] = [0, 2, 4].map((i) => Number.parseInt(hex.slice(i, i + 2), 16));
          return `rgba(${r}, ${g}, ${b}, ${opacity})`;
        };

        // Scriptable backgroundColor for area charts: the line colour fading to transparent.
        const areaFill =
          (color, from = 0.35, to = 0) =>
          (context) => {
            const { ctx, chartArea } = context.chart;
            if (!chartArea) {
              return alpha(color, from);
            }

            const gradient = ctx.createLinearGradient(0, chartArea.top, 0, chartArea.bottom);
            gradient.addColorStop(0, alpha(color, from));
            gradient.addColorStop(1, alpha(color, to));
            return gradient;
          };

        // The theme colours currently in Chart.defaults.
        let applied = [];

        const apply = () => {
          const text = cssVar('--bs-secondary-color', '#6c757d');
          const body = cssVar('--bs-body-color', '#212529');
          const surface = cssVar('--bs-body-bg', '#fff');
          const grid = `rgba(${cssVar('--bs-emphasis-color-rgb', '0, 0, 0')}, 0.08)`;
          const rtl = root.getAttribute('dir') === 'rtl';
          const d = Chart.defaults;
          applied = [text, grid];

          d.font.family = cssVar('--bs-body-font-family', d.font.family);
          d.font.size = 12;
          d.color = text;
          d.borderColor = grid;
          d.maintainAspectRatio = false;

          d.scale.grid.color = grid;
          d.scale.border.color = grid;
          d.scale.ticks.padding = 8;
          // Value axes float, category axes keep only their baseline.
          d.set('scales.linear', { border: { display: false } });
          d.set('scales.category', { grid: { display: false } });

          d.elements.line.borderWidth = 2;
          d.elements.point.radius = 0;
          d.elements.point.hoverRadius = 5;
          d.elements.point.hitRadius = 8;
          d.elements.point.hoverBorderWidth = 2;
          d.elements.point.borderColor = surface;
          d.elements.bar.borderRadius = 4;
          d.elements.arc.borderColor = surface;
          d.elements.arc.borderWidth = 2;

          const { legend, tooltip } = d.plugins;
          legend.position = 'bottom';
          legend.rtl = rtl;
          Object.assign(legend.labels, {
            color: body,
            usePointStyle: true,
            pointStyle: 'circle',
            boxWidth: 8,
            boxHeight: 8,
            padding: 16,
          });

          Object.assign(tooltip, {
            rtl,
            backgroundColor: surface,
            borderColor: cssVar('--bs-border-color', '#dee2e6'),
            borderWidth: 1,
            titleColor: cssVar('--bs-emphasis-color', '#000'),
            bodyColor: body,
            titleFont: { weight: '600' },
            padding: 10,
            cornerRadius: 6,
            caretSize: 5,
            boxPadding: 4,
            usePointStyle: true,
          });

          // Line and bar charts share one tooltip per x value, like a dashboard should.
          for (const type of ['line', 'bar']) {
            Chart.overrides[type].interaction = { mode: 'index', intersect: false };
          }
        };

        // Chart.js copies the scale defaults (tick, grid, border and title colours)
        // into each chart's config when the chart is created, so new defaults alone
        // never reach an existing chart's axes. Drop the copies that still hold the
        // previous theme's colours; update() then copies the new ones in. Colours a
        // chart set for itself are left alone.
        const forgetThemeColors = (options, stale) => {
          for (const [key, value] of Object.entries(options)) {
            if (value && typeof value === 'object' && !Array.isArray(value)) {
              forgetThemeColors(value, stale);
            } else if (/color$/i.test(key) && stale.includes(value)) {
              delete options[key];
            }
          }
        };

        const refresh = () => {
          const stale = applied;
          apply();
          for (const chart of Object.values(Chart.instances)) {
            forgetThemeColors(chart.config.options.scales || {}, stale);
            chart.update('none');
          }
        };

        apply();
        new MutationObserver(refresh).observe(root, {
          attributes: true,
          attributeFilter: ['data-bs-theme', 'dir'],
        });
        // The web font may arrive after the first draw; redraw so labels use it.
        document.fonts?.addEventListener('loadingdone', refresh);

        // Helpers for the page's own chart code.
        // eslint-disable-next-line unicorn/no-global-object-property-assignment
        globalThis.lteChartTheme = { cssVar, alpha, areaFill, refresh };
      })();
    </script>
    <!--end::Chart.js theme preset-->

    <!-- Chart.js -->
    <script>
      // NOTICE!! DO NOT USE ANY OF THIS JAVASCRIPT
      // IT'S ALL JUST JUNK FOR DEMO
      // ++++++++++++++++++++++++++++++++++++++++++

      const { areaFill } = globalThis.lteChartTheme;

      new Chart(document.querySelector('#revenue-chart'), {
        type: 'line',
        data: {
          labels: ["Jan '23", "Feb '23", "Mar '23", "Apr '23", "May '23", "Jun '23", "Jul '23"],
          datasets: [
            {
              label: 'Digital Goods',
              data: [28, 48, 40, 19, 86, 27, 90],
              borderColor: '#0d6efd',
              backgroundColor: areaFill('#0d6efd'),
              pointBackgroundColor: '#0d6efd',
              fill: true,
              tension: 0.4,
            },
            {
              label: 'Electronics',
              data: [65, 59, 80, 81, 56, 55, 40],
              borderColor: '#20c997',
              backgroundColor: areaFill('#20c997'),
              pointBackgroundColor: '#20c997',
              fill: true,
              tension: 0.4,
            },
          ],
        },
        options: {
          plugins: {
            legend: {
              display: false,
            },
            tooltip: {
              callbacks: {
                title: ([item]) =>
                  `${new Date(2023, item.dataIndex).toLocaleString('en', { month: 'long' })} 2023`,
              },
            },
          },
          scales: {
            y: {
              beginAtZero: true,
            },
          },
        },
      });
    </script>

    <!-- jsvectormap -->
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/jsvectormap.min.js"
      integrity="sha256-yjoBT8ZtgknE2gcA8yvWExzw8LsIAfj6/r/XAw889Qw="
      crossorigin="anonymous"
    ></script>
    <script
      src="https://cdn.jsdelivr.net/npm/jsvectormap@1.7.0/dist/maps/world.js"
      integrity="sha256-3jwsIc9jvdlaTPxHelZqSxiVedrrJhV+jssQEAAiTt0="
      crossorigin="anonymous"
    ></script>

    <!-- jsvectormap -->
    <script>
      // World map by jsVectorMap
      new jsVectorMap({
        selector: '#world-map',
        map: 'world',
      });

      // Sparkline charts
      const sparkline = (selector, data) =>
        new Chart(document.querySelector(selector), {
          type: 'line',
          data: {
            labels: data.map((value, index) => index + 1),
            datasets: [
              {
                data,
                borderColor: '#DCE6EC',
                backgroundColor: 'rgba(220, 230, 236, 0.3)',
                pointBackgroundColor: '#DCE6EC',
                fill: true,
              },
            ],
          },
          options: {
            layout: { padding: { top: 2 } },
            plugins: {
              legend: { display: false },
              tooltip: {
                displayColors: false,
                callbacks: { title: () => '' },
              },
            },
            scales: {
              x: { display: false },
              y: { display: false, min: 0 },
            },
          },
        });

      sparkline('#sparkline-1', [1000, 1200, 920, 927, 931, 1027, 819, 930, 1021]);
      sparkline('#sparkline-2', [515, 519, 520, 522, 652, 810, 370, 627, 319, 630, 921]);
      sparkline('#sparkline-3', [15, 19, 20, 22, 33, 27, 31, 27, 19, 30, 21]);
    </script>
    <!--end::Script-->
  </body>
  <!--end::Body-->
</html>
