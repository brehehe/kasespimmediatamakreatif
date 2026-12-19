<div>
    <div wire:ignore.self class="modal fade" id="modal" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">@if($modal == 'tambah' || is_numeric($modal)) Tambah Meja @elseif($modal == 'tamu') Tambah Tamu @endif</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <form wire:submit.prevent="@if($modal == 'tambah') store() @elseif($modal == 'tamu') store_tamu() @elseif(is_numeric($modal)) update() @endif">
                        <div class="block-content font-size-sm scroll">
                            <div class="form-group">
                                <label>@if($modal == 'tambah' || is_numeric($modal)) Nama Meja @elseif($modal == 'tamu') Nama Tamu @endif<code>*</code></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" wire:model.lazy="nama" placeholder="Masukkan Nama...">
                                @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            @if($modal == 'tambah' || is_numeric($modal))
                            <div class="form-group">
                                <label>Warna <code>*Hex Color (<a href="https://www.w3schools.com/colors/colors_picker.asp" target="_blank">Cari</a>)</code></label>
                                <input type="text" class="form-control @error('warna') is-invalid @enderror" wire:model.lazy="warna" placeholder="Warna Kolom...">
                                @error('warna') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Warna Teks <code>*Hex Color (<a href="https://www.w3schools.com/colors/colors_picker.asp" target="_blank">Cari</a>)</code></label>
                                <input type="text" class="form-control @error('teks') is-invalid @enderror" wire:model.lazy="teks" placeholder="Warna Teks...">
                                @error('teks') <span class="invalid-feedback d-block">*{{ $message }}</span> @enderror
                            </div>
                            @endif
                        </div>
                        <div class="block-content block-content-full text-right border-top">
                            <button type="submit" class="btn @if($modal == 'tambah' || $modal == 'tamu') btn-success @elseif(is_numeric($modal)) btn-warning @endif"><i class="fa @if($modal == 'tambah' || $modal == 'tamu') fa-plus @elseif(is_numeric($modal)) fa-pencil-alt @endif mr-1"></i> @if($modal == 'tambah' || $modal == 'tamu') Tambah @elseif(is_numeric($modal)) Perbarui @endif</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div wire:ignore.self class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="modal-block-normal" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered" role="document">
            <div class="modal-content">
                <div class="block block-rounded block-themed block-transparent mb-0">
                    <div class="block-header bg-primary-dark">
                        <h3 class="block-title">Edit Tamu</h3>
                        <div class="block-options">
                            <button type="button" class="btn-block-option" wire:click.prevent="close()" data-dismiss="modal" aria-label="Close">
                                <i class="fa fa-fw fa-times"></i>
                            </button>
                        </div>
                    </div>
                    <form wire:submit.prevent="update_tamu()">
                        <div class="block-content font-size-sm scroll">
                            <div class="form-group">
                                <label>Nama Tamu <code>*</code></label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror" wire:model.lazy="nama" placeholder="Masukkan Nama...">
                                @error('nama') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                            <div class="form-group">
                                <label>Foto <code>*Opsional</code></label>
                                <div x-data="{ isUploading: false, progress: 0 }" x-on:livewire-upload-start="isUploading = true" x-on:livewire-upload-finish="isUploading = false" x-on:livewire-upload-error="isUploading = false" x-on:livewire-upload-progress="progress = $event.detail.progress">
                                    <input wire:model.lazy="foto" class="@error('foto') is-invalid @enderror" type="file">
                                    <div x-show="isUploading">
                                        <progress max="100" x-bind:value="progress"></progress>
                                    </div>
                                </div>
                                @error('foto') <span class="invalid-feedback">{{ $message }}</span> @enderror
                            </div>
                        </div>
                        <div class="block-content block-content-full text-right border-top">
                            <button type="submit" class="btn btn-warning"><i class="fa fa-pencil-alt mr-1"></i> Perbarui</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
