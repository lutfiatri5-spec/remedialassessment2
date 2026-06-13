<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($record) ? 'Edit Laporan' : 'Tambah Laporan'; ?> - SmartCampus Facility</title>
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
            border-radius: 20px;
            padding: 2.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.2);
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
        }
        .form-control, .form-select {
            background-color: #060d12;
            border: 1px solid #334155;
            color: #f1f5f9;
            border-radius: 10px;
            padding: 0.75rem 1rem;
            transition: all 0.2s ease;
        }
        .form-control:focus, .form-select:focus {
            background-color: #060d12;
            border-color: #14b8a6;
            color: #f1f5f9;
            box-shadow: 0 0 0 3px rgba(20, 184, 166, 0.2);
        }
        .form-label {
            font-size: 0.9rem;
            font-weight: 500;
            color: #cbd5e1;
        }
        .btn-submit {
            background: linear-gradient(135deg, #0f766e 0%, #14b8a6 100%);
            border: none;
            color: white;
            padding: 0.75rem 1.5rem;
            border-radius: 10px;
            font-weight: 600;
            transition: all 0.2s ease;
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 10px 15px -3px rgba(13, 148, 136, 0.3);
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

        <div class="card-custom">
            <h4 class="fw-bold text-white mb-1"><?= isset($record) ? 'Edit Laporan Kerusakan' : 'Tambah Laporan Kerusakan'; ?></h4>
            <p class="text-secondary small mb-4"><?= isset($record) ? 'Sesuaikan data laporan kerusakan fasilitas kampus' : 'Input data pelaporan kerusakan fasilitas baru'; ?></p>

            <!-- Alerts -->
            <?php if(isset($_SESSION['error'])): ?>
                <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger small mb-3">
                    <?= $_SESSION['error']; ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <!-- Form -->
            <form action="<?= isset($record) ? site_url('laporan/edit/'.$record->id) : site_url('laporan/tambah'); ?>" method="POST" enctype="multipart/form-data">
                
                <div class="mb-3">
                    <label class="form-label">Lokasi Fasilitas Kampus</label>
                    <select name="lokasi_fasilitas" class="form-select text-light" style="background-color: #060d12;" required>
                        <option value="" disabled <?= !isset($record) ? 'selected' : ''; ?>>Pilih Lokasi Fasilitas</option>
                        <?php 
                        $lokasi_options = ['Lingkungan FIT', 'Ruang Kelas', 'Laboratorium', 'Mushola', 'Kantin', 'Toilet'];
                        foreach ($lokasi_options as $opt):
                        ?>
                            <option value="<?= $opt; ?>" <?= (isset($record) && $record->lokasi_fasilitas === $opt) ? 'selected' : ''; ?>><?= $opt; ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Waktu Laporan</label>
                        <input type="datetime-local" name="waktu_laporan" class="form-control" 
                               value="<?= isset($record) ? date('Y-m-d\TH:i', strtotime($record->waktu_laporan)) : date('Y-m-d\TH:i'); ?>" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Jumlah Fasilitas Rusak</label>
                        <input type="number" name="jumlah_fasilitas_rusak" class="form-control" placeholder="1" min="1"
                               value="<?= isset($record) ? $record->jumlah_fasilitas_rusak : '1'; ?>" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Deskripsi Kondisi Kerusakan</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Jelaskan kondisi kerusakan secara detail..." required><?= isset($record) ? $record->deskripsi : ''; ?></textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Bukti Kerusakan (Gambar)</label>
                    <input type="file" name="foto_bukti" class="form-control" accept="image/png, image/jpeg, image/jpg" <?= isset($record) ? '' : 'required'; ?>>
                    <p class="text-secondary small mt-1">Hanya file PNG, JPG, JPEG (Maksimal 2MB)</p>
                    
                    <?php if(isset($record) && $record->foto_bukti): ?>
                        <div class="mt-3">
                            <small class="text-secondary d-block mb-1">Foto bukti saat ini:</small>
                            <img src="<?= base_url('uploads/'.$record->foto_bukti); ?>" class="rounded" width="120" style="border: 1px solid rgba(255,255,255,0.08);">
                        </div>
                    <?php endif; ?>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <button type="submit" class="btn btn-submit">Simpan Laporan</button>
                    <a href="<?= site_url('laporan'); ?>" class="btn btn-outline-secondary py-2 px-3 rounded-10" style="border-radius: 10px;">Batal</a>
                </div>
            </form>
        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
