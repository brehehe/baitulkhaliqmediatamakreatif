<div>
    <nav id="sidebar">
        <div class="bg-header-dark">
            <div class="content-header bg-white-5">
                <a class="fw-semibold text-white tracking-wide" href="/admin">
                    <span class="smini-visible">
                        A<span class="opacity-75">P</span>
                    </span>
                    <span class="smini-hidden">
                        Admin<span class="opacity-75">Panel</span>
                    </span>
                </a>
                <div>
                    <button class="btn btn-sm btn-alt-secondary" data-toggle="class-toggle" data-target="#dark-mode-toggler" data-class="far fa" onclick="Dashmix.layout('dark_mode_toggle');">
                        <i class="far fa-moon" id="dark-mode-toggler"></i>
                    </button>
                    <button class="btn btn-sm btn-alt-secondary d-lg-none" data-toggle="layout" data-action="sidebar_close">
                        <i class="fa fa-times-circle"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="js-sidebar-scroll">
            <div class="content-side">
                <ul class="nav-main">
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin') ? 'active' : '' }}" href="/admin">
                            <i class="nav-main-link-icon fa-solid fa-house-user"></i>
                            <span class="nav-main-link-name">Dashboard</span>
                        </a>
                    </li>
                    <li class="nav-main-heading">Menu</li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/about/*') ? 'active' : '' }}" href="/admin/about/profil">
                            <i class="nav-main-link-icon fa-solid fa-mosque"></i>
                            <span class="nav-main-link-name">Tentang Masjid</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/agenda') ? 'active' : '' }}" href="/admin/agenda">
                            <i class="nav-main-link-icon fa-solid fa-calendar-day"></i>
                            <span class="nav-main-link-name">Agenda Kegiatan</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/jumat') ? 'active' : '' }}" href="/admin/jumat">
                            <i class="nav-main-link-icon fa-solid fa-house-day"></i>
                            <span class="nav-main-link-name">Jadwal Jum'at</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/berita/*') ? 'active' : '' }}" href="/admin/berita/data">
                            <i class="nav-main-link-icon fa-solid fa-newspaper"></i>
                            <span class="nav-main-link-name">Berita</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/galeri/*') ? 'active' : '' }}" href="/admin/galeri/data">
                            <i class="nav-main-link-icon fa-solid fa-photo-film"></i>
                            <span class="nav-main-link-name">Galeri</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link nav-main-link-submenu {{ Request::is('admin/laporan/infaq','admin/laporan/donatur') ? 'active' : '' }}" data-toggle="submenu" href="#">
                            <i class="nav-main-link-icon fa-solid fa-file-chart-column"></i>
                            <span class="nav-main-link-name">Laporan</span>
                        </a>
                        <ul class="nav-main-submenu">
                            <li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('admin/laporan/infaq') ? 'active' : '' }}" href="/admin/laporan/infaq">
                                    <span class="nav-main-link-name">Infaq</span>
                                </a>
                            </li>
                            {{--<li class="nav-main-item">
                                <a class="nav-main-link {{ Request::is('admin/laporan/donatur') ? 'active' : '' }}" href="/admin/laporan/donatur">
                                    <span class="nav-main-link-name">Donatur</span>
                                </a>
                            </li>--}}
                        </ul>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/pengumuman/*') ? 'active' : '' }}" href="/admin/pengumuman/data">
                            <i class="nav-main-link-icon fa-solid fa-scroll"></i>
                            <span class="nav-main-link-name">Pengumuman</span>
                        </a>
                    </li>
                    <li class="nav-main-heading">Lainnya</li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/progress/*') ? 'active' : '' }}" href="/admin/progress/data">
                            <i class="nav-main-link-icon fa-solid fa-spinner"></i>
                            <span class="nav-main-link-name">Progress Pembangunan</span>
                        </a>
                    </li>
                    <li class="nav-main-item">
                        <a class="nav-main-link {{ Request::is('admin/konfigurasi') ? 'active' : '' }}" href="/admin/konfigurasi">
                            <i class="nav-main-link-icon fa-solid fa-cogs"></i>
                            <span class="nav-main-link-name">Konfigurasi</span>
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>
</div>
