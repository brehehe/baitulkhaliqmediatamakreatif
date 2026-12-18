<div>
    <header id="header" class="navbar navbar-expand-lg navbar-end navbar-absolute-top navbar-light navbar-show-hide" data-hs-header-options='{"fixMoment": 1000,"fixEffect": "slide"}'>
        <div class="container navbar-topbar" style="justify-content: end;">
            <span id="waktu" style="padding-top: 0.5rem;padding-bottom: 0.5rem;font-size: 15px;"></span>
        </div>
        <div class="container">
            <nav class="js-mega-menu navbar-nav-wrap">
                <a class="navbar-brand" href="/">
                    <img class="navbar-brand-logo" src="{{ asset('assets/images/logo.png') }}" alt="Logo">
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown">
                    <span class="navbar-toggler-default">
                        <i class="bi-list"></i>
                    </span>
                    <span class="navbar-toggler-toggled">
                        <i class="bi-x"></i>
                    </span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <div class="navbar-absolute-top-scroller">
                        <ul class="navbar-nav">
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="/">Beranda</a>
                            </li>
                            {{--<li class="hs-has-sub-menu nav-item">
                                <a id="companyMegaMenu" class="hs-mega-menu-invoker nav-link dropdown-toggle {{ Request::is('bidang/dewan-pengurus','bidang/sekretariat') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Bidang</a>
                                <div class="hs-sub-menu dropdown-menu" style="min-width: 14rem;">
                                    <a class="dropdown-item {{ Request::is('bidang/dewan-pengurus') ? 'active' : '' }}" href="/bidang/dewan-pengurus">Dewan Pengurus</a>
                                    <a class="dropdown-item {{ Request::is('bidang/sekretariat') ? 'active' : '' }}" href="/bidang/sekretariat">Sekretariat</a>
                                </div>
                            </li>--}}
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('jadwal-sholat') ? 'active' : '' }}" href="/jadwal-sholat">Jadwal Sholat</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('berita','berita/*') ? 'active' : '' }}" href="/berita">Berita</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ Request::is('galeri','galeri/*') ? 'active' : '' }}" href="/galeri">Galeri</a>
                            </li>
                            <li class="hs-has-sub-menu nav-item">
                                <a id="companyMegaMenu" class="hs-mega-menu-invoker nav-link dropdown-toggle {{ Request::is('laporan/infaq','laporan/donatur') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Laporan</a>
                                <div class="hs-sub-menu dropdown-menu" style="min-width: 14rem;">
                                    <a class="dropdown-item {{ Request::is('laporan/infaq') ? 'active' : '' }}" href="/laporan/infaq">Infaq</a>
                                    <a class="dropdown-item {{ Request::is('laporan/donatur') ? 'active' : '' }}" href="/laporan/donatur">Donatur</a>
                                </div>
                            </li>
                            <li class="hs-has-sub-menu nav-item">
                                <a id="companyMegaMenu" class="hs-mega-menu-invoker nav-link dropdown-toggle {{ Request::is('tentang/profil','tentang/logo') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Tentang</a>
                                <div class="hs-sub-menu dropdown-menu" style="min-width: 14rem;">
                                    <a class="dropdown-item {{ Request::is('tentang/profil') ? 'active' : '' }}" href="/tentang/profil">Profil</a>
                                    <a class="dropdown-item {{ Request::is('tentang/logo') ? 'active' : '' }}" href="/tentang/logo">Logo</a>
                                </div>
                            </li>
                            <li class="hs-has-sub-menu nav-item">
                                <a id="companyMegaMenu" class="hs-mega-menu-invoker nav-link dropdown-toggle {{ Request::is('progress-pembangunan','pengumuman','agenda-kegiatan','jumat') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">Lainnya</a>
                                <div class="hs-sub-menu dropdown-menu" style="min-width: 14rem;">
                                    <a class="dropdown-item {{ Request::is('progress-pembangunan') ? 'active' : '' }}" href="/progress-pembangunan">Progress Pembangunan</a>
                                    <a class="dropdown-item {{ Request::is('pengumuman') ? 'active' : '' }}" href="/pengumuman">Pengumuman</a>
                                    <a class="dropdown-item {{ Request::is('agenda-kegiatan') ? 'active' : '' }}" href="/agenda-kegiatan">Agenda Kegiatan</a>
                                    <a class="dropdown-item {{ Request::is('jumat') ? 'active' : '' }}" href="/jumat">Jadwal Jum'at</a>
                                </div>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>
        </div>
    </header>
</div>
