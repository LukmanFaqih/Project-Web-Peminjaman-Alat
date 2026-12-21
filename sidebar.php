      <?php $isAdmin = (($_SESSION['role'] ?? '') === 'admin'); ?>
      <aside class="app-sidebar bg-body-secondary shadow" data-enable-persistence="true">

        <script>
          (() => {
            const STORAGE_KEY = 'drumband-treeview-state';

            // Membaca status menu
            function getStates() {
              try {
                return JSON.parse(localStorage.getItem(STORAGE_KEY)) || {};
              } catch {
                return {};
              }
            }

            // Menyimpan status menu
            function saveState(item, isOpen) {
              const key = item.dataset.menuKey;
              if (!key) return;

              const states = getStates();
              states[key] = isOpen;

              try {
                localStorage.setItem(STORAGE_KEY, JSON.stringify(states));
              } catch {}
            }

            // Menyimpan ketika submenu dibuka
            document.addEventListener('expanded.lte.treeview', (event) => {
              const item = event.target;
              if (item instanceof Element) {
                const menu = item.closest('.nav-item[data-menu-key]');
                if (menu) saveState(menu, true);
              }
            });

            // Menyimpan ketika submenu ditutup
            document.addEventListener('collapsed.lte.treeview', (event) => {
              const item = event.target;
              if (item instanceof Element) {
                const menu = item.closest('.nav-item[data-menu-key]');
                if (menu) saveState(menu, false);
              }
            });

            // Mengembalikan status ketika halaman dimuat
            document.addEventListener('DOMContentLoaded', () => {
              const states = getStates();

              document.querySelectorAll('.sidebar-menu .nav-item[data-menu-key]')
                .forEach((item) => {
                  const submenu = item.querySelector(':scope > .nav-treeview');
                  if (!submenu) return;

                  const isOpen = states[item.dataset.menuKey] === true;

                  item.classList.toggle('menu-open', isOpen);

                  item.querySelector(':scope > .nav-link')
                    ?.setAttribute('aria-expanded', String(isOpen));

                  submenu.style.display = isOpen ? 'block' : 'none';
                });
            });
          })();
        </script>

        <!--begin::Sidebar Brand-->
        <div class="sidebar-brand">
          <!--begin::Brand Link-->
          <a href="" class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="assets/img/Logo DrumHub.png"
              alt="Logo DrumHub"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">DrumHub</span>
            <!--end::Brand Text-->
          </a>
          <!--end::Brand Link-->
        </div>
        <!--end::Sidebar Brand-->
        <!--begin::Sidebar Search-->
        <div class="sidebar-search" role="search">
          <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
          <input
            type="search"
            id="sidebar-search-input"
            class="form-control form-control-sm"
            placeholder="Filter menu…"
            autocomplete="off"
            data-lte-toggle="sidebar-search"
            data-lte-target="#navigation"
          />
          <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
            No matching pages.
          </p>
        </div>
        <!--end::Sidebar Search-->
        <!--begin::Sidebar Wrapper-->
        <div class="sidebar-wrapper d-flex flex-column">
          <nav class="mt-2" aria-label="Main navigation">
            <!--begin::Sidebar Menu-->
            <ul
              class="nav sidebar-menu flex-column"
              data-lte-toggle="treeview"
              data-accordion="false"
              id="navigation"
            >
              <li class="menu-open">
                <ul class="nav nav-treeview">
                  <!-- Home -->
                  <!-- <li class="nav-item">
                    <a href="home.php" class="nav-link">
                      <i class="nav-icon bi bi-house"></i>
                      <p>Home</p>
                    </a>
                  </li> -->

                  <!-- Dashboard -->
                  <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                      <i class="nav-icon bi bi-newspaper"></i>
                      <p>Dashboard</p>
                    </a>
                  </li>
                  
                  <!-- Profile -->
                  <li class="nav-item">
                    <a href="profile.php" class="nav-link">
                      <i class="nav-icon bi bi-people"></i>
                      <p>Profile</p>
                    </a>
                  </li>

                  <!-- Daftar Alat -->
                  <li class="nav-item">
                    <a href="alat.php" class="nav-link">
                      <i class="nav-icon bi bi-music-note-list"></i>
                      <p>Daftar Alat</p>
                    </a>
                  </li>

                  <!-- Peminjaman -->
                  <li class="nav-item" data-menu-key="peminjaman">
                    <a href="#" class="nav-link">
                      <i class="nav-icon bi bi-door-open"></i>
                      <p>
                        Pengajuan
                        <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                    </a>

                    <ul class="nav nav-treeview ps-3">
                      <?php if ($isAdmin): ?>
                      <li class="nav-item">
                        <a href="pengajuanPeminjaman.php" class="nav-link">
                          <i class="nav-icon bi bi-card-checklist"></i>
                          <p>Daftar Pengajuan</p>
                        </a>
                      </li>
                      <?php else: ?>
                      <li class="nav-item">
                        <a href="formPeminjaman.php" class="nav-link">
                          <i class="nav-icon bi bi-pencil-square"></i>
                          <p>Form Peminjaman</p>
                        </a>
                      </li>
                      <?php endif; ?>

                      <li class="nav-item">
                        <a href="riwayatPeminjaman.php" class="nav-link">
                          <i class="nav-icon bi bi-clock-history"></i>
                          <p>Riwayat</p>
                        </a>
                      </li>

                      <li class="nav-item">
                        <a href="ketentuanPeminjaman.php" class="nav-link">
                          <i class="nav-icon bi bi-clipboard2-check"></i>
                          <p>Ketentuan</p>
                        </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>
            </ul>
          </nav>
        </div>

        <!-- Menu Pengaturan -->
        <nav class="mt-auto border-top pt-2">
          <ul
            class="nav sidebar-menu flex-column"
            id="settings-navigation"
          >
            <li class="nav-item">
              <button type="button" class="nav-link w-100 text-start text-body" data-bs-toggle="modal" data-bs-target="#settingsModal">
                <i class="nav-icon bi bi-gear"></i>
                <p>Pengaturan</p>
              </button>
            </li>

              <ul class="nav nav-treeview ps-3">
                <?php if (!$isAdmin): ?>
                <li class="nav-item">
                  <a href="pengaturanProfile.php" class="nav-link">
                    <i class="nav-icon bi bi-person-fill-gear"></i>
                    <p>Pengaturan Profile</p>
                  </a>
                </li>
                <?php endif; ?>

                <li class="nav-item">
                  <a href="pengaturanTema" class="nav-link">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Pengaturan Tema</p>
                  </a>
                </li>

                <li class="nav-item">
                  <a href="logout.php" class="nav-link">
                    <i class="nav-icon bi bi-circle"></i>
                    <p>Logout</p>
                  </a>
                </li>
              </ul>
            </li>
          </ul>
        </nav>
        <!--end::Sidebar Wrapper-->
      </aside>
