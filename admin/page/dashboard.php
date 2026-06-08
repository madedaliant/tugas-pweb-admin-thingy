<!-- Content Area -->
<div class="col-lg-10">
    <!-- Statistics -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-box"></i>
                </div>
                <h6>Total Paket Trip</h6>
                <h3><?= $total_packages; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-cart"></i>
                </div>
                <h6>Total Pesanan</h6>
                <h3><?= $total_orders; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-people"></i>
                </div>
                <h6>Total Pelanggan</h6>
                <h3><?= $total_customers; ?></h3>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="bi bi-currency-dollar"></i>
                </div>
                <h6>Total Pendapatan</h6>
                <h3>Rp <?= number_format($total_revenue, 0, ',', '.'); ?></h3>
            </div>
        </div>
    </div>
</div>