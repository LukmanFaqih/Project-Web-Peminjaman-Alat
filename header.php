<!--begin::Tema tambahan-->
<script src="tema.js"></script>
<!--end::Tema tambahan-->
<nav class="app-header navbar navbar-expand bg-body">
  <!--begin::Container-->
  <div class="container-fluid">
    <!--begin::Start Navbar Links-->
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
          <img
            src="./assets/img/user2-160x160.jpg"
            class="user-image rounded-circle shadow"
            alt="Alexander Pierce"
          />
          <span class="d-none d-xl-inline">
            <?php
              echo $_SESSION['nama'];
            ?>
          </span>
        </a>
        <ul class="dropdown-menu dropdown-menu-lg dropdown-menu-end">
          <!--begin::User Image-->
          <li class="user-header text-bg-primary">
            <img
              src="./assets/img/user2-160x160.jpg"
              class="rounded-circle shadow"
              alt="Alexander Pierce"
            />
            <p>
              Alexander Pierce - Web Developer
              <small>Member since Nov. 2023</small>
            </p>
          </li>
          <!--end::User Image-->
          <!--begin::Menu Body-->
          <li class="user-body">
            <!--begin::Row-->
            <!--end::Row-->
          </li>
          <!--end::Menu Body-->
          <!--begin::Menu Footer-->
          <li class="user-footer">
            <a href="profile.php" class="btn btn-outline-secondary">Profile</a>
            <!--
        Sign out with a POST, never a GET link: in your app, wrap this
        button in <form method="post" action="/logout"> with your CSRF
        token. It is a plain button here because the static demo host
        rejects POST requests.
      -->
            <a href="logout.php" class="btn btn-outline-danger float-end">Sign out</a>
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