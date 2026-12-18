<div>
    <div class="container content-space-t-4 content-space-t-lg-4">
        <div class="w-lg-75 text-center mx-lg-auto">
            <div class="mb-5 mb-md-10">
                <h1 class="display-4">Makna Logo</h1>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="w-lg-75 text-center mx-lg-auto">
            <img src="{{ asset('storage/'.$logo->icon) }}" style="width: 400px">
        </div>
    </div>
    <div class="container content-space-1 content-space-lg-1">
        {!! $logo->makna_logo !!}
    </div>
    @section('styles')
    <style type="text/css">
        strong {
            color: black;
        }
    </style>
    @endsection
</div>
