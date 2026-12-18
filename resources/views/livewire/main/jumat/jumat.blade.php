<div>
    <div class="container content-space-t-4 content-space-t-lg-4">
        <div class="w-lg-75 text-center mx-lg-auto">
            <div class="mb-5 mb-md-10">
                <h1 class="display-4">Jadwal Jum'at</h1>
                <span class="text-cap">Tanggal, Imam, Khotib, Muadzin dan Bilal</span>
            </div>
        </div>
    </div>
    <div class="container content-space-b-2">
        <div class="table-responsive">
            <table class="table table-nowrap table-bordered">
                <thead class="thead-light">
                    <tr>
                        <th>Tanggal</th>
                        <th>Imam</th>
                        <th>Khatib</th>
                        <th>Muadzin</th>
                        <th>Bilal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jumats as $result)
                    <tr>
                        <td>{{ $result->tanggal }}</td>
                        <td>{{ $result->imam }}</td>
                        <td>{{ $result->khatib }}</td>
                        <td>{{ $result->muadzin }}</td>
                        <td>{{ $result->bilal }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
