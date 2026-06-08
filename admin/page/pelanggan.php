<!-- Content Area -->
<div class="col-lg-10">
    <div class="content-card">
        <h5><i class="bi bi-people"></i> Daftar Pelanggan</h5>

        <?php if (!empty($customers)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>Nomor Telepon</th>
                            <th>Total Pesanan</th>
                            <th>Total Spending</th>
                            <th>Status</th>
                            <th>Terdaftar</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td><strong><?= htmlspecialchars($customer['nama_lengkap']); ?></strong></td>
                                <td><?= htmlspecialchars($customer['email']); ?></td>
                                <td><?= htmlspecialchars($customer['nomor_telepon'] ?? '-'); ?></td>
                                <td>
                                    <span class="badge bg-primary"><?= $customer['total_orders'] ?? 0; ?></span>
                                </td>
                                <td>Rp <?= number_format($customer['total_spending'] ?? 0, 0, ',', '.'); ?></td>
                                <td>
                                    <span class="badge bg-<?= $customer['status'] == 'Aktif' ? 'success' : 'danger'; ?>">
                                        <?= $customer['status']; ?>
                                    </span>
                                </td>
                                <td>
                                    <small><?= date('d M Y', strtotime($customer['created_at'])); ?></small>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center py-4">Tidak ada pelanggan ditemukan</p>
        <?php endif; ?>
    </div>
</div>

