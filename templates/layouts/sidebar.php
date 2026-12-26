      <?php
if(!defined('_KHANG')){
    die('truy cap khong hop le');
}
?>


      <!--begin::Sidebar-->
      <aside class="app-sidebar bg-body-secondary shadow" data-bs-theme="dark">
          <!--begin::Sidebar Brand-->
          <div class="sidebar-brand">
              <!--begin::Brand Link-->
              <a href="<?php echo _HOST_URL; ?>" class="brand-link">
                  <!--begin::Brand Image-->
                  <img src="./templates/assets/image/adminlogo.png" alt="AdminLTE Logo"
                      class="brand-image opacity-75 shadow" />
                  <!--end::Brand Image-->
                  <!--begin::Brand Text-->
                  <span class="brand-text fw-light">Kyan Marketing</span>
                  <!--end::Brand Text-->
              </a>
              <!--end::Brand Link-->
          </div>
          <!--end::Sidebar Brand-->
          <!--begin::Sidebar Search-->
          <div class="sidebar-search" role="search">
              <label for="sidebar-search-input" class="visually-hidden">Filter menu</label>
              <input type="search" id="sidebar-search-input" class="form-control form-control-sm"
                  placeholder="Filter menu…" autocomplete="off" data-lte-toggle="sidebar-search"
                  data-lte-target="#navigation" />
              <p class="fs-7 text-secondary mt-2 mb-0" data-lte-search-empty role="status" hidden>
                  No matching pages.
              </p>
          </div>
          <!--end::Sidebar Search-->
          <!--begin::Sidebar Wrapper-->
          <div class="sidebar-wrapper">
              <nav class="mt-2" aria-label="Main navigation">
                  <!--begin::Sidebar Menu-->
                  <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" data-accordion="false"
                      id="navigation">
                      <li class="nav-item menu-open">
                          <a href="<?php echo _HOST_URL; ?>" class="nav-link active">
                              <i class="nav-icon bi bi-speedometer"></i>
                              <p>
                                  Dashboard

                              </p>
                          </a>

                      </li>


                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-box-seam-fill"></i>
                              <p>
                                  Khóa học
                                  <i class="nav-arrow bi bi-chevron-right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="?module=course&action=list" class="nav-link">
                                      <i class="nav-icon bi bi-circle"></i>
                                      <p>Danh sách</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="?module=course&action=add" class="nav-link">
                                      <i class="nav-icon bi bi-circle"></i>
                                      <p>Thêm khóa học mới</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="?module=course_category&action=list" class="nav-link">
                                      <i class="nav-icon bi bi-circle"></i>
                                      <p>Lĩnh vực</p>
                                  </a>
                              </li>

                          </ul>
                      </li>
                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-clipboard-fill"></i>
                              <p>
                                  Quản lý tài khoản
                                  <i class="nav-arrow bi bi-chevron-right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="?module=users&action=list" class="nav-link">
                                      <i class="nav-icon bi bi-circle"></i>
                                      <p>Danh sách tài khoản</p>
                                  </a>
                              </li>
                              <li class="nav-item">
                                  <a href="?module=users&action=add" class="nav-link">
                                      <i class="nav-icon bi bi-circle"></i>
                                      <p>Tạo mới tài khoản</p>
                                  </a>
                              </li>

                          </ul>
                      </li>


                      <li class="nav-item">
                          <a href="#" class="nav-link">
                              <i class="nav-icon bi bi-pencil-square"></i>
                              <p>
                                  Quản lý học viên
                                  <i class="nav-arrow bi bi-chevron-right"></i>
                              </p>
                          </a>
                          <ul class="nav nav-treeview">
                              <li class="nav-item">
                                  <a href="?module=students" class="nav-link">
                                      <i class="nav-icon bi bi-circle"></i>
                                      <p>Danh sách</p>
                                  </a>
                              </li>

                          </ul>
                      </li>

                  </ul>
                  <!--end::Sidebar Menu-->

              </nav>
          </div>
          <!--end::Sidebar Wrapper-->
      </aside>
      <!--end::Sidebar-->