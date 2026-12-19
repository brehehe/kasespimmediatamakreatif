<main id="main-container" wire:poll.keep-alive>
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="row">
                <div class="col-lg-10 col-6">
                    <h3 class="my-2">
                        Meja Tamu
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
        <div class="input-group mb-3">
            <div class="input-group-prepend">
                <div class="input-group-prepend">
                    <span class="input-group-text">
                        <i class="fa fa-search mr-1"></i>
                    </span>
                </div>
            </div>
            <input class="form-control" type="text" wire:model="search" placeholder="Search...">
        </div>
        <div class="block block-rounded">
            <div class="block-header block-header-default mb-4">
                <h3 class="block-title">Table Meja Tamu</h3>
            </div>
            <div class="block-header" style="display: block">
                <div class="row">
                    <div class="col-lg-6 col-4">
                        <div class="form-inline">
                            <label class="ml-3 perpage">Per Page : &nbsp;</label>
                            <select wire:model="perPage" class="form-control">
                                <option>10</option>
                                <option>25</option>
                                <option>50</option>
                                <option>100</option>
                                <option>150</option>
                                <option>200</option>
                                <option>250</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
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
                                    @if($data->hadir != 'hadir')
                                    <button wire:click="tamuhadir({{ $data->id }})" class="btn btn-success">
                                        <i class="fa fa-fw fa-sign-in-alt"></i> Hadir
                                    </button>
                                    @else
                                    <button wire:click="tamubelumhadir({{ $data->id }})" class="btn btn-success">
                                        <i class="fa fa-fw fa-check"></i> Sudah Hadir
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
