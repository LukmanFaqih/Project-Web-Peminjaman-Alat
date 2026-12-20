
<div class="row g-3">

  <!-- Profile Sidebar -->
  <div class="col-md-4">

    <div class="card">
      <div class="card-body text-center">

        <div
          class="rounded-circle bg-primary-subtle text-primary d-inline-flex align-items-center justify-content-center mb-3"
          style="width: 96px; height: 96px; font-size: 2rem"
          aria-hidden="true"
        >
          <?= strtoupper(substr($_SESSION['nama'], 0, 1)) ?>
        </div>

        <h3 class="h5 mb-0">
          <?= htmlspecialchars($_SESSION['nama']) ?>
        </h3>

        <p class="text-secondary mb-0">
          User DrumBand-Ku
        </p>

      </div>
    </div>

  </div>

  <!-- Informasi Profil -->
  <div class="col-md-8">

    <div class="card">

      <div class="card-header d-flex justify-content-between align-items-center">
        <h3 class="card-title">Informasi Profil</h3>

        <a href="pengaturanProfile.php" class="btn btn-primary btn-sm">
          <i class="bi bi-pencil-square me-1"></i>
          Edit Profil
        </a>
      </div>

      <div class="card-body">

        <div class="row mb-3">
          <div class="col-sm-4 text-secondary">Nama</div>
          <div class="col-sm-8">
            <?= htmlspecialchars($_SESSION['nama']) ?>
          </div>
        </div>

        <div class="row mb-3">
          <div class="col-sm-4 text-secondary">
            Asal Sekolah/Organisasi
          </div>
          <div class="col-sm-8">-</div>
        </div>

        <div class="row mb-3">
          <div class="col-sm-4 text-secondary">Alamat</div>
          <div class="col-sm-8">-</div>
        </div>

        <div class="row">
          <div class="col-sm-4 text-secondary">
            Nomor Telepon
          </div>
          <div class="col-sm-8">-</div>
        </div>

      </div>
    </div>

  </div>

</div>
