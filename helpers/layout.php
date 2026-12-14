<?php

// Kerangka halaman portal (admin & anggota) berbasis AdminLTE.
function layoutAtas($judul,$label,$menu,$akun){
    ?>
    <!doctype html>
    <html lang="id" data-bs-theme="light" data-lte-color-mode="off">
      <!--begin::Head-->
      <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
        <title><?=e($judul)?></title>

        <!--begin::Accessibility Meta Tags-->
        <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=yes" />
        <meta name="color-scheme" content="light" />
        <meta name="theme-color" content="#f2f3f5" />
        <!--end::Accessibility Meta Tags-->

        <!--begin::Accessibility Features-->
        <!-- Skip links will be dynamically added by accessibility.js -->
        <meta name="supported-color-schemes" content="light" />
        <link rel="preload" href="../assets/css/adminlte.css" as="style" />
        <!--end::Accessibility Features-->

        <!--begin::Fonts-->
        <link
          rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/@fontsource/source-sans-3@5.3.0/index.css"
          integrity="sha256-5UwXtC6TaPHCAbVQ59waEAqOssHyhn/twyuLRRWszzo="
          crossorigin="anonymous"
          media="print"
          onload="this.media = 'all'"
        />
        <!--end::Fonts-->

        <!--begin::Third Party Plugin(OverlayScrollbars)-->
        <link
          rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/styles/overlayscrollbars.min.css"
          crossorigin="anonymous"
        />
        <!--end::Third Party Plugin(OverlayScrollbars)-->

        <!--begin::Third Party Plugin(Bootstrap Icons)-->
        <link
          rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css"
          crossorigin="anonymous"
        />
        <!--end::Third Party Plugin(Bootstrap Icons)-->

        <!--begin::Required Plugin(AdminLTE)-->
        <link rel="stylesheet" href="../assets/css/adminlte.css" />
        <!--end::Required Plugin(AdminLTE)-->
      </head>
      <!--end::Head-->
      <!--begin::Body-->
      <body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
        <!--begin::App Wrapper-->
        <div class="app-wrapper">
          <!--begin::Header-->
          <nav class="app-header navbar navbar-expand bg-body">
            <!--begin::Container-->
            <div class="container-fluid">
              <!--begin::Start Navbar Links-->
              <ul class="navbar-nav">
                <li class="nav-item">
                  <a
                    class="nav-link"
                    data-lte-toggle="sidebar"
                    href="#"
                    role="button"
                    aria-label="Buka atau tutup menu"
                  >
                    <i class="bi bi-list"></i>
                  </a>
                </li>
              </ul>
              <!--end::Start Navbar Links-->

              <!--begin::End Navbar Links-->
              <ul class="navbar-nav ms-auto">
                <!--begin::User Name-->
                <li class="nav-item">
                  <span class="nav-link"><?=e($akun['nama'])?></span>
                </li>
                <!--end::User Name-->
                <!--begin::Logout-->
                <li class="nav-item">
                  <form method="post" action="../logout.php">
                    <?php kolomToken(); ?>
                    <button class="btn btn-outline-danger">Keluar</button>
                  </form>
                </li>
                <!--end::Logout-->
              </ul>
              <!--end::End Navbar Links-->
            </div>
            <!--end::Container-->
          </nav>
          <!--end::Header-->
          <!--begin::Sidebar-->
          <aside class="app-sidebar bg-body-secondary shadow">
            <!--begin::Sidebar Brand-->
            <div class="sidebar-brand">
              <a href="./" class="brand-link">
                <span class="brand-text fw-light">SWAPLY</span>
              </a>
            </div>
            <!--end::Sidebar Brand-->
            <!--begin::Sidebar Wrapper-->
            <div class="sidebar-wrapper">
              <nav class="mt-2" aria-label="Menu <?=e($label)?>">
                <!--begin::Sidebar Menu-->
                <ul
                  class="nav sidebar-menu flex-column"
                  data-lte-toggle="treeview"
                  data-accordion="false"
                  id="navigation"
                >
                  <?php foreach($menu as $p=>$judul){ ?>
                  <li class="nav-item">
                    <a href="./?page=<?=e($p)?>" class="nav-link">
                      <p><?=e($judul)?></p>
                    </a>
                  </li>
                  <?php } ?>
                </ul>
                <!--end::Sidebar Menu-->
              </nav>
            </div>
            <!--end::Sidebar Wrapper-->
          </aside>
          <!--end::Sidebar-->
          <!--begin::App Main-->
    <?php
}

function layoutBawah($label){
    ?>
          <!--end::App Main-->
          <!--begin::Footer-->
          <footer class="app-footer">Swaply · <?=e($label)?></footer>
          <!--end::Footer-->
        </div>
        <!--end::App Wrapper-->
        <!--begin::Script-->
        <!--begin::Third Party Plugin(OverlayScrollbars)-->
        <script
          src="https://cdn.jsdelivr.net/npm/overlayscrollbars@2.16.0/browser/overlayscrollbars.browser.es6.min.js"
          crossorigin="anonymous"
        ></script>
        <!--end::Third Party Plugin(OverlayScrollbars)--><!--begin::Required Plugin(popperjs for Bootstrap 5)-->
        <script
          src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
          crossorigin="anonymous"
        ></script>
        <!--end::Required Plugin(popperjs for Bootstrap 5)--><!--begin::Required Plugin(Bootstrap 5)-->
        <script
          src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
          crossorigin="anonymous"
        ></script>
        <!--end::Required Plugin(Bootstrap 5)--><!--begin::Required Plugin(AdminLTE)-->
        <script src="../assets/js/adminlte.js"></script>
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
        <!--end::Script-->
      </body>
      <!--end::Body-->
    </html>
    <?php
}
