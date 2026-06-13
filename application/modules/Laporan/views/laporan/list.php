<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Laporan - SmartCampus Facility Report</title>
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
        .table-custom {
            background-color: transparent !important;
            color: #e2e8f0 !important;
        }
        .table-custom th {
            background-color: rgba(15, 23, 42, 0.6) !important;
            border-color: rgba(255, 255, 255, 0.08) !important;
            color: #94a3b8 !important;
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
        .btn-add {
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
            border: none;
            color: white;
            padding: 0.5rem 1.25rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-add:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(13, 148, 136, 0.3);
            color: white;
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
            background: linear-gradient(135deg, #0f766e 0%, #059669 100%) !important;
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
                        <a class="nav-link" href="<?= site_url('dashboard'); ?>">Dashboard</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link active" href="<?= site_url('laporan'); ?>">Laporan Kerusakan</a>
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
        
        <!-- Alerts -->
        <?php if(isset($_SESSION['sukses'])): ?>
            <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success mb-4">
                <?= $_SESSION['sukses']; ?>
            </div>
            <?php unset($_SESSION['sukses']); ?>
        <?php endif; ?>
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger mb-4">
                <?= $_SESSION['error']; ?>
            </div>
            <?php unset($_SESSION['error']); ?>
        <?php endif; ?>

        <!-- Title & Add Button -->
        <div class="d-flex align-items-center justify-content-between mb-4">
            <div>
                <h3 class="fw-bold text-white mb-1">Daftar Pelaporan Kerusakan</h3>
                <p class="text-secondary small mb-0">Ditemukan <?= count($records); ?> laporan kerusakan fasilitas Anda</p>
            </div>
            <a href="<?= site_url('laporan/tambah'); ?>" class="btn btn-add d-flex align-items-center">
                <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" class="me-2"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                Tambah Laporan
            </a>
        </div>

        <!-- Table Card -->
        <div class="card-custom">
            <div class="table-responsive">
                <table class="table table-custom mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Foto Bukti</th>
                            <th>Lokasi Fasilitas</th>
                            <th>Waktu Laporan</th>
                            <th class="text-center">Jumlah Rusak</th>
                            <th>Status Kerusakan</th>
                            <th>Deskripsi Kondisi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if(empty($records)): ?>
                            <tr>
                                <td colspan="8" class="text-center text-secondary py-5">Belum ada data pelaporan kerusakan yang terekam.</td>
                            </tr>
                        <?php else: $no = 1; foreach($records as $row): ?>
                            <tr>
                                <td class="text-secondary"><?= $no++; ?></td>
                                <td>
                                    <?php if($row->foto_bukti): ?>
                                        <a href="<?= base_url('uploads/'.$row->foto_bukti); ?>" target="_blank">
                                            <img src="<?= base_url('uploads/'.$row->foto_bukti); ?>" class="rounded" width="90" height="60" style="object-fit: cover; border: 1px solid rgba(255,255,255,0.08);">
                                        </a>
                                    <?php else: ?>
                                        <span class="text-secondary small">Tidak ada</span>
                                    <?php endif; ?>
                                </td>
                                <td class="fw-semibold text-light"><?= $row->lokasi_fasilitas; ?></td>
                                <td class="small text-secondary"><?= date('d M Y, H:i', strtotime($row->waktu_laporan)); ?> WIB</td>
                                <td class="fw-bold text-center"><?= $row->jumlah_fasilitas_rusak; ?> unit</td>
                                <td>
                                    <?php 
                                    $badge_class = 'badge-ringan';
                                    if ($row->status_kerusakan === 'Sedang') $badge_class = 'badge-sedang';
                                    elseif ($row->status_kerusakan === 'Berat') $badge_class = 'badge-berat';
                                    ?>
                                    <span class="badge <?= $badge_class; ?> rounded-pill px-3 py-2"><?= $row->status_kerusakan; ?></span>
                                </td>
                                <td class="small text-slate-400" style="max-width: 250px;"><?= $row->deskripsi ? $row->deskripsi : '-'; ?></td>
                                <td>
                                    <?php if($row->user_id == $this->session->userdata('user_id')): ?>
                                        <div class="d-flex gap-2">
                                            <a href="<?= site_url('laporan/edit/'.$row->id); ?>" class="btn btn-sm btn-outline-warning">Edit</a>
                                            <a href="<?= site_url('laporan/hapus/'.$row->id); ?>" class="btn btn-sm btn-outline-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus laporan ini?');">Hapus</a>
                                        </div>
                                    <?php else: ?>
                                        <span class="text-secondary small italic">Bukan Milik Anda</span>
                                    <?php endif; ?>
                                </td>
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
