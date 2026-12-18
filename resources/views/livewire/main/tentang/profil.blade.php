<div>
    <div class="container content-space-t-4 content-space-t-lg-4">
        <div class="w-lg-75 text-center mx-lg-auto">
            <div class="mb-5 mb-md-10">
                <h1 class="display-4">Profil Masjid</h1>
            </div>
        </div>
    </div>
    <img src="{{ asset('storage/'.$profil->masjid) }}" class="w-100">
    <div class="border-top mx-auto" style="max-width: 25rem;"></div>
    <div class="container content-space-1 content-space-lg-1">
        {!! $profil->deskripsi !!}
    </div>
</div>
