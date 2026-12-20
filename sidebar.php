      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark" data-enable-persistence="true">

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
          <a href="./index.php  " class="brand-link">
            <!--begin::Brand Image-->
            <img
              src="assets/img/Logo Drumband-Ku.png"
              alt="Logo DrumBand-Ku"
              class="brand-image opacity-75 shadow"
            />
            <!--end::Brand Image-->
            <!--begin::Brand Text-->
            <span class="brand-text fw-light">DrumBand-Ku</span>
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
                  <li class="nav-item">
                    <a href="dashboard.php" class="nav-link">
                      <i class="nav-icon bi bi-house"></i>
                      <p>Home</p>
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
                        Peminjaman
                        <i class="nav-arrow bi bi-chevron-right"></i>
                      </p>
                    </a>

                    <ul class="nav nav-treeview ps-3">
                      <li class="nav-item">
                        <a href="formPeminjaman.php" class="nav-link">
                          <i class="nav-icon bi bi-pencil-square"></i>
                          <p>Form Peminjaman</p>
                        </a>
                      </li>

                      <li class="nav-item">
                        <a href="riwayatPeminjaman.php" class="nav-link">
                          <i class="nav-icon bi bi-circle"></i>
                          <p>Riwayat Peminjaman</p>
                        </a>
                      </li>

                      <li class="nav-item">
                        <a href="ketentuanPeminjaman.php" class="nav-link">
                          <i class="nav-icon bi bi-circle"></i>
                          <p>SOP Peminjaman</p>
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
            data-lte-toggle="treeview"
            data-accordion="false"
            id="settings-navigation"
          >
            <li class="nav-item" data-menu-key="pengaturan">
              <a href="#" class="nav-link">
                <i class="nav-icon bi bi-gear"></i>
                <p>
                  Pengaturan
                  <i class="nav-arrow bi bi-chevron-right"></i>
                </p>
              </a>

              <ul class="nav nav-treeview ps-3">
                <li class="nav-item">
                  <a href="pengaturanProfile.php" class="nav-link">
                    <i class="nav-icon bi bi-person-fill-gear"></i>
                    <p>Pengaturan Profile</p>
                  </a>
                </li>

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
