<?php
session_start();
require_once __DIR__ . '/../db.php';

// get statistics
$total_packages = $pdo->query("SELECT COUNT(*) FROM packages")->fetchColumn();
$total_orders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$total_customers = $pdo->query("SELECT COUNT(*) FROM customers")->fetchColumn();
$pending_orders = $pdo->query("SELECT COUNT(*) FROM orders WHERE status_trip = 'Waiting'")->fetchColumn();

// get total revenue
$total_revenue = $pdo->query("SELECT SUM(total_harga) FROM orders WHERE status_pembayaran = 'Dibayar'")->fetchColumn() ?? 0;

// handle update status
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    $order_id = $_POST['order_id'] ?? null;
    
    if ($_POST['action'] == 'update_trip_status') {
        $status = $_POST['status_trip'] ?? '';
        $stmt = $pdo->prepare("UPDATE orders SET status_trip = ? WHERE id = ?");
        if ($stmt->execute([$status, $order_id])) {
            $success = 'Status trip berhasil diperbarui';
        } else {
            $error = 'Gagal memperbarui status';
        }
    } elseif ($_POST['action'] == 'update_payment_status') {
        $status = $_POST['status_pembayaran'] ?? '';
        $stmt = $pdo->prepare("UPDATE orders SET status_pembayaran = ? WHERE id = ?");
        if ($stmt->execute([$status, $order_id])) {
            $success = 'Status pembayaran berhasil diperbarui';
        } else {
            $error = 'Gagal memperbarui status';
        }
    } elseif ($_POST['action'] == 'delete' && isset($_POST['order_id'])) {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        if ($stmt->execute([$order_id])) {
            $success = 'Pesanan berhasil dihapus';
        } else {
            $error = 'Gagal menghapus pesanan';
        }
    }
}

// handle add, edit, delete
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] == 'add') {
        $nama = $_POST['nama_paket'] ?? '';
        $deskripsi = $_POST['deskripsi'] ?? '';
        $durasi = $_POST['durasi_hari'] ?? 0;
        $harga = $_POST['harga'] ?? 0;
        $lokasi = $_POST['lokasi'] ?? '';
        $fasilitas = $_POST['fasilitas'] ?? '';
        $status = $_POST['status'] ?? 'Aktif';

        if (empty($nama) || empty($deskripsi) || $durasi <= 0 || $harga <= 0) {
            $error = 'Silakan isi semua field dengan benar';
        } else {
            try {
                $stmt = $pdo->prepare("INSERT INTO packages (nama_paket, deskripsi, durasi_hari, harga, lokasi, fasilitas, status) 
                                     VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$nama, $deskripsi, $durasi, $harga, $lokasi, $fasilitas, $status]);
                $success = 'Paket berhasil ditambahkan';
            } catch (Exception $e) {
                $error = 'Gagal menambahkan paket: ' . $e->getMessage();
            }
        }
    } elseif ($_POST['action'] == 'edit') {
        $id = $_POST['package_id'] ?? null;
        $nama = $_POST['nama_paket'] ?? '';
        $deskripsi = $_POST['deskripsi'] ?? '';
        $durasi = $_POST['durasi_hari'] ?? 0;
        $harga = $_POST['harga'] ?? 0;
        $lokasi = $_POST['lokasi'] ?? '';
        $fasilitas = $_POST['fasilitas'] ?? '';
        $status = $_POST['status'] ?? 'Aktif';

        if (empty($nama) || empty($deskripsi) || $durasi <= 0 || $harga <= 0) {
            $error = 'Silakan isi semua field dengan benar';
        } else {
            try {
                $stmt = $pdo->prepare("UPDATE packages SET nama_paket=?, deskripsi=?, durasi_hari=?, harga=?, lokasi=?, fasilitas=?, status=? WHERE id=?");
                $stmt->execute([$nama, $deskripsi, $durasi, $harga, $lokasi, $fasilitas, $status, $id]);
                $success = 'Paket berhasil diperbarui';
            } catch (Exception $e) {
                $error = 'Gagal memperbarui paket: ' . $e->getMessage();
            }
        }
    } elseif ($_POST['action'] == 'delete') {
        $id = $_POST['package_id'] ?? null;
        try {
            $stmt = $pdo->prepare("DELETE FROM packages WHERE id = ?");
            $stmt->execute([$id]);
            $success = 'Paket berhasil dihapus';
        } catch (Exception $e) {
            $error = 'Gagal menghapus paket: ' . $e->getMessage();
        }
    }
}

