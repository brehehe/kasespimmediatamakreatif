<main id="main-container">
    <div class="bg-body-light border-bottom">
        <div class="content content-full">
            <div class="d-flex flex-column flex-sm-row justify-content-sm-between align-items-sm-center py-2 text-center text-sm-left">
                <div class="flex-sm-fill">
                    <h1 class="h3 font-w700 mb-2">
                        Halaman Utama
                    </h1>
                    <h2 class="h6 font-w500 text-muted mb-0">
                        Kasespim
                    </h2>
                </div>
            </div>
        </div>
    </div>
    <div class="content">
        <h3 class="block-title">Total Data</h3>
        <hr>
        <div class="row">
            <div class="col-6 col-lg-4">
                <a href="/admin/registrasi">
                    <div class="block block-rounded d-flex flex-column" style="background-color: #c0392b;color: white">
                        <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                            <dl class="mb-0">
                                <dt class="font-size-h4 font-w700">{{ $tables->count() }}</dt>
                                <dd class="mb-0">Meja Tamu</dd>
                            </dl>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-4">
                <a href="/admin/meja-tamu">
                    <div class="block block-rounded d-flex flex-column" style="background-color: #d35400;color: white">
                        <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                            <dl class="mb-0">
                                <dt class="font-size-h4 font-w700">{{ $guests->count() }}</dt>
                                <dd class="mb-0">Tamu</dd>
                            </dl>
                        </div>
                    </div>
                </a>
            </div>
            <div class="col-6 col-lg-4">
                <a href="/admin/kehadiran">
                    <div class="block block-rounded d-flex flex-column" style="background-color: #f39c12;color: white">
                        <div class="block-content block-content-full flex-grow-1 d-flex justify-content-between align-items-center">
                            <dl class="mb-0">
                                <dt class="font-size-h4 font-w700">{{ $tables->where('datang','sudah')->count() }}</dt>
                                <dd class="mb-0">Kehadiran</dd>
                            </dl>
                        </div>
                    </div>
                </a>
            </div>
        </div>
    </div>
</main>
