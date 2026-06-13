<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SmartCampus Facility Report</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #133e3b;
            color: #f1f5f9;
            min-height: 100vh;
        }
        .navbar {
            background-color: rgba(15, 23, 42, 0.8) !important;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .navbar-brand {
            font-weight: 700;
            background: linear-gradient(135deg, #14b8a6 0%, #10b981 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }
        .nav-link {
            color: #94a3b8 !important;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-link.active, .nav-link:hover {
            color: #f1f5f9 !important;
        }
        .card-custom {
            background: rgba(30, 41, 59, 0.45);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
            transition: transform 0.2s ease, border-color 0.2s ease;
        }
        .card-custom:hover {
            transform: translateY(-2px);
            border-color: rgba(20, 184, 166, 0.3);
        }
        .badge-ringan {
            background-color: rgba(16, 185, 129, 0.15) !important;
            color: #10b981 !important;
            border: 1px solid rgba(16, 185, 129, 0.2);
        }
        .badge-sedang {
            background-color: rgba(245, 158, 11, 0.15) !important;
            color: #f59e0b !important;
            border: 1px solid rgba(245, 158, 11, 0.2);
        }
        .badge-berat {
            background-color: rgba(239, 68, 68, 0.15) !important;
            color: #ef4444 !important;
            border: 1px solid rgba(239, 68, 68, 0.2);
        }
        .stats-icon {
            width: 46px;
            height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .table-custom {
            background-color: transparent !important;
            color: #e2e8f0 !important;
        }
        .table-custom th {
            background-color: rgba(15, 23, 42, 0.6) !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #94a3b8 !important;
            font-weight: 600;
        }
        .table-custom td {
            background-color: transparent !important;
            border-color: rgba(255, 255, 255, 0.05) !important;
            vertical-align: middle;
        }
        .user-avatar {
            width: 32px;
            height: 32px;
            background: linear-gradient(135deg, #0f766e 0%, #059669 100%);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: white;
            font-size: 0.85rem;
        }
    
        .text-teal-custom {
            color: #14b8a6 !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #0f766e 0%, #059669 100%) !important;
            border: none !important;
        }
        .btn-primary:hover {
            box-shadow: 0 8px 16px rgba(13, 148, 136, 0.3) !important;
        }
        .btn-add {
            background: linear-gradient(135deg, #0f766e 0%, #059669 100%) !important;
            border: none !important;
            color: white !important;
        }
        .btn-submit {
            background: linear-gradient(135deg, #0f766e 0%, #059669 100%) !important;
            border: none !important;
            color: white !important;
        }
        .logo-box {
            background: linear-gradient(135deg, #0457b6 0%, #0457b6 100%) !important;
            box-shadow: 0 8px 16px rgba(13, 148, 136, 0.3) !important;
        }
        .user-avatar {
            background: linear-gradient(135deg, #0f766e 0%, #059669 100%) !important;
        }

    </style>
</head>
<body>

    <!-- Header Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark py-3">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?= site_url('dashboard'); ?>">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="me-2 text-teal-custom"><path d="M22 19a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h5l2 3h9a2 2 0 0 1 2 2z"></path><line x1="12" y1="11" x2="12" y2="17"></line><line x1="9" y1="14" x2="15" y2="14"></line></svg>
                SmartCampus Facility
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= site_url('dashboard'); ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?= site_url('laporan'); ?>">Laporan Kerusakan</a>
                    </li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <div class="d-flex align-items-center gap-2">
                        <div class="user-avatar">
                            <?= strtoupper(substr($this->session->userdata('user_name'), 0, 1)); ?>
                        </div>
                        <span class="small fw-medium text-light"><?= $this->session->userdata('user_name'); ?></span>
                    </div>
                    <a href="<?= site_url('auth/logout'); ?>" class="btn btn-outline-danger btn-sm border-0">Keluar</a>
                </div>
            </div>
        </div>
    </nav>

    <div class="container py-5">
        
        <!-- Welcome Header -->
        <div class="mb-5">
            <h2 class="fw-bold text-white mb-1">Dashboard Pelaporan Kerusakan</h2>
            <p class="text-secondary">Selamat datang kembali, <span class="text-teal-custom fw-semibold"><?= $this->session->userdata('user_name'); ?></span>. Berikut adalah ringkasan laporan fasilitas Anda.</p>
        </div>

        <!-- Stats Cards Grid -->
        <div class="row g-4 mb-5">
            <!-- Total Reports Card -->
            <div class="col-6 col-lg-3">
                <div class="card-custom h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-secondary small fw-medium d-block mb-1">Total Laporan</span>
                        <h2 class="fw-bold text-white mb-0"><?= $stats['total']; ?></h2>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <div class="stats-icon bg-primary bg-opacity-10 text-teal-custom">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Ringan Card -->
            <div class="col-6 col-lg-3">
                <div class="card-custom h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-secondary small fw-medium d-block mb-1">Kerusakan Ringan</span>
                        <h2 class="fw-bold text-emerald-400 mb-0"><?= $stats['Ringan']; ?></h2>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <div class="stats-icon bg-success bg-opacity-10 text-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"></path><polyline points="22 4 12 14.01 9 11.01"></polyline></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sedang Card -->
            <div class="col-6 col-lg-3">
                <div class="card-custom h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-secondary small fw-medium d-block mb-1">Kerusakan Sedang</span>
                        <h2 class="fw-bold text-warning mb-0"><?= $stats['Sedang']; ?></h2>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <div class="stats-icon bg-warning bg-opacity-10 text-warning">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Berat Card -->
            <div class="col-6 col-lg-3">
                <div class="card-custom h-100 d-flex flex-column justify-content-between">
                    <div>
                        <span class="text-secondary small fw-medium d-block mb-1">Kerusakan Berat</span>
                        <h2 class="fw-bold text-danger mb-0"><?= $stats['Berat']; ?></h2>
                    </div>
                    <div class="d-flex justify-content-end mt-3">
                        <div class="stats-icon bg-danger bg-opacity-10 text-danger">
                            <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M10.29 3.86L1.82 18a2 2 0 0 0 1.71 3h16.94a2 2 0 0 0 1.71-3L13.71 3.86a2 2 0 0 0-3.42 0z"></path><line x1="12" y1="9" x2="12" y2="13"></line><line x1="12" y1="17" x2="12.01" y2="17"></line></svg>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Latest Reports Table -->
        <div class="card-custom">
            <div class="d-flex align-items-center justify-content-between mb-4 border-b border-slate-700 pb-3">
                <h4 class="fw-bold text-white mb-0">Laporan Terbaru (5 Teratas)</h4>
                <a href="<?= site_url('laporan'); ?>" class="btn btn-sm btn-primary py-1.5 px-3 rounded-lg fw-semibold">Lihat Semua</a>
            </div>

            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>Waktu Laporan</th>
                            <th>Lokasi Fasilitas</th>
                            <th>Jumlah Rusak</th>
                            <th>Status Kerusakan</th>
                            <th>Deskripsi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($records)): ?>
                            <tr>
                                <td colspan="5" class="text-center text-secondary py-4">Belum ada data pelaporan kerusakan fasilitas yang terekam.</td>
                            </tr>
                        <?php else: foreach($records as $row): ?>
                            <tr>
                                <td class="small text-secondary"><?= date('d M Y, H:i', strtotime($row->waktu_laporan)); ?> WIB</td>
                                <td class="fw-semibold text-light"><?= $row->lokasi_fasilitas; ?></td>
                                <td><?= $row->jumlah_fasilitas_rusak; ?> unit</td>
                                <td>
                                    <?php 
                                    $badge_class = 'badge-ringan';
                                    if ($row->status_kerusakan === 'Sedang') $badge_class = 'badge-sedang';
                                    elseif ($row->status_kerusakan === 'Berat') $badge_class = 'badge-berat';
                                    ?>
                                    <span class="badge <?= $badge_class; ?> rounded-pill px-3 py-2"><?= $row->status_kerusakan; ?></span>
                                </td>
                                <td class="small text-slate-400"><?= $row->deskripsi ? $row->deskripsi : '-'; ?></td>
                            </tr>
                        <?php endforeach; endif; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
