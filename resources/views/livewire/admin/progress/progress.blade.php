<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Progress Pembangunan</div>
                    <div class="fw-medium text-muted">Masjid Baitul Khaliq</div>
                </div>
                <div class="col-6 text-end">
                    @if(is_numeric($type))
                    <div class="btn-group my-2">
                        <a href="javascript:void(0)" class="btn rounded-pill btn-hero btn-dark" wire:click="changemount('data')"><i class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Form Progress</h3>
            </div>
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    <div class="row">
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Tanggal" wire:model.defer="created_at" disabled>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-4">
                                <label class="form-label">Keterangan <span class="text-secondary">*Optional</span></label>
                                <textarea class="form-control @error('keterangan') is-invalid @enderror" wire:model.defer="keterangan" placeholder="Keterangan"></textarea>
                                <span class="text-secondary fs-sm"><i class="fa-solid fa-circle-info fa-fw"></i> Contoh : Mulai Bangun Lantai 2</span>
                                @error('keterangan')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>
                    @if($type == 'data')
                    <button class="btn btn-hero btn-success btn-sm w-100" type="submit">
                        <i class="fa-solid fa-plus fa-plus me-2"></i> Tambah
                    </button>
                    @elseif(is_numeric($type))
                    <button class="btn btn-hero btn-warning btn-sm w-100" type="submit">
                        <i class="fa-solid fa-pencil-alt fa-pencil-alt me-2"></i> Perbarui
                    </button>
                    @endif
                </form>
            </div>
        </div>
        @if($type == 'data')
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Progress</h3>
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
                            <th>Keterangan</th>
                            <th>Total Foto</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($progress as $result)
                        <tr>
                            <td class="text-center font-size-sm">
                                <strong>{{ $progress->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                            </td>
                            <td class="font-size-sm">
                                {{ \Carbon\Carbon::createFromTimestamp(strtotime($result->created_at))->isoFormat('dddd, DD MMMM Y'); }}
                            </td>
                            <td class="font-size-sm">
                                {!! $result->keterangan ? Str::limit(strip_tags($result->keterangan), $limit = 40, $end = '...') : '-' !!}
                            </td>
                            <td class="font-size-sm">
                                {{ $result->details->count() }}
                            </td>
                            <td class="text-center font-size-sm">
                                <a href="javascript:void(0)" class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit" wire:click="changemount({{ $result->id }})">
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
                        Showing {{ $progress->firstItem() }} to {{ $progress->lastItem() }} out of {{ $progress->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $progress->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
        </div>
        @elseif(is_numeric($type))
        @include('livewire.admin.progress.modal')
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Foto</h3>
                <div class="block-options">
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal" wire:click="modal('foto')"><i class="fa-solid fa-plus me-2"></i> Tambah</button>
                </div>
            </div>
            <div class="block-content block-content-full">
                <div class="row g-3">
                    @foreach($details as $result)
                    @if($result->foto)
                    <div class="col-lg-4 col-6">
                        <img src="{{ asset('storage/'.$result->foto) }}" class="w-100" style="height: 200px;object-fit: cover !important;">
                        <div class="block-header block-header-default">
                            <?php
                                $str1 = str_replace('upload/', '', $result->foto);
                                $str2 = Str::limit($str1, 8);
                            ?>
                            <h3 class="block-title">{{ $str2 }}jpg</h3>
                            <div class="block-options">
                                <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete_detail({{ $result->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus">
                                    <i class="fa fa-fw fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
        <div class="block block-rounded block-fx-shadow">
            <div class="block-header block-header-default">
                <h3 class="block-title">Video</h3>
                <div class="block-options">
                    <button class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#modal" wire:click="modal('video')"><i class="fa-solid fa-plus me-2"></i> Tambah</button>
                </div>
            </div>
            <div class="block-content block-content-full">
                <div class="row g-3">
                    @foreach($details as $result)
                    @if($result->video)
                    <div class="col-6">
                        <video class="w-100" height="200" controls>
                            <source src="{{ asset('storage/'.$result->video) }}" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                        <div class="block-header block-header-default">
                            <?php
                                $str1 = str_replace('upload/', '', $result->video);
                                $str2 = Str::limit($str1, 8);
                            ?>
                            <h3 class="block-title">{{ $str2 }}mp4</h3>
                            <div class="block-options">
                                <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete_detail({{ $result->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus">
                                    <i class="fa fa-fw fa-trash"></i> Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                    @endif
                    @endforeach
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
