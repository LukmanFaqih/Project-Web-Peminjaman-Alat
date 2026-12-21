<?php
  // Data profil untuk navbar
  ob_start();
  require_once('koneksi.php');
  ob_end_clean();

  $hdr_nama   = $_SESSION['nama'] ?? '';
  $hdr_role   = (($_SESSION['role'] ?? '') === 'admin') ? 'Admin DrumHub' : 'User DrumHub';
  $hdr_foto   = '';
  $hdr_banner = '';

  if (isset($conn) && ($_SESSION['role'] ?? '') !== 'admin' && isset($_SESSION['email'])) {
    $hdr_stmt = mysqli_prepare(
      $conn,
      "SELECT nama_lengkap, foto, banner FROM tb_user WHERE email = ? LIMIT 1"
    );

    if ($hdr_stmt) {
      mysqli_stmt_bind_param($hdr_stmt, "s", $_SESSION['email']);
      mysqli_stmt_execute($hdr_stmt);
      $hdr_data = mysqli_fetch_assoc(mysqli_stmt_get_result($hdr_stmt));
      mysqli_stmt_close($hdr_stmt);

      if ($hdr_data) {
        $hdr_nama   = $hdr_data['nama_lengkap'] ?: $hdr_nama;
        $hdr_foto   = $hdr_data['foto'] ?? '';
        $hdr_banner = $hdr_data['banner'] ?? '';
      }
    }
  }
?>
<!--begin::Tema tambahan-->
<script src="tema.js"></script>
<!--end::Tema tambahan-->
<nav class="app-header navbar navbar-expand bg-body">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Start Navbar Links-->
        <!--begin::Start Navbar Links-->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-lte-toggle="sidebar" href="#" role="button" aria-label="Toggle sidebar">
          <i class="bi bi-list"></i>
        </a>
      </li>
    </ul>
    <!--end::Start Navbar Links-->
    <!--end::Start Navbar Links-->

    <!--begin::Navbar Search-->
    <!--end::Navbar Search-->

    <!--begin::End Navbar Links-->
    <ul class="navbar-nav ms-auto">
      <!--begin::Search (small screens: the field above is hidden, so link to the search page)-->
      <!-- <li class="nav-item d-xl-none">
        <a class="nav-link" href="./pages/search-results.html" aria-label="Search">
          <i class="bi bi-search" aria-hidden="true"></i>
        </a>
      </li> -->
      <!--end::Search-->
      <!--begin::Messages Dropdown Menu-->
      <!--end::Messages Dropdown Menu-->

      <!--begin::Notifications Dropdown Menu-->
      <!--end::Notifications Dropdown Menu-->

      <!--begin::Language Menu-->
      <!-- Markup only: swapping the locale is the application's job. The docs
      Recipes page shows how to wire this to a real locale switch. -->
      <!--end::Language Menu-->

      <!--begin::Fullscreen Toggle-->
      <!--end::Fullscreen Toggle-->

      <!--begin::Color Mode Toggle (#6010)-->
      <!--end::Color Mode Toggle-->

      <!--begin::User Menu Dropdown-->
      <li class="nav-item dropdown user-menu">
        <a href="#" class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
          <?php if ($hdr_foto != ''): ?>
            <img
              src="uploads/profil/<?= htmlspecialchars($hdr_foto) ?>"
              class="user-image rounded-circle shadow object-fit-cover"
              alt="Foto profil"
            />
          <?php else: ?>
            <span class="user-image rounded-circle shadow bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center fw-bold">
              <?= strtoupper(substr($hdr_nama, 0, 1)) ?>
            </span>
          <?php endif; ?>
          <span class="d-none d-xl-inline">
            <?= htmlspecialchars($hdr_nama) ?>
          </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <!--begin::User Image-->
          <li>
            <!-- Banner -->
            <div
              class="position-relative rounded-top <?= $hdr_banner == '' ? 'bg-primary-subtle' : '' ?>"
              style="height: 80px"
            >
              <?php if ($hdr_banner != ''): ?>
                <img
                  src="uploads/banner/<?= htmlspecialchars($hdr_banner) ?>"
                  class="w-100 h-100 object-fit-cover rounded-top"
                  alt="Banner profil"
                />
              <?php endif; ?>

              <!-- Foto profil (tengah, menumpuk di tepi bawah banner) -->
              <div class="position-absolute top-100 start-50 translate-middle rounded-circle bg-body p-1">
                <?php if ($hdr_foto != ''): ?>
                  <img
                    src="uploads/profil/<?= htmlspecialchars($hdr_foto) ?>"
                    class="rounded-circle object-fit-cover d-block"
                    style="width: 72px; height: 72px"
                    alt="Foto profil"
                  />
                <?php else: ?>
                  <div
                    class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
                    style="width: 72px; height: 72px; font-size: 2rem"
                    aria-hidden="true"
                  >
                    <?= strtoupper(substr($hdr_nama, 0, 1)) ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>

            <!-- Nama dan role (di bawah foto profil) -->
            <div class="text-center pt-5 pb-3 px-3">
              <h6 class="fw-bold mb-0 text-break"><?= htmlspecialchars($hdr_nama) ?></h6>
              <small class="text-secondary"><?= $hdr_role ?></small>
            </div>
          </li>
          <!--end::User Image-->
          <!--begin::Menu Footer-->
          <li class="user-footer">
            <a href="profile.php" class="btn btn-outline-secondary">Profile</a>
            <!--
        Sign out with a POST, never a GET link: in your app, wrap this
        button in <form method="post" action="/logout"> with your CSRF
        token. It is a plain button here because the static demo host
        rejects POST requests.
      -->
            <a href="logout.php" class="btn btn-outline-danger float-end">Log Out</a>
          </li>
          <!--end::Menu Footer-->
        </ul>
      </li>
      <!--end::User Menu Dropdown-->
    </ul>
    <!--end::End Navbar Links-->
  </div>
  <!--end::Container-->
</nav>