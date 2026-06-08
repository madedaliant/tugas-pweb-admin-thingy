<!-- Content Area -->
<div class="col-lg-10">
    <div class="content-card">
        <h5><i class="bi bi-cart"></i> Kelola Pesanan</h5>

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="bi bi-exclamation-circle"></i> <?= htmlspecialchars($error); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if (!empty($success)): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="bi bi-check-circle"></i> <?= htmlspecialchars($success); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Orders Table -->
        <?php if (!empty($orders)): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Paket</th>
                            <th>Peserta</th>
                            <th>Total Harga</th>
                            <th>Status Trip</th>
                            <th>Pembayaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($orders as $order): ?>
                            <tr>
                                <td><strong>#<?= $order['id']; ?></strong></td>
                                <td>
                                    <div>
                                        <strong><?= htmlspecialchars($order['nama_lengkap']); ?></strong><br>
                                        <small class="text-muted"><?= htmlspecialchars($order['email']); ?></small>
                                    </div>
                                </td>
                                <td><?= htmlspecialchars($order['nama_paket']); ?></td>
                                <td><?= $order['jumlah_peserta']; ?></td>
                                <td><strong>Rp <?= number_format($order['total_harga'], 0, ',', '.'); ?></strong></td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="update_trip_status">
                                        <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                        <select name="status_trip" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="Waiting" <?= $order['status_trip'] == 'Waiting' ? 'selected' : ''; ?>>Menunggu</option>
                                            <option value="Confirmed" <?= $order['status_trip'] == 'Confirmed' ? 'selected' : ''; ?>>Dikonfirmasi</option>
                                            <option value="Completed" <?= $order['status_trip'] == 'Completed' ? 'selected' : ''; ?>>Selesai</option>
                                            <option value="Cancelled" <?= $order['status_trip'] == 'Cancelled' ? 'selected' : ''; ?>>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <form method="POST" class="d-inline">
                                        <input type="hidden" name="action" value="update_payment_status">
                                        <input type="hidden" name="order_id" value="<?= $order['id']; ?>">
                                        <select name="status_pembayaran" class="form-select form-select-sm" onchange="this.form.submit()">
                                            <option value="Pending" <?= $order['status_pembayaran'] == 'Pending' ? 'selected' : ''; ?>>Pending</option>
                                            <option value="Dibayar" <?= $order['status_pembayaran'] == 'Dibayar' ? 'selected' : ''; ?>>Dibayar</option>
                                            <option value="Dibatalkan" <?= $order['status_pembayaran'] == 'Dibatalkan' ? 'selected' : ''; ?>>Dibatalkan</option>
                                        </select>
                                    </form>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $order['id']; ?>">
                                        <i class="bi bi-trash"></i> Hapus
                                    </button>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="text-muted text-center py-4">Tidak ada pesanan ditemukan</p>
        <?php endif; ?>
    </div>
</div>