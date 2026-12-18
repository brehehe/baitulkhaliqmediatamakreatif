<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah {{ $modal == 'foto' ? 'Foto' : 'Video' }}</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form wire:submit.prevent="detail()">
                    <div class="modal-body pb-1">
                        <div class="mb-3">
                            <label class="form-label">{{ $modal == 'foto' ? 'Foto' : 'Video' }} <span class="text-danger">*</span></label>
                            <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true" x-on:livewire-upload-finish="isUploading = false" x-on:livewire-upload-error="isUploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
                                <input wire:model.lazy="{{ $modal == 'foto' ? 'foto_detail' : 'video' }}" class="@error($modal == 'foto' ? 'foto_detail' : 'video') is-invalid @enderror" type="file" multiple>
                                <div x-show="isUploading">
                                    <progress max="100" x-bind:value="progress"></progress>
                                </div>
                            </div>
                            @error($modal == 'foto' ? 'foto_detail' : 'video') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn-primary"><i class="fa-solid fa-check me-1"></i> Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
