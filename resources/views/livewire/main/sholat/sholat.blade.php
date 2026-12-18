<div>
    <div class="container content-space-t-4 content-space-t-lg-4">
        <div class="w-lg-75 text-center mx-lg-auto">
            <div class="mb-5 mb-md-10">
                <h1 class="display-4">Jadwal Sholat</h1>
                <span class="text-cap">Masjid Baitul Khaliq</span>
            </div>
        </div>
    </div>
    <div class="container content-space-b-lg-2">
        <div class="w-100 mx-lg-auto">
            <div class="table-responsive">
                <table class="table text-center table-bordered table-striped">
                    <tbody>
                        <tr>
                            <td>Imsak</td>
                            <td>{{ $sholat['data']['timings']['Imsak'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Subuh</td>
                            <td>{{ $sholat['data']['timings']['Fajr'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Duha</td>
                            <td>{{ $sholat['data']['timings']['Sunrise'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Dzuhur</td>
                            <td>{{ $sholat['data']['timings']['Dhuhr'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Ashar</td>
                            <td>{{ $sholat['data']['timings']['Asr'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Maghrib</td>
                            <td>{{ $sholat['data']['timings']['Maghrib'] ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td>Isya</td>
                            <td>{{ $sholat['data']['timings']['Isha'] ?? '-' }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <p class="text-black">Lokasi : Surabaya</p>
        </div>
    </div>
</div>
