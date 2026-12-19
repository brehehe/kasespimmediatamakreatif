<main id="main-container">
    @include('livewire.admin.registrasi.registrasi-modal')
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Registrasi Data
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Kasespim
                    </h2>
                </div>
                <div class="col-lg-2 col-6 float-right text-right">
                    @if(empty($detail))
                    <button type="button" class="btn btn-rounded btn-outline-success" data-toggle="modal" data-target="#modal" wire:click="modal('tambah')"><i class="fa fa-fw fa-plus mr-1"></i> Tambah</button>
                    @elseif($detail >= 1)
                    <a class="btn btn-rounded btn-outline-dark" wire:click="detail(0)"><i class="fa fa-fw fa-chevron-left mr-1"></i> Kembali</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        @include('layouts.alert')
        @if(empty($detail))
        <div class="block block-rounded">
            <div class="block-header block-header-default mb-4">
                <h3 class="block-title">Table Meja</h3>
            </div>
            @include('layouts.page-search')
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-borderless table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">NO</th>
                                <th>Nama Meja</th>
                                <th class="text-center">Total Tamu</th>
                                <th class="text-center">Detail Tamu</th>
                                <th class="text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tables ?? '' as $data)
                            @php
                                if($data->teks != null) {
                                    $color = $data->teks;
                                } else {
                                    $color = 'white';
                                }
                            @endphp
                            <tr style="background-color: {{ $data->warna }};color: {{ $color }};">
                                <td class="text-center font-size-sm">
                                    <strong>{{ (($tables->currentPage() * $perPage) - $perPage) + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm">
                                    {{ $data->nama }}
                                </td>
                                <td class="font-size-sm text-center">
                                    {{ $data->tamu->count() }}
                                </td>
                                <td class="text-center font-size-sm">
                                    <button class="btn btn-sm btn-info" title="Detail" wire:click="detail({{ $data->id }})">
                                        <i class="fa fa-fw fa-info-circle"></i>
                                    </button>
                                </td>
                                <td class="text-center font-size-sm">
                                    <button data-toggle="modal" data-target="#modal" class="btn btn-sm btn-warning" title="Edit" wire:click="modal({{ $data->id }})">
                                        <i class="fa fa-fw fa-pencil-alt"></i>
                                    </button>
                                    <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete({{ $data->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus">
                                        <i class="fa fa-fw fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-6">
                        {{ $tables->links() }}
                    </div>
                    <div class="col-6 text-right text-muted mt-2 mb-4">
                        Showing {{ $tables->firstItem() }} to {{ $tables->lastItem() }} out of {{ $tables->total() }} results
                    </div>
                </div>
            </div>
        </div>
        @elseif($detail >= 1)
        <div class="block block-rounded">
            <div class="block-header block-header-default">
                <h3 class="block-title">Detail Tamu</h3>
            </div>
            <div class="block-content">
                <div class="row mb-3">
                    <div class="col-6">
                        <label>Nama Meja</label>
                        <p class="font-w600" style="font-size: 40px">{{ $detail_data->nama }}</p>
                    </div>
                    <div class="col-6">
                        <label>Total Tamu</label>
                        <p class="font-w600" style="font-size: 40px">{{ $guests->count() }}</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="block block-rounded">
            <a href="javascript:void(0)" data-toggle="modal" data-target="#modal" wire:click="modal('tamu')">
                <div class="block-header block-header-default">
                    <h3 class="block-title">Data Tamu</h3>
                    <div class="block-options">
                        <i class="fa fa-fw fa-plus" style="color: #30c78d;"></i>
                    </div>
                </div>
            </a>
            @if(count($guests))
            <div class="block-content">
                <div class="row">
                    @foreach($guests as $result)
                    <div class="col-6 col-lg-4 mb-3 text-center">
                        @if($result->foto)
                        <img src="{{ asset('storage/'.$result->foto) }}" style="height: 150px;border-radius: .25rem;">
                        @else
                        <i class="fa fa-user-tie" style="font-size: 150px"></i>
                        @endif
                        <div class="block-header block-header-default mt-3">
                            <h3 class="block-title">{{ $result->nama }}</h3>
                            <div class="block-options">
                                <button data-toggle="modal" data-target="#edit" wire:click="edit_tamu({{ $result->id }})" class="btn btn-sm btn-warning" data-toggle="tooltip" title="Edit">
                                    <i class="fa fa-fw fa-pencil-alt"></i> 
                                </button>
                                <button onclick="confirm('Apakah Anda Ingin Menghapusnya?') || event.stopImmediatePropagation()" wire:click="delete_tamu({{ $result->id }})" class="btn btn-sm btn-danger" data-toggle="tooltip" title="Hapus">
                                    <i class="fa fa-fw fa-trash"></i> 
                                </button>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif
        </div>
        @endif
    </div>
</main>