// get all packages
$stmt = $pdo->query("SELECT * FROM packages ORDER BY created_at DESC");
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
$selected_package = null;

if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare("SELECT * FROM packages WHERE id = ?");
    $stmt->execute([$_GET['edit']]);
    $selected_package = $stmt->fetch(PDO::FETCH_ASSOC);
}

// get all customers
$stmt = $pdo->query("SELECT c.*, COUNT(o.id) as total_orders, SUM(o.total_harga) as total_spending 
                     FROM customers c 
                     LEFT JOIN orders o ON c.id = o.customer_id 
                     GROUP BY c.id 
                     ORDER BY c.created_at DESC");
$customers = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Bali Trip</title>
    
    <!-- bootstrap css -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- bootstrap icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css" rel="stylesheet">
    <!-- css custom -->
    <link href="assets/styles/style.css" rel="stylesheet">
    
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid">
            <a class="navbar-brand">
                <i class="bi bi-shield-lock"></i> Bali Trip Admin
            </a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid py-4">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-lg-2 mb-4">
                <div class="sidebar">
                    <nav class="nav flex-column">
                        <a class="sidebar-link <?= ($_GET['page'] ?? 'dashboard') == 'dashboard' ? 'active' : '' ?>" href="index.php?page=dashboard">
                            <i class="bi bi-speedometer2"></i> Dashboard
                        </a>
                        <a class="sidebar-link <?= ($_GET['page'] ?? '') == 'pesanan' ? 'active' : '' ?>" href="index.php?page=pesanan">
                            <i class="bi bi-cart"></i> Pesanan
                        </a>
                        <a class="sidebar-link <?= ($_GET['page'] ?? '') == 'paket' ? 'active' : '' ?>" href="index.php?page=paket">
                            <i class="bi bi-boxes"></i> Paket Wisata
                        </a>
                        <a class="sidebar-link <?= ($_GET['page'] ?? '') == 'pelanggan' ? 'active' : '' ?>" href="index.php?page=pelanggan">
                            <i class="bi bi-people"></i> Pelanggan
                        </a>
                    </nav>
                </div>
            </div>

            <!-- Content Area -->
                <?php
                $page = $_GET['page'] ?? 'dashboard';

                if ($page == 'dashboard') {
                    include "page/dashboard.php";
                } elseif ($page == 'pesanan') {
                    include "page/pesanan.php";
                } elseif ($page == 'paket') {
                    include "page/paket.php";
                } elseif ($page == 'pelanggan') {
                    include "page/pelanggan.php";
                } else {
                    echo "<div class='alert alert-danger'>Halaman tidak ditemukan.</div>";
                }
                ?>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2026 Bali Trip Admin Panel. Semua hak cipta dilindungi.</p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Show add modal if no edit
            <?php if (!$selected_package && isset($_GET['edit'])): ?>
                var packageModal = new bootstrap.Modal(document.getElementById('packageModal'));
                packageModal.show();
            <?php elseif ($selected_package): ?>
                var packageModal = new bootstrap.Modal(document.getElementById('packageModal'));
                packageModal.show();
            <?php endif; ?>

            // Handle delete modal
            document.getElementById('deleteModal').addEventListener('show.bs.modal', function(event) {
                document.getElementById('deletePackageId').value = event.relatedTarget.getAttribute('data-id');
            });
        });
    </script>
</body>
</html>
