<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Tentang Masjid</div>
                    <div class="fw-medium text-muted">Masjid Baitul Khaliq</div>
                </div>
                <div class="col-6 text-end">
                    {{--<div class="btn-group my-2">
                        <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-success"><i class="fa-solid fa-plus me-2"></i> Tambah</a>
                    </div>--}}
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded row g-0 block-fx-shadow">
            <ul class="nav nav-tabs nav-tabs-block flex-md-column col-md-2">
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start {{ $type == 'profil' ? 'active' : null }}" wire:click="changemount('profil')">
                        <i class="fa-solid fa-fw fa-home opacity-50 me-1 d-none d-sm-inline-block"></i> Profil
                    </button>
                </li>
                <li class="nav-item d-md-flex flex-md-column">
                    <button class="nav-link text-md-start {{ $type == 'logo' ? 'active' : null }}" wire:click="changemount('logo')">
                        <i class="fa-solid fa-fw fa-mosque opacity-50 me-1 d-none d-sm-inline-block"></i> Logo
                    </button>
                </li>
            </ul>
            <div class="tab-content col-md-10">
                <div class="block-content tab-pane {{ $type == 'profil' ? 'active' : null }}">
                    <div class="row">
                        <div class="col-6">
                            <h4 class="fw-semibold">Profil Masjid</h4>
                        </div>
                        <div class="col-6 text-end">
                            @if(Request::is('admin/about/profil/edit'))
                            <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-primary btn-sm" wire:click="submit">
                                <i class="fa-solid fa-check me-2"></i> Submit
                            </a>
                            @else
                            <a href="/admin/about/profil/edit" class="btn rounded-pill btn-hero {{ $result ? 'btn-warning' : 'btn-success' }} btn-sm">
                                @if($result)
                                <i class="fa-solid fa-pencil-alt me-2"></i> Edit
                                @else
                                <i class="fa-solid fa-plus me-2"></i> Tambah
                                @endif
                            </a>
                            @endif
                        </div>
                    </div>
                    @if($result)
                    <img src="{{ asset('storage/'.$result->masjid) }}" style="height: 300px;object-fit: contain;">
                    <p class="fs-sm">
                        {!! $result->deskripsi !!}
                    </p>
                    @endif
                </div>
                <div class="block-content tab-pane {{ $type == 'logo' ? 'active' : null }}">
                    <div class="row">
                        <div class="col-6">
                            <h4 class="fw-semibold">Logo Masjid</h4>
                        </div>
                        <div class="col-6 text-end">
                            @if(Request::is('admin/about/logo/edit'))
                            <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-primary btn-sm" wire:click="submit">
                                <i class="fa-solid fa-check me-2"></i> Submit
                            </a>
                            @else
                            <a href="/admin/about/logo/edit" class="btn rounded-pill btn-hero {{ $result ? 'btn-warning' : 'btn-success' }} btn-sm">
                                @if($result)
                                <i class="fa-solid fa-pencil-alt me-2"></i> Edit
                                @else
                                <i class="fa-solid fa-plus me-2"></i> Tambah
                                @endif
                            </a>
                            @endif
                        </div>
                    </div>
                    @if($result)
                    <img src="{{ asset('storage/'.$result->icon) }}" style="height: 300px;object-fit: contain;">
                    <p class="fs-sm">
                        {!! $result->makna_logo !!}
                    </p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
