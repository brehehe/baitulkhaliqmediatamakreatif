<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Jadwal Jum'at</div>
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
                <h3 class="block-title">Form Jum'at</h3>
            </div>
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('tanggal') is-invalid @enderror" placeholder="Tanggal" wire:model.defer="tanggal">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Contoh : 22 Oktober 2021</span>
                                @error('tanggal')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Imam <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('imam') is-invalid @enderror" placeholder="Imam" wire:model.defer="imam">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Contoh : Ustadz Imam</span>
                                @error('imam')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Khatib <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('khatib') is-invalid @enderror" placeholder="Khatib" wire:model.defer="khatib">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Contoh : Ustadz Salam</span>
                                @error('khatib')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Muadzin <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('muadzin') is-invalid @enderror" placeholder="Muadzin" wire:model.defer="muadzin">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Contoh : Bpk Rofi'</span>
                                @error('muadzin')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Bilal <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('bilal') is-invalid @enderror" placeholder="Bilal" wire:model.defer="bilal">
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Contoh : Bpk Andre</span>
                                @error('bilal')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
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
                <h3 class="block-title">Table Jum'at</h3>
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
                            <th>Tanggal</th>
                            <th>Imam</th>
                            <th>Khatib</th>
                            <th>Muadzin</th>
                            <th>Bilal</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($jumats as $result)
                        <tr>
                            <td class="text-center font-size-sm">
                                <strong>{{ $jumats->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                            </td>
                            <td class="font-size-sm">
                                {{ $result->tanggal }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->imam }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->khatib }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->muadzin }}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->bilal }}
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
                        Showing {{ $jumats->firstItem() }} to {{ $jumats->lastItem() }} out of {{ $jumats->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $jumats->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
