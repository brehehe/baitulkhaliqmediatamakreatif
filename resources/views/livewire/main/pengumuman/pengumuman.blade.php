<div>
    <div class="container content-space-t-4 content-space-t-lg-4 content-space-b-1 content-space-b-md-1">
        <div class="w-md-75 w-lg-50 text-center mx-md-auto">
            <h1 class="display-4">Pengumuman</h1>
            <p class="text-cap">PEMBERITAHUAN RESMI TENTANG MASJID</p>
        </div>
    </div>
    <div class="container content-space-b-1">
        <form class="mb-7">
            <div class="input-group">
                <input type="text" class="form-control" wire:model="search" placeholder="Cari Pengumuman...">
                <button class="btn btn-primary"><i class="bi-search"></i></button>
            </div>
        </form>
        <div class="row gx-lg-7">
            @foreach($announcements as $result)
            <div class="col-md-6 mb-3 mb-md-5">
                <div class="pe-md-4">
                    <a href="/pengumuman/{{ $result->slug }}">
                        <h4>{{ $result->judul }}</h4>
                        <p class="text-muted">
                            {!! Str::limit(strip_tags($result->pesan), $limit = 80, $end = '...') !!}
                        </p>
                        <span class="text-body">Baca Selengkapnya <i class="fa-light fa-arrow-right me-1"></i></span>
                    </a>
                </div>
            </div>
            @endforeach
        </div>
        {{ $announcements->links('vendor.livewire.bootstrap') }}
    </div>
</div>
