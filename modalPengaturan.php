
<!-- Settings Modal -->
<div
    class="modal fade"
    id="settingsModal"
    tabindex="-1"
    aria-labelledby="settingsModalLabel"
    aria-hidden="true"
>
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable modal-fullscreen-lg-down h-75">
        <div class="modal-content h-100">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title" id="settingsModalLabel">Pengaturan</h5>

                <button
                type="button"
                class="btn-close"
                data-bs-dismiss="modal"
                aria-label="Close"
                ></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body p-0 d-flex">
                <div class="row g-0 flex-grow-1 w-100">

                <!-- Settings Navigation -->
                    <div class="col-md-3 bg-body-tertiary border-end p-3 d-flex flex-column">
                        <p class="text-secondary small fw-semibold">PENGATURAN</p>

                        <div class="nav nav-pills flex-column gap-1" role="tablist" style="--bs-nav-link-color: var(--bs-body-color); --bs-nav-link-hover-color: var(--bs-body-color);">
                            <button
                                class="nav-link active text-start"
                                type="button"
                                data-bs-toggle="pill"
                                data-bs-target="#settingsProfile"
                                role="tab"
                                >
                                <i class="bi bi-person-fill-gear me-2"></i>
                                Profil
                            </button>

                            <button
                                class="nav-link text-start"
                                type="button"
                                data-bs-toggle="pill"
                                data-bs-target="#settingsTheme"
                                role="tab"
                            >
                                <i class="bi bi-palette me-2"></i>
                                Tema
                            </button>
                        </div>

                        <!-- Logout -->
                        <div class="mt-auto">
                            <hr>

                            <a href="logout.php" class="nav-link text-danger">
                                <i class="bi bi-box-arrow-right me-2"></i>
                                Log Out
                            </a>
                        </div>
                    </div>

                    <!-- Settings Content -->
                    <div class="col-md-9 p-4">
                        <div class="tab-content">

                            <!-- Profile -->
                            <div
                                class="tab-pane fade show active"
                                id="settingsProfile"
                                role="tabpanel"
                            >
                                <h4>Pengaturan Profil</h4>
                                <p class="text-secondary">Kelola informasi akun.</p>

                                <div
                                class="tab-pane fade show active"
                                id="settingsProfile"
                                role="tabpanel"
                                >
                                <?php include('profileContent.php'); ?>
                            </div>
                            </div>

                            <!-- Theme -->
                            <div
                                class="tab-pane fade"
                                id="settingsTheme"
                                role="tabpanel"
                            >
                                <h4>Pengaturan Tema</h4>

                                <p class="text-secondary">
                                Pilih tampilan yang kamu inginkan.
                                </p>

                                <div class="d-flex flex-wrap gap-2">
                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    data-bs-theme-value="light"
                                    aria-pressed="false"
                                >
                                    <i class="bi bi-sun me-1"></i>
                                    Terang
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    data-bs-theme-value="dark"
                                    aria-pressed="false"
                                >
                                    <i class="bi bi-moon me-1"></i>
                                    Gelap
                                </button>

                                <button
                                    type="button"
                                    class="btn btn-outline-secondary"
                                    data-bs-theme-value="auto"
                                    aria-pressed="false"
                                >
                                    <i class="bi bi-circle-half me-1"></i>
                                    Otomatis
                                </button>
                                </div>

                                <h6 class="mt-4">Tema Warna</h6>

<div class="d-flex flex-wrap gap-2">
    <button type="button" class="btn btn-outline-secondary" data-tema-value="jade" aria-pressed="false">
        <i class="bi bi-palette me-1"></i>
        Jade Pebble Morning
    </button>

    <button type="button" class="btn btn-outline-secondary" data-tema-value="neutral" aria-pressed="false">
        <i class="bi bi-palette me-1"></i>
        Neutral Elegance
    </button>

    <button type="button" class="btn btn-outline-secondary" data-tema-value="arctic" aria-pressed="false">
        <i class="bi bi-palette me-1"></i>
        Arctic Reflection
    </button>
</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
