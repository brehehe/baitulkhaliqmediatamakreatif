<div>
    <div class="container content-space-t-4 content-space-t-lg-4">
        <div class="w-lg-75 text-center mx-lg-auto">
            <div class="mb-5 mb-md-10">
                <h1 class="display-4">Laporan Infaq</h1>
                <span class="text-cap">Sedekah membersihkan dosa, seperti air memadamkan api.</span>
            </div>
        </div>
    </div>
    <div class="container content-space-b-2">
        <div class="table-responsive">
            <table class="table table-nowrap table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Infaq</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($infaqs as $result)
                    <tr>
                        <td>{{ $result->tanggal }}</td>
                        <td>{{ $result->infaq }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
