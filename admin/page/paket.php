            <!-- Content Area -->
            <div class="col-lg-10">
                <div class="content-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h5><i class="bi bi-boxes"></i> Kelola Paket Wisata</h5>
                        <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#packageModal">
                            <i class="bi bi-plus-circle"></i> Tambah Paket
                        </button>
                    </div>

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

                    <?php if (!empty($packages)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Paket</th>
                                        <th>Durasi</th>
                                        <th>Harga</th>
                                        <th>Lokasi</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($packages as $package): ?>
                                        <tr>
                                            <td><strong><?= htmlspecialchars($package['nama_paket']); ?></strong></td>
                                            <td><?= $package['durasi_hari']; ?> Hari</td>
                                            <td>Rp <?= number_format($package['harga'], 0, ',', '.'); ?></td>
                                            <td><?= htmlspecialchars($package['lokasi']); ?></td>
                                            <td>
                                                <span class="badge bg-<?= $package['status'] == 'Aktif' ? 'success' : 'danger'; ?>">
                                                    <?= $package['status']; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <a href="index.php?page=paket&edit=<?= $package['id']; ?>" class="btn btn-sm btn-warning">
                                                    <i class="bi bi-pencil"></i> Edit
                                                </a>
                                                <button class="btn btn-sm btn-danger" data-bs-toggle="modal" data-bs-target="#deleteModal" data-id="<?= $package['id']; ?>">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <p class="text-muted text-center py-4">Tidak ada paket ditemukan</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Package Modal -->
    <div class="modal fade" id="packageModal" tabindex="-1">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title"><?= $selected_package ? 'Edit Paket' : 'Tambah Paket Baru'; ?></h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <form method="POST">
                        <input type="hidden" name="action" value="<?= $selected_package ? 'edit' : 'add'; ?>">
                        <?php if ($selected_package): ?>
                            <input type="hidden" name="package_id" value="<?= $selected_package['id']; ?>">
                        <?php endif; ?>

                        <div class="mb-3">
                            <label class="form-label">Nama Paket</label>
                            <input type="text" class="form-control" name="nama_paket" required value="<?= htmlspecialchars($selected_package['nama_paket'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi</label>
                            <textarea class="form-control" name="deskripsi" rows="4" required><?= htmlspecialchars($selected_package['deskripsi'] ?? ''); ?></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Durasi (Hari)</label>
                                    <input type="number" class="form-control" name="durasi_hari" min="1" required value="<?= $selected_package['durasi_hari'] ?? ''; ?>">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label class="form-label">Harga</label>
                                    <input type="number" class="form-control" name="harga" min="1" required value="<?= $selected_package['harga'] ?? ''; ?>">
                                </div>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Lokasi</label>
                            <input type="text" class="form-control" name="lokasi" value="<?= htmlspecialchars($selected_package['lokasi'] ?? ''); ?>">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Fasilitas (pisahkan dengan koma)</label>
                            <textarea class="form-control" name="fasilitas" rows="3"><?= htmlspecialchars($selected_package['fasilitas'] ?? ''); ?></textarea>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="Aktif" <?= (($selected_package['status'] ?? 'Aktif') == 'Aktif') ? 'selected' : ''; ?>>Aktif</option>
                                <option value="Tidak Aktif" <?= (($selected_package['status'] ?? '') == 'Tidak Aktif') ? 'selected' : ''; ?>>Tidak Aktif</option>
                            </select>
                        </div>

                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary">
                                <i class="bi bi-check-circle"></i> Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Modal -->
    <div class="modal fade" id="deleteModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Konfirmasi Hapus</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Apakah Anda yakin ingin menghapus paket ini?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <form method="POST" class="d-inline">
                        <input type="hidden" name="action" value="delete">
                        <input type="hidden" name="package_id" id="deletePackageId">
                        <button type="submit" class="btn btn-danger">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    </div>