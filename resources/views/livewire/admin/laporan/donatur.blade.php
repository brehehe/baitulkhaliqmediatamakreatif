<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Laporan Donatur</div>
                    <div class="fw-medium text-muted">Masjid Baitul Khaliq</div>
                </div>
                <div class="col-6 text-end">
                    {{--<div class="btn-group my-2">
                        <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-success"><i class="fa-solid fa-plus me-2"></i> Tambah</a>
                    </div>--}}
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Form Donatur</h3>
            </div>
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Nama <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" placeholder="Nama" wire:model.defer="nama">
                                @error('nama')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Alamat <span class="text-secondary">*Optional</span></label>
                                <input type="text" class="form-control @error('alamat') is-invalid @enderror" placeholder="Alamat" wire:model.defer="alamat">
                                @error('alamat')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Uang <span class="text-secondary">*Optional</span></label>
                                <input type="text" class="form-control @error('uang') is-invalid @enderror" id="rupiah" placeholder="Uang" wire:model.defer="uang">
                                @error('uang')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Material <span class="text-secondary">*Optional</span></label>
                                <input type="text" class="form-control" placeholder="Material" wire:model.defer="material">
                                @error('material')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Keterangan <span class="text-secondary">*Optional</span></label>
                                <input type="text" class="form-control" placeholder="Material" wire:model.defer="material">
                                @error('keterangan')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @if(!$data_id)
                    <button class="btn rounded-pill btn-hero btn-success btn-sm w-100" type="submit">
                        <i class="fa-solid fa-plus fa-plus me-2"></i> Tambah
                    </button>
                    @else
                    <div class="row">
                        <div class="col-6">
                            <button class="btn rounded-pill btn-hero btn-alt-secondary btn-sm w-100" type="button" wire:click="clear">
                                <i class="fa-solid fa-plus fa-x me-2"></i> Batal
                            </button>
                        </div>
                        <div class="col-6">
                            <button class="btn rounded-pill btn-hero btn-warning btn-sm w-100" type="submit">
                                <i class="fa-solid fa-plus fa-pencil-alt me-2"></i> Perbarui
                            </button>
                        </div>
                    </div>
                    @endif
                </form>
            </div>
        </div>
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Donatur</h3>
            </div>
            <div class="block-content">
                @include('livewire.admin.components.show-search')
            </div>
            <div class="table-responsive">
                <table class="table table-bordered table-striped table-vcenter">
                    <thead>
                        <tr>
                            <th class="text-center">
                                #
                            </th>
                            <th>Nama</th>
                            <th>Alamat</th>
                            <th>Uang</th>
                            <th>Material</th>
                            <th>Keterangan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($donors as $result)
                        <tr>
                            <td class="text-center font-size-sm">
                                <strong>{{ $donors->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                            </td>
                            <td class="font-size-sm">
                                {{ $result->nama }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->alamat }}
                            </td>
                            <td class="font-size-sm">
                                @currency($result->uang)
                            </td>
                            <td class="font-size-sm">
                                {{ $result->material }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->keterangan }}
                            </td>
                            <td class="text-center font-size-sm">
                                <a href="javascript:void(0)" class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit" wire:click="edit({{ $result->id }})">
                                    <i class="fa-solid fa-pen-to-square"></i>
                                </a>
                                <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete({{ $result->id }})" class="btn btn-pill btn-sm btn-danger btn-air-danger" data-toggle="tooltip" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <!-- Footer -->
            <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                <div class="row">
                    <div class="col-6 d-flex align-item-center">
                        Showing {{ $donors->firstItem() }} to {{ $donors->lastItem() }} out of {{ $donors->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $donors->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
    <script type="text/javascript">
    var rupiah = document.getElementById("rupiah");
    rupiah.addEventListener("keyup", function(e) {
        rupiah.value = convertRupiah(this.value, "Rp. ");
    });
    rupiah.addEventListener('keydown', function(event) {
        return isNumberKey(event);
    });

    function convertRupiah(angka, prefix) {
        var number_string = angka.replace(/[^,\d]/g, "").toString(),
            split = number_string.split(","),
            sisa = split[0].length % 3,
            rupiah = split[0].substr(0, sisa),
            ribuan = split[0].substr(sisa).match(/\d{3}/gi);

        if (ribuan) {
            separator = sisa ? "." : "";
            rupiah += separator + ribuan.join(".");
        }

        rupiah = split[1] != undefined ? rupiah + "," + split[1] : rupiah;
        return prefix == undefined ? rupiah : rupiah ? prefix + rupiah : "";
    }

    function isNumberKey(evt) {
        key = evt.which || evt.keyCode;
        if (key != 188 // Comma
            &&
            key != 8 // Backspace
            &&
            key != 17 && key != 86 & key != 67 // Ctrl c, ctrl v
            &&
            (key < 48 || key > 57) // Non digit
        ) {
            evt.preventDefault();
            return;
        }
    }

    </script>
    @endpush
</div>
