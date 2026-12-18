<div>
    <div class="container content-space-t-3 content-space-t-lg-4 content-space-b-2">
        <div class="w-lg-65 mx-lg-auto">
            <h1>{{ $result->judul }}</h1>
        </div>
        <div class="my-2 my-sm-5">
            <img class="img-fluid rounded" src="{{ asset('storage/'.$result->foto) }}" alt="{{ $result->judul }}">
        </div>
        <div class="w-lg-65 mx-lg-auto">
            {!! $result->deskripsi !!}
            <div class="row justify-content-sm-between align-items-sm-center mt-5">
                <div class="col-sm mb-2 mb-sm-0">
                    <div class="d-flex align-items-center">
                        <span class="text-cap mb-0 me-2">Share:</span>
                        <a class="btn btn-ghost-secondary btn-sm btn-icon rounded-circle me-2" href="http://www.facebook.com/sharer.php?u={{ url()->full() }}" onclick="if (!window.__cfRLUnblockHandlers) return false; window.open(this.href, 'facebookwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                            <i class="bi-facebook"></i>
                        </a>
                        <a class="btn btn-ghost-secondary btn-sm btn-icon rounded-circle me-2" href="http://twitter.com/intent/tweet?text={{ $result->judul }}%0AKlik%20untuk%20baca%20%3A%0A{{ url()->full() }}" onclick="window.open(this.href, 'twitterwindow','left=20,top=20,width=600,height=300,toolbar=0,resizable=1'); return false;">
                            <i class="bi-twitter"></i>
                        </a>
                        <a class="btn btn-ghost-secondary btn-sm btn-icon rounded-circle me-2" href="https://api.whatsapp.com/send/?phone&text={{ url()->full() }}" onclick="window.open(this.href, 'whatsappwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                            <i class="bi-whatsapp"></i>
                        </a>
                        <a class="btn btn-ghost-secondary btn-sm btn-icon rounded-circle me-2" href="https://t.me/share/url?url={{ url()->full() }}" onclick="window.open(this.href, 'telegramwindow','left=20,top=20,width=600,height=700,toolbar=0,resizable=1'); return false;">
                            <i class="bi-telegram"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="w-lg-75 border-top content-space-2 mx-lg-auto">
            <div class="mb-3 mb-sm-5">
                <h2>Berita Lainnya</h2>
            </div>
            <div class="row">
                @foreach($news->whereNotIn('id',$result->id) as $item)
                <div class="col-md-6">
                    <div class="border-bottom h-100 py-5">
                        <a href="/berita/{{ $item->slug }}">
                            <div class="row justify-content-between">
                                <div class="col-6">
                                    <h4 class="mb-0">
                                        <span class="text-inherit">{{ Str::limit($item->judul, 45) }}</span>
                                    </h4>
                                </div>
                                <div class="col-5">
                                    <img class="img-fluid rounded" src="{{ asset('storage/'.$item->foto) }}" alt="{{ $item->judul }}" style="height: 87px; object-fit: cover; object-position: center center;">
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @section('styles')
    <style type="text/css">
        strong {
            color: black;
        }
    </style>
    @endsection
</div>
