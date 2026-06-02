<div class="row">

    <!-- Earnings Monthly -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 border-start border-primary border-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col me-2">
                        <div class="text-xs fw-bold text-primary text-uppercase mb-1">
                            Earnings (Monthly)
                        </div>
                        <div class="h5 mb-0 fw-bold text-dark">$40,000</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-calendar fa-2x text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Earnings Annual -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 border-start border-success border-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col me-2">
                        <div class="text-xs fw-bold text-success text-uppercase mb-1">
                            Earnings (Annual)
                        </div>
                        <div class="h5 mb-0 fw-bold text-dark">$215,000</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-dollar-sign fa-2x text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tasks -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 border-start border-info border-4">
            <div class="card-body">
                <div class="row align-items-center">

                    <div class="col me-2">
                        <div class="text-xs fw-bold text-info text-uppercase mb-1">
                            Peminjaman
                        </div>

                        <div class="row align-items-center">
                            <div class="col-auto">
                                <div class="h5 mb-0 me-3 fw-bold text-dark">
                                    {{ $peminjaman->count() }}
                                </div>
                            </div>

                            <div class="col">
                                <div class="progress" style="height: 8px;">
                                    <div class="progress-bar bg-info" style="width: 50%"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-auto">
                        <i class="fas fa-clipboard-list fa-2x text-muted"></i>
                    </div>

                </div>
            </div>
        </div>
    </div>

    <!-- Pending -->
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card shadow h-100 py-2 border-start border-warning border-4">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col me-2">
                        <div class="text-xs fw-bold text-warning text-uppercase mb-1">
                            Permintaan
                        </div>
                        <div class="h5 mb-0 fw-bold text-dark"> {{ $datum->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-comments fa-2x text-muted"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
