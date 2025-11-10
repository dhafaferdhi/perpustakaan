<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CRUD PDF</title>
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            /* Background gradient */
            background: linear-gradient(135deg, #f0f4ff 0%, #e8eefc 50%, #f9fbff 100%);
            position: relative;
            overflow-x: hidden;
        }

        /* Haluskan background dengan pattern */
        body::before {
            content: "";
            position: fixed;
            top: 0; left: 0;
            width: 100%; height: 100%;
            background-image: url('https://www.transparenttextures.com/patterns/cubes.png');
            opacity: 0.05; /* transparan supaya halus */
            z-index: -1;
        }

        /* Sidebar */
        .sidebar {
            height: 100vh;
            width: 250px;
            background: linear-gradient(180deg, #1e3c72, #2a5298);
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }
        .sidebar h4 {
            font-weight: bold;
            letter-spacing: 1px;
            margin-bottom: 20px;
        }
        .sidebar a, .sidebar form button {
            padding: 12px 20px;
            font-size: 16px;
            color: #fff;
            display: block;
            text-decoration: none;
            border: none;
            background: none;
            transition: background 0.3s;
        }
        .sidebar a:hover, .sidebar form button:hover {
            background: rgba(255,255,255,0.15);
            border-radius: 5px;
        }

        /* Content */
        .content {
            margin-left: 250px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        /* Navbar */
        .topbar {
            background: white;
            padding: 15px 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.05);
        }
        .topbar h4 {
            font-weight: bold;
            margin: 0;
        }

        /* Card */
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.05);
            transition: transform 0.2s, box-shadow 0.2s;
            background: white;
        }
        .card:hover {
            transform: translateY(-3px);
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
        }
        .card-header {
            border-radius: 12px 12px 0 0;
        }

        /* Form */
        .form-control {
            border-radius: 8px;
        }
        .form-label {
            font-weight: 500;
        }
    </style>
</head>
<body>

    <!-- Sidebar -->
    <div class="sidebar">
        <h4 class="text-center">FITUR</h4>
        <a href="#"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
        <a href="#"><i class="fas fa-users me-2"></i> Pengguna</a>
        <a href="#"><i class="fas fa-file-pdf me-2"></i> Kelola PDF</a>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
        </form>
    </div>

    <!-- Content -->
    <div class="content">
        <!-- Navbar -->
        <nav class="navbar topbar">
            <div class="container-fluid justify-content-between">
                <h4>FORM PENGAJUAN TA</h4>
                <div class="dropdown">
                    <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-user-circle"></i> Admin
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#">Profil</a></li>
                        <li>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="dropdown-item text-danger">Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Main content -->
        <div class="p-4">
            <!-- Form Data dan Upload PDF -->
            <div class="card mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Isi Data Dengan Lengkap</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('pdf.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Nama</label>
                                <input type="text" class="form-control" name="nama" placeholder="Nama Lengkap" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pembimbing 1</label>
                                <input type="text" class="form-control" name="pembimbing1" placeholder="Pembimbing 1" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">NIM</label>
                                <input type="text" class="form-control" name="NIM" placeholder="Nomor Induk Mahasiswa" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Pembimbing 2</label>
                                <input type="text" class="form-control" name="pembimbing2" placeholder="Pembimbing 2">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Judul TA</label>
                                <input type="text" class="form-control" name="judulta" placeholder="Judul Tugas Akhir" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tgl Buat Surat</label>
                                <input type="date" class="form-control" name="tglbuatsurat">
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Tanggal Sidang</label>
                                <div class="d-flex gap-2">
                                    <select class="form-control" name="tanggal" required>
                                        @for ($i = 1; $i <= 31; $i++)
                                            <option value="{{ $i }}">{{ $i }}</option>
                                        @endfor
                                    </select>
                                    <select class="form-control" name="bulan" required>
                                        <option>Januari</option><option>Februari</option>
                                        <option>Maret</option><option>April</option>
                                        <option>Mei</option><option>Juni</option>
                                        <option>Juli</option><option>Agustus</option>
                                        <option>September</option><option>Oktober</option>
                                        <option>November</option><option>Desember</option>
                                    </select>
                                    <select class="form-control" name="tahun" required>
                                        @for ($i = date('Y'); $i >= 2000; $i--)
                                            <option>{{ $i }}</option>
                                        @endfor
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 mt-4">
                                <label class="form-label">Upload File PDF TA</label>
                                <input type="file" name="pdf_file" accept="application/pdf" class="form-control mb-3" required>
                            </div>
                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary"><i class="fas fa-upload"></i> Kirim Data</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

                    </form>
                    @if(session('success'))
                        <div class="alert alert-success mt-2">{{ session('success') }}</div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
