<div>
    <div class="bg-body-light">
        <div class="content content-full">
            <div class="row">
                <div class="col-6">
                    <div class="fs-3 fw-semibold">Tentang Masjid</div>
                    <div class="fw-medium text-muted">Masjid Baitul Khaliq</div>
                </div>
                <div class="col-6 text-end">
                    <div class="btn-group my-2">
                        <a href="/admin/about/{{ $type }}" class="btn rounded-pill btn-hero btn-dark btn-sm"><i class="fa-solid fa-arrow-left me-2"></i> Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="content content-full">
        <div class="block block-rounded block-fx-shadow">
            <!-- Header -->
            <div class="block-header block-header-default">
                <h3 class="block-title">{{ $type == 'profil' ? 'Profil Masjid' : 'Logo Masjid' }}</h3>
            </div>
            <!-- Body -->
            <div class="block-content block-content-full">
                <form wire:submit.prevent="submit">
                    @if($type == 'profil')
                    <div class="mb-4">
                        <label class="form-label">Foto</label>
                        <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true" x-on:livewire-upload-finish="isUploading = false" x-on:livewire-upload-error="isUploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
                            <input wire:model.lazy="masjid" type="file" class="form-control @error('masjid') is-invalid @enderror">
                            <div x-show="isUploading">
                                <progress max="100" x-bind:value="progress"></progress>
                            </div>
                        </div>
                        <div class="mt-2">
                            @if($masjid)
                            <img src="{{ $masjid->temporaryUrl() }}" class="w-100 img-rounded" style="height: 300px;object-fit: contain;">
                            @else
                            @if($preview_masjid)
                            <img src="{{ asset('storage/'.$preview_masjid) }}" class="w-100 img-rounded" style="height: 300px;object-fit: contain;">
                            @endif
                            @endif
                        </div>
                        @error('masjid')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Deskripsi</label>
                        <div wire:ignore>
                            <textarea id="editor" data-note="@this" wire:model.defer="deskripsi">{{ $deskripsi }}</textarea>
                        </div>
                        @error('deskripsi')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    </div>
                    @elseif($type == 'logo')
                    <div class="mb-4">
                        <label class="form-label">Icon</label>
                        <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true" x-on:livewire-upload-finish="isUploading = false" x-on:livewire-upload-error="isUploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
                            <input wire:model.lazy="icon" type="file" class="form-control @error('icon') is-invalid @enderror">
                            <div x-show="isUploading">
                                <progress max="100" x-bind:value="progress"></progress>
                            </div>
                        </div>
                        <div class="mt-2">
                            @if($icon)
                            <img src="{{ $icon->temporaryUrl() }}" class="w-100 img-rounded" style="height: 300px;object-fit: contain;">
                            @else
                            @if($preview_icon)
                            <img src="{{ asset('storage/'.$preview_icon) }}" class="w-100 img-rounded" style="height: 300px;object-fit: contain;">
                            @endif
                            @endif
                        </div>
                        @error('masjid')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    </div>
                    <div class="mb-4">
                        <label class="form-label">Makna Logo</label>
                        <div wire:ignore>
                            <textarea id="editor" data-note="@this" wire:model.defer="makna_logo">{{ $makna_logo }}</textarea>
                        </div>
                        @error('makna_logo')<span class="invalid-feedback d-block">{{ $message }}</span> @enderror
                    </div>
                    @endif
                    <button class="btn rounded-pill btn-hero btn-primary btn-sm w-100" wire:click="submit" id="submit">
                        <i class="fa-solid fa-check me-2"></i> Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
    @if($type == 'profil')
    @push('scripts')
    <script type="text/javascript">
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            document.querySelector('#submit').addEventListener('click', () => {
                let note = $('#editor').data('note');
                eval(note).set('deskripsi', editor.getData());
            });
        })
        .catch(error => {});

    </script>
    @endpush
    @elseif($type == 'logo')
    @push('scripts')
    <script type="text/javascript">
    ClassicEditor
        .create(document.querySelector('#editor'))
        .then(editor => {
            document.querySelector('#submit').addEventListener('click', () => {
                let note = $('#editor').data('note');
                eval(note).set('makna_logo', editor.getData());
            });
        })
        .catch(error => {});

    </script>
    @endpush
    @endif
</div>
