<main id="main-container" wire:poll.keep-alive>
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Data Kehadiran
                    </h3>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Kasespim
                    </h2>
                </div>
                <div class="col-lg-2 col-6 float-right text-right">
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="block block-rounded">
            <div class="block-header block-header-default mb-4">
                <h3 class="block-title">Table Kehadiran</h3>
            </div>
            @include('layouts.page-search')
            <div class="block-content">
                <div class="table-responsive">
                    <table class="table table-borderless table-striped table-vcenter">
                        <thead>
                            <tr>
                                <th class="text-center">NO</th>
                                <th>Nama Meja</th>
                                <th>Nama Tamu</th>
                                <th class="text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($guests as $data)
                            @php
                                if($data->table->teks != null) {
                                    $color = $data->table->teks;
                                } else {
                                    $color = 'white';
                                }
                            @endphp
                            <tr style="background-color: {{ $data->table->warna }};color: {{ $color }};">
                                <td class="text-center font-size-sm">
                                    <strong>{{ (($guests->currentPage() * $perPage) - $perPage) + $loop->iteration }}</strong>
                                </td>
                                <td class="font-size-sm">
                                    {{ $data->table->nama }}
                                </td>
                                <td class="font-size-sm">
                                    {{ strtoupper($data->nama) }}
                                </td>
                                <td class="text-center font-size-sm">
                                    @if($data->hadir == 'hadir')
                                    <button class="btn btn-sm btn-success blind" title="Sudah Hadir" wire:click="hadir({{ $data->id }})">
                                        <i class="fa fa-fw fa-check"></i> Sudah Hadir
                                    </button>
                                    @elseif($data->hadir == 'terbaca')
                                    <button class="btn btn-sm btn-success" title="Sudah Hadir" wire:click="belumhadir({{ $data->id }})">
                                        <i class="fa fa-fw fa-check"></i> Sudah Hadir
                                    </button>
                                    @else
                                    <button class="btn btn-sm btn-danger" title="Belum Hadir">
                                        <i class="fa fa-fw fa-times-circle"></i> Belum Hadir
                                    </button>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="row">
                    <div class="col-6">
                        {{ $guests->links() }}
                    </div>
                    <div class="col-6 text-right text-muted mt-2 mb-4">
                        Showing {{ $guests->firstItem() }} to {{ $guests->lastItem() }} out of {{ $guests->total() }} results
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
