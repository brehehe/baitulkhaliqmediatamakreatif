<div>
    <footer class="bg-light border-top">
        <div class="container pb-1 pb-lg-5">
            <div class="row content-space-t-2">
                <div class="col-lg-4 col-12">
                    <a class="navbar-brand" href="/">
                        <div class="mb-3" style="margin-top: -40px;">
                            <img src="{{ asset('assets/images/logo.png') }}" style="width: 50%;" alt="Logo Baitul Khaliq">
                        </div>
                    </a>
                </div>
                <div class="col-lg-4 col-12">
                    <h5 class="mb-3">Kontak</h5>
                    <ul class="list-unstyled list-py-1 mb-0">
                        <li><a class="link-sm link-secondary" href="https://goo.gl/maps/{{ $about->maps }}"><i class="bi-geo-alt-fill me-1"></i> {{ $about->alamat }}</a></li>
                        <li><a class="link-sm link-secondary" href="tel:{{ $about->no_telp }}"><i class="bi-telephone-inbound-fill me-1"></i> +{{ $about->no_telp }}</a></li>
                        <li><a class="link-sm link-secondary" href="mailto:{{ $about->email }}"><i class="bi-envelope-fill me-1"></i> {{ $about->email }}</a></li>
                    </ul>
                </div>
                <div class="col-lg-4 col-12">
                    <h5 class="mb-3">Maps</h5>
                    <div>
                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3957.2844272964667!2d112.80415231456153!3d-7.321914294715821!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dd7fa9f3d4e5173%3A0x8401eab51b91827e!2sJl.%20Medayu%20Utara%20XXXD%20No.66%2C%20Medokan%20Ayu%2C%20Kec.%20Rungkut%2C%20Kota%20SBY%2C%20Jawa%20Timur%2060295!5e0!3m2!1sid!2sid!4v1634620372135!5m2!1sid!2sid" class="w-100" style="border-style: solid;border-color: black;border-width: 1px;border-radius: 10px;box-shadow: 6px 6px #888888;" allowfullscreen="false" loading="lazy"></iframe>
                    </div>
                </div>
            </div>
            <div class="border-top my-7"></div>
            <div class="w-md-85 text-lg-center mx-lg-auto">
                <p class="text-muted small">Hak Cipta &copy; {{ now()->year }} | Masjid Baitul Khaliq</p>
            </div>
        </div>
    </footer>
</div>
