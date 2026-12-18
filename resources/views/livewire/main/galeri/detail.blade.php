<div>
    <div class="container content-space-t-3 content-space-t-lg-4 content-space-b-2">
        <div class="row">
            <div class="col-lg-7 mb-7 mb-lg-0">
                <div class="row">
                    @foreach($details as $item)
                    <div class="col-6 mb-4">
                        <img class="img-fluid rounded-2" src="{{ asset('storage/'.$item->foto) }}" alt="{{ $result->judul }}" loading="lazy">
                    </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-5">
                <div class="ps-lg-4">
                    <div class="mb-6">
                        <h1>{{ $result->judul }}</h1>
                        {!! $result->deskripsi !!}
                    </div>
                    <hr class="my-5">
                    <dl class="row">
                        <dt class="col-sm-4">Share</dt>
                        <dd class="col-sm-8">
                            <ul class="list-inline mb-0">
                                <li class="list-inline-item">
                                    <a class="btn btn-soft-secondary btn-xs btn-icon" href="http://www.facebook.com/sharer.php?u={{ url()->full() }}" onclick="if (!window.__cfRLUnblockHandlers) return false; window.open(this.href, 'facebookwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                                        <i class="bi-facebook"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="btn btn-soft-secondary btn-xs btn-icon" href="http://twitter.com/intent/tweet?text={{ $result->judul }}%0AKlik%20untuk%20baca%20%3A%0A{{ url()->full() }}" onclick="window.open(this.href, 'twitterwindow','left=20,top=20,width=600,height=300,toolbar=0,resizable=1'); return false;">
                                        <i class="bi-twitter"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="btn btn-soft-secondary btn-xs btn-icon" href="https://api.whatsapp.com/send/?phone&text={{ url()->full() }}" onclick="window.open(this.href, 'whatsappwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                                        <i class="bi-whatsapp"></i>
                                    </a>
                                </li>
                                <li class="list-inline-item">
                                    <a class="btn btn-soft-secondary btn-xs btn-icon" href="https://t.me/share/url?url={{ url()->full() }}" onclick="window.open(this.href, 'telegramwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                                        <i class="bi-telegram"></i>
                                    </a>
                                </li>
                            </ul>
                        </dd>
                    </dl>
                </div>
            </div>
        </div>
    </div>
    <div class="container content-space-b-2 content-space-b-lg-3">
        <div class="w-md-75 w-lg-50 text-center mx-md-auto mb-5 mb-md-9">
            <h2>Galeri Lainnya</h2>
        </div>
        <div class="row">
            @foreach($galleries->whereNotIn('id',$result->id) as $item)
            <div class="col-sm-6 col-lg-4 mb-5">
                <a class="card card-flush h-100 aos-init aos-animate" href="/galeri/{{ $item->slug }}" data-aos="fade-up">
                    <img class="card-img img-news" src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->judul }}">
                    <div class="card-body">
                        <h4 class="card-title text-inherit">{{ Str::limit($item->judul, 34) }}</h4>
                        <p class="card-text text-body">{!! Str::limit(strip_tags($item->deskripsi), $limit = 83, $end = '...') !!}</p>
                        <span class="card-subtitle text-body">Baca Selengkapnya <i class="fa-light fa-arrow-right me-1"></i></span>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
    </div>
</div>
