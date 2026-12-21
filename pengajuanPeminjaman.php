<?php
  session_start();

  if (empty($_SESSION['nama']) || empty($_SESSION['email']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: index.php');
    exit;
  }

  ob_start();
  require_once('koneksi.php');
  ob_end_clean();

  // Warna lencana untuk tiap status
  $warnaStatus = [
    'Menunggu' => 'text-bg-warning',
    'Disetujui' => 'text-bg-success',
    'Ditolak' => 'text-bg-danger',
    'Menunggu Kembali' => 'text-bg-info',
    'Dikembalikan' => 'text-bg-secondary',
  ];

  // Konfirmasi pengembalian: status jadi Dikembalikan, stok dipinjam dikurangi
  if (isset($_POST['aksi'], $_POST['id_peminjaman']) && $_POST['aksi'] === 'kembali') {
    $id_peminjaman = (int) $_POST['id_peminjaman'];

    mysqli_begin_transaction($conn);

    $stmt = mysqli_prepare(
      $conn,
      "SELECT ID_ALAT, JUMLAH FROM tb_peminjaman
       WHERE ID_PEMINJAMAN = ? AND STATUS = 'Menunggu Kembali' FOR UPDATE"
    );
    mysqli_stmt_bind_param($stmt, "i", $id_peminjaman);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_bind_result($stmt, $id_alat, $jumlah);
    $ada = mysqli_stmt_fetch($stmt);
    mysqli_stmt_close($stmt);

    if ($ada) {
      $stmt = mysqli_prepare($conn, "UPDATE tb_alat SET DIPINJAM = GREATEST(DIPINJAM - ?, 0) WHERE ID_ALAT = ?");
      mysqli_stmt_bind_param($stmt, "ii", $jumlah, $id_alat);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);

      $stmt = mysqli_prepare($conn, "UPDATE tb_peminjaman SET STATUS = 'Dikembalikan' WHERE ID_PEMINJAMAN = ?");
      mysqli_stmt_bind_param($stmt, "i", $id_peminjaman);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_close($stmt);

      mysqli_commit($conn);
    } else {
      mysqli_rollback($conn);
    }

    header('Location: pengajuanPeminjaman.php?tab=pengembalian&status=dikembalikan');
    exit;
  }

  // Setuju / tolak pengajuan (hanya yang masih Menunggu)
  if (isset($_POST['aksi'], $_POST['id_peminjaman'])) {
    $id_peminjaman = (int) $_POST['id_peminjaman'];
    $statusBaru = $_POST['aksi'] === 'setuju' ? 'Disetujui' : ($_POST['aksi'] === 'tolak' ? 'Ditolak' : '');

    if ($id_peminjaman > 0 && $statusBaru !== '') {
      $hasilStatus = strtolower($statusBaru);

      mysqli_begin_transaction($conn);

      // Ambil pengajuan yang masih Menunggu
      $stmt = mysqli_prepare(
        $conn,
        "SELECT ID_ALAT, JUMLAH FROM tb_peminjaman
         WHERE ID_PEMINJAMAN = ? AND STATUS = 'Menunggu' FOR UPDATE"
      );
      mysqli_stmt_bind_param($stmt, "i", $id_peminjaman);
      mysqli_stmt_execute($stmt);
      mysqli_stmt_bind_result($stmt, $id_alat, $jumlah);
      $ada = mysqli_stmt_fetch($stmt);
      mysqli_stmt_close($stmt);

      if ($ada && $statusBaru === 'Disetujui') {
        // Cek stok, lalu tambah jumlah yang sedang dipinjam
        $stmt = mysqli_prepare($conn, "SELECT TERSEDIA FROM tb_alat WHERE ID_ALAT = ? FOR UPDATE");
        mysqli_stmt_bind_param($stmt, "i", $id_alat);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_bind_result($stmt, $tersedia);
        mysqli_stmt_fetch($stmt);
        mysqli_stmt_close($stmt);

        if ($jumlah > $tersedia) {
          $ada = false;
          $hasilStatus = 'stokkurang';
        } else {
          $stmt = mysqli_prepare($conn, "UPDATE tb_alat SET DIPINJAM = DIPINJAM + ? WHERE ID_ALAT = ?");
          mysqli_stmt_bind_param($stmt, "ii", $jumlah, $id_alat);
          mysqli_stmt_execute($stmt);
          mysqli_stmt_close($stmt);
        }
      }

      if ($ada) {
        $stmt = mysqli_prepare(
          $conn,
          "UPDATE tb_peminjaman SET STATUS = ? WHERE ID_PEMINJAMAN = ?"
        );
        mysqli_stmt_bind_param($stmt, "si", $statusBaru, $id_peminjaman);
        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
        mysqli_commit($conn);
      } else {
        mysqli_rollback($conn);
      }

      header('Location: pengajuanPeminjaman.php?status=' . $hasilStatus);
      exit;
    }
  }

  // Tabel yang ditampilkan: persetujuan (default) atau pengembalian
  $tab = (($_GET['tab'] ?? '') === 'pengembalian') ? 'pengembalian' : 'persetujuan';

  // Tabel persetujuan: pengajuan yang belum diproses, terbaru di atas
  $pengajuan = mysqli_query(
    $conn,
    "SELECT p.ID_PEMINJAMAN, u.nama_lengkap, a.NAMA_ALAT, p.JUMLAH,
            p.TANGGAL_PINJAM, p.TANGGAL_KEMBALI, p.KEPERLUAN, p.STATUS
     FROM tb_peminjaman p
     JOIN tb_alat a ON p.ID_ALAT = a.ID_ALAT
     LEFT JOIN tb_user u ON p.EMAIL_PEMINJAM = u.email
     WHERE p.STATUS = 'Menunggu'
     ORDER BY p.ID_PEMINJAMAN DESC"
  );

  // Tabel pengembalian: peminjam sudah mengajukan pengembalian, menunggu konfirmasi admin
  $pengembalian = mysqli_query(
    $conn,
    "SELECT p.ID_PEMINJAMAN, u.nama_lengkap, a.NAMA_ALAT, p.JUMLAH,
            p.TANGGAL_PINJAM, p.TANGGAL_KEMBALI, p.KEPERLUAN, p.STATUS
     FROM tb_peminjaman p
     JOIN tb_alat a ON p.ID_ALAT = a.ID_ALAT
     LEFT JOIN tb_user u ON p.EMAIL_PEMINJAM = u.email
     WHERE p.STATUS = 'Menunggu Kembali'
     ORDER BY p.ID_PEMINJAMAN DESC"
  );
