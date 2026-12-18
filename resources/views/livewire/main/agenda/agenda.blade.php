<div>
    <div class="container content-space-t-4 content-space-t-lg-4">
        <div class="w-lg-75 text-center mx-lg-auto">
            <div class="mb-5 mb-md-10">
                <h1 class="display-4">Agenda Kegiatan</h1>
                <span class="text-cap">Acara Yang Akan Terlaksana</span>
            </div>
        </div>
    </div>
    <div class="container content-space-1 content-space-lg-1">
        <div class="w-lg-75 mx-lg-auto">
            <div class="row">
                @foreach($agendas as $result)
                <div class="col-md-6 mb-3 mb-md-5">
                    <div class="pe-md-4">
                        <h4>{{ $result->judul }}</h4>
                        @if($result->tanggal)
                        <i class="fa-light fa-calendar fa-fw me-1"></i> {{ $result->tanggal }}
                        <br>
                        @endif
                        <i class="fa-light fa-clock fa-fw me-1"></i> {{ $result->jam }}
                        <br>
                        <i class="fa-light fa-user fa-fw me-1"></i> {{ $result->ustadz }}
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
