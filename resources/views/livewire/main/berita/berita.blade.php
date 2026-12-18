<div>
    <div class="container content-space-t-4 content-space-t-lg-4 content-space-b-1 content-space-b-md-1">
        <div class="w-md-75 w-lg-50 text-center mx-md-auto">
            <h1 class="display-4">Berita</h1>
            <p class="lead">Seputar Masjid Baitul Khaliq</p>
        </div>
    </div>
    <div class="container content-space-b-1">
        <form class="mb-7">
            <div class="input-group">
                <input type="text" class="form-control" wire:model="search" placeholder="Cari Berita...">
                <button class="btn btn-primary"><i class="bi-search"></i></button>
            </div>
        </form>
        <div class="row gx-lg-7">
            @foreach($news as $result)
            <div class="col-sm-6 col-lg-4 mb-5">
                    <a class="card card-flush h-100 aos-init aos-animate" href="/berita/{{ $result->slug }}" data-aos="fade-up">
                        <img class="card-img img-news" src="{{ asset('storage/'.$result->foto) }}" alt="{{ $result->judul }}">
                        <div class="card-body">
                            <h4 class="card-title text-inherit">{{ Str::limit($result->judul, 34) }}</h4>
                            <p class="card-text text-body">{!! Str::limit(strip_tags($result->deskripsi), $limit = 83, $end = '...') !!}</p>
                            <span class="card-subtitle text-body">Baca Selengkapnya <i class="fa-light fa-arrow-right me-1"></i></span>
                        </div>
                    </a>
                </div>
            @endforeach
        </div>
        {{ $news->links('vendor.livewire.bootstrap') }}
    </div>
</div>
