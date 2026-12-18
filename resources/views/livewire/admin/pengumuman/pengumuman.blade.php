<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Pengumuman</div>
                    <div class="fw-medium text-muted">Masjid Baitul Khaliq</div>
                </div>
                <div class="col-6 text-end">
                    <div class="btn-group my-2">
                        @if($type == 'data')
                        <a href="/admin/pengumuman/tambah" class="btn rounded-pill btn-hero btn-success"><i class="fa-solid fa-plus me-2"></i> Tambah</a>
                        @else
                        <a href="/admin/pengumuman/data" class="btn rounded-pill btn-hero btn-dark"><i class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            @if($type == 'data')
            <div class="block-header block-header-default">
                <h3 class="block-title">Table Pengumuman</h3>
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
                            <th>Judul</th>
                            <th>Pesan</th>
                            <th>Opsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($announcements as $result)
                        <tr>
                            <td class="text-center font-size-sm">
                                <strong>{{ $announcements->currentPage() * $perPage - $perPage + $loop->iteration }}</strong>
                            </td>
                            <td class="font-size-sm">
                                {{ $result->judul }}
                            </td>
                            <td class="font-size-sm">
                                {!! Str::limit(strip_tags($result->pesan), $limit = 60, $end = '...') !!}
                            </td>
                            <td class="text-center font-size-sm">
                                <a href="/admin/pengumuman/{{ $result->id }}" class="btn btn-pill btn-sm btn-warning btn-air-warning" title="Edit">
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
            <div class="block-content block-content-full block-content-sm bg-body-light fs-sm">
                <div class="row">
                    <div class="col-6 d-flex align-item-center">
                        Showing {{ $announcements->firstItem() }} to {{ $announcements->lastItem() }} out of {{ $announcements->total() }} results
                    </div>
                    <div class="col-6 text-end float-end pull-end">
                        {{ $announcements->links('vendor.livewire.bootstrap') }}
                    </div>
                </div>
            </div>
            @elseif($type == 'tambah' || is_numeric($type))
            <div class="block-header block-header-default">
                <h3 class="block-title">Form Pengumuman</h3>
            </div>
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Judul Pengumuman</label>
                        <div class="col-sm-9">
                            <input class="form-control @error('judul') is-invalid @enderror" type="text" placeholder="Judul Pengumuman..." wire:model.defer="judul">
                            @error('judul')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label class="col-sm-3 col-form-label">Pesan</label>
                        <div class="col-sm-9">
                            <div wire:ignore>
                                <textarea id="editor" data-note="@this" wire:model.defer="pesan">{{ $pesan }}</textarea>
                            </div>
                            @error('pesan')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <button class="btn btn-primary w-100" type="submit" id="submit"><i class="fa-solid fa-check me-2"></i> Submit</button>
                </form>
            </div>
            @endif
        </div>
    </div>
    @push('scripts')
    <script type="text/javascript">
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            document.querySelector('#submit').addEventListener('click', () => {
                let note = $('#editor').data('note');
                eval(note).set('pesan', editor.getData());
            });
        })
        .catch(error => {});

    </script>
    @endpush
</div>
