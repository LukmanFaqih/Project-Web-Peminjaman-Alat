<?php
  ob_start();
  require_once('koneksi.php');
  ob_end_clean();

  $profile = null;

  if (isset($conn) && isset($_SESSION['email'])) {
    $stmt = mysqli_prepare(
      $conn,
      "SELECT nama_lengkap, email, organisasi, alamat, nomor_hp, foto, banner
       FROM tb_user
       WHERE email = ?
       LIMIT 1"
    );

    if ($stmt) {
      mysqli_stmt_bind_param($stmt, "s", $_SESSION['email']);
      mysqli_stmt_execute($stmt);

      $hasil = mysqli_stmt_get_result($stmt);
      $profile = mysqli_fetch_assoc($hasil);

      mysqli_stmt_close($stmt);
    }
  }

  $nama = $profile['nama_lengkap'] ?? $_SESSION['nama'];
  $email = $profile['email'] ?? ($_SESSION['email'] ?? '-');
  $organisasi = $profile['organisasi'] ?? '-';
  $alamat = $profile['alamat'] ?? '-';
  $nomor_hp = $profile['nomor_hp'] ?? '-';
  $foto = $profile['foto'] ?? '';
  $banner = $profile['banner'] ?? '';
?>

<div class="card">

  <div class="card-header d-flex justify-content-between align-items-center">
    <h3 class="card-title">Profil Saya</h3>

    <?php if (($_SESSION['role'] ?? '') !== 'admin'): ?>
    <a href="pengaturanProfile.php" class="btn btn-primary btn-sm ms-auto">
      <i class="bi bi-pencil-square me-1"></i>
      Edit
    </a>
    <?php endif; ?>
  </div>

  <!-- Banner + Foto Profil -->
  <div
    class="position-relative <?= $banner == '' ? 'bg-primary-subtle' : '' ?>"
    style="height: 200px"
  >

    <?php if ($banner != ''): ?>
      <img
        src="uploads/banner/<?= htmlspecialchars($banner) ?>"
        class="w-100 h-100 object-fit-cover"
        alt="Banner profil"
      />
    <?php endif; ?>

    <div class="position-absolute top-100 start-0 ms-4 translate-middle-y rounded-circle bg-body p-1">
      <?php if ($foto != ''): ?>
        <img
          src="uploads/profil/<?= htmlspecialchars($foto) ?>"
          class="rounded-circle object-fit-cover d-block"
          style="width: 160px; height: 160px"
          alt="Foto profil"
        />
      <?php else: ?>
        <div
          class="rounded-circle bg-primary-subtle text-primary d-flex align-items-center justify-content-center"
          style="width: 160px; height: 160px; font-size: 4rem"
          aria-hidden="true"
        >
          <?= strtoupper(substr($nama, 0, 1)) ?>
        </div>
      <?php endif; ?>
    </div>

  </div>

  <div class="card-body">

    <!-- Nama -->
    <div style="padding-top: 88px">
      <h2 class="fw-bold mb-0">
        <?= htmlspecialchars($nama) ?>
      </h2>

      <p class="text-secondary mb-0">
        User DrumHub
      </p>
    </div>

    <hr>

    <!-- Data Pengguna -->
    <div class="row mb-3">
      <div class="col-sm-3 text-secondary">Nama Lengkap</div>
      <div class="col-sm-9">
        <?= htmlspecialchars($nama) ?>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-3 text-secondary">Email</div>
      <div class="col-sm-9">
        <?= htmlspecialchars($email) ?>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-3 text-secondary">
        Sekolah/Organisasi
      </div>
      <div class="col-sm-9">
        <?= htmlspecialchars($organisasi) ?>
      </div>
    </div>

    <div class="row mb-3">
      <div class="col-sm-3 text-secondary">
        Nomor Telepon
      </div>
      <div class="col-sm-9">
        <?= htmlspecialchars($nomor_hp) ?>
      </div>
    </div>

    <div class="row">
      <div class="col-sm-3 text-secondary">Alamat</div>
      <div class="col-sm-9">
        <?= htmlspecialchars($alamat) ?>
      </div>
    </div>

  </div>

</div>