?>

<!doctype html>
<html lang="en">
  <!--begin::Head-->
  <head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <title>AdminLTE v4 | Daftar Pengajuan</title>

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
                <h1 class="mb-0 fs-3">Daftar Pengajuan</h1>
              </div>
              <div class="col-sm-6">
                <nav aria-label="breadcrumb">
                  <ol class="breadcrumb float-sm-end">
                    <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Daftar Pengajuan</li>
                  </ol>
                </nav>
              </div>
            </div>
          </div>
        </div>
        <!--end::App Content Header-->
        <!--begin::App Content-->
        <div class="app-content">
          <div class="container-fluid">

            <?php if (isset($_GET['status']) && $_GET['status'] === 'disetujui'): ?>
              <div class="alert alert-success" role="alert">Pengajuan peminjaman disetujui.</div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] === 'ditolak'): ?>
              <div class="alert alert-danger" role="alert">Pengajuan peminjaman ditolak.</div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] === 'dikembalikan'): ?>
              <div class="alert alert-success" role="alert">Pengembalian alat dikonfirmasi.</div>
            <?php elseif (isset($_GET['status']) && $_GET['status'] === 'stokkurang'): ?>
              <div class="alert alert-danger" role="alert">Pengajuan tidak bisa disetujui karena jumlah alat yang tersedia tidak mencukupi.</div>
            <?php endif; ?>

            <div class="btn-group mb-3" role="group" aria-label="Pilih tabel">
              <a
                href="pengajuanPeminjaman.php?tab=persetujuan"
                class="btn <?= $tab === 'persetujuan' ? 'btn-primary' : 'btn-outline-primary' ?>"
              >Pengajuan Peminjaman</a>
              <a
                href="pengajuanPeminjaman.php?tab=pengembalian"
                class="btn <?= $tab === 'pengembalian' ? 'btn-primary' : 'btn-outline-primary' ?>"
              >Pengajuan Pengembalian</a>
            </div>

            <?php if ($tab === 'persetujuan'): ?>
            <div class="card mb-4">
              <div class="card-header">
                <h3 class="card-title">Pengajuan Peminjaman</h3>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead>
                      <tr class="table-secondary text-center">
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (mysqli_num_rows($pengajuan) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($pengajuan)): ?>
                          <tr class="align-middle">
                            <td><?= htmlspecialchars($row['nama_lengkap'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['NAMA_ALAT']) ?></td>
                            <td><?= $row['JUMLAH'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['TANGGAL_PINJAM'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($row['TANGGAL_KEMBALI'])) ?></td>
                            <td><?= htmlspecialchars($row['KEPERLUAN']) ?></td>
                            <td>
                              <span class="badge <?= $warnaStatus[$row['STATUS']] ?? 'text-bg-secondary' ?>">
                                <?= htmlspecialchars($row['STATUS']) ?>
                              </span>
                            </td>
                            <td class="text-center">
                              <?php if ($row['STATUS'] === 'Menunggu'): ?>
                                <form method="POST" action="pengajuanPeminjaman.php" class="d-flex gap-2 justify-content-center">
                                  <input type="hidden" name="id_peminjaman" value="<?= $row['ID_PEMINJAMAN'] ?>" />
                                  <button type="submit" name="aksi" value="setuju" class="btn btn-success btn-sm">Setuju</button>
                                  <button type="submit" name="aksi" value="tolak" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                              <?php elseif ($row['STATUS'] === 'Menunggu Kembali'): ?>
                                <form method="POST" action="pengajuanPeminjaman.php">
                                  <input type="hidden" name="id_peminjaman" value="<?= $row['ID_PEMINJAMAN'] ?>" />
                                  <button type="submit" name="aksi" value="kembali" class="btn btn-primary btn-sm">Konfirmasi Kembali</button>
                                </form>
                              <?php else: ?>
                                -
                              <?php endif; ?>
                            </td>
                          </tr>
                        <?php endwhile; ?>
                      <?php else: ?>
                        <tr>
                          <td colspan="8" class="text-center">Tidak ada pengajuan yang menunggu persetujuan.</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>

            <?php else: ?>
            <div class="card mb-4">
              <div class="card-header">
                <h3 class="card-title">Pengajuan Pengembalian</h3>
              </div>
              <div class="card-body">
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead>
                      <tr class="table-secondary text-center">
                        <th>Peminjam</th>
                        <th>Alat</th>
                        <th>Jumlah</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Keperluan</th>
                        <th>Status</th>
                        <th>Aksi</th>
                      </tr>
                    </thead>
                    <tbody>
                      <?php if (mysqli_num_rows($pengembalian) > 0): ?>
                        <?php while ($row = mysqli_fetch_assoc($pengembalian)): ?>
                          <tr class="align-middle">
                            <td><?= htmlspecialchars($row['nama_lengkap'] ?? '-') ?></td>
                            <td><?= htmlspecialchars($row['NAMA_ALAT']) ?></td>
                            <td><?= $row['JUMLAH'] ?></td>
                            <td><?= date('d/m/Y', strtotime($row['TANGGAL_PINJAM'])) ?></td>
                            <td><?= date('d/m/Y', strtotime($row['TANGGAL_KEMBALI'])) ?></td>
                            <td><?= htmlspecialchars($row['KEPERLUAN']) ?></td>
                            <td>
                              <span class="badge <?= $warnaStatus[$row['STATUS']] ?? 'text-bg-secondary' ?>">
                                <?= htmlspecialchars($row['STATUS']) ?>
                              </span>
                            </td>
                            <td class="text-center">
                              <?php if ($row['STATUS'] === 'Menunggu'): ?>
                                <form method="POST" action="pengajuanPeminjaman.php" class="d-flex gap-2 justify-content-center">
                                  <input type="hidden" name="id_peminjaman" value="<?= $row['ID_PEMINJAMAN'] ?>" />
                                  <button type="submit" name="aksi" value="setuju" class="btn btn-success btn-sm">Setuju</button>
                                  <button type="submit" name="aksi" value="tolak" class="btn btn-danger btn-sm">Tolak</button>
                                </form>
                              <?php elseif ($row['STATUS'] === 'Menunggu Kembali'): ?>
                                <form method="POST" action="pengajuanPeminjaman.php">
                                  <input type="hidden" name="id_peminjaman" value="<?= $row['ID_PEMINJAMAN'] ?>" />
                                  <button type="submit" name="aksi" value="kembali" class="btn btn-primary btn-sm">Konfirmasi Kembali</button>
                                </form>
                              <?php else: ?>
                                -
                              <?php endif; ?>
                            </td>
                          </tr>
                        <?php endwhile; ?>
                      <?php else: ?>
                        <tr>
                          <td colspan="8" class="text-center">Tidak ada pengembalian yang menunggu konfirmasi.</td>
                        </tr>
                      <?php endif; ?>
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
            <?php endif; ?>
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