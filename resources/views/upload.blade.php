<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengajuan TA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Nunito', sans-serif;
        }
        .sidebar {
            width: 250px;
            background: linear-gradient(135deg, #4e73df, #224abe);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            color: white;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
        }
        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        .card-header {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
            border-radius: 0.35rem 0.35rem 0 0 !important;
        }
        .btn-primary {
            background: linear-gradient(135deg, #4e73df, #224abe);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #224abe, #4e73df);
        }
        .form-label {
            font-weight: 600;
            color: #495057;
        }
        .form-control {
            border-radius: 0.35rem;
            border: 1px solid #d1d3e2;
        }
        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="p-4">
            <h4 class="text-center mb-4">FITUR</h4>
            <ul class="nav flex-column">
                <li class="nav-item mb-2">
                    <a href="{{ route('mahasiswa.dashboard') }}" class="nav-link text-white">
                        <i class="fas fa-tachometer-alt me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('mahasiswa.upload-pdf') }}" class="nav-link text-white active">
                        <i class="fas fa-file-upload me-2"></i> Upload TA
                    </a>
                </li>
                <li class="nav-item mb-2">
                    <a href="{{ route('mahasiswa.pdf') }}" class="nav-link text-white">
                        <i class="fas fa-file-pdf me-2"></i> Pengajuan Saya
                    </a>
                </li>
                <li class="nav-item">
                    <form method="POST" action="{{ route('logout') }}" class="d-inline">
                        @csrf
                        <button type="submit" class="nav-link text-white bg-transparent border-0 w-100 text-start">
                            <i class="fas fa-sign-out-alt me-2"></i> Logout
                        </button>
                    </form>
                </li>
            </ul>
        </div>
    </div>

    <!-- Main Content -->
    <div class="content">
        <div class="container-fluid">
            <h2 class="mb-4">FORM PENGAJUAN TA</h2>
            
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    @if(session('pdf_id'))
                        <br><small>Klik <a href="#" onclick="openPdfPopup({{ session('pdf_id') }})">di sini</a> untuk melihat PDF yang baru diupload.</small>
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Isi Data Dengan Lengkap</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('pdf.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row">
                            <!-- Left Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nama" class="form-label">Nama</label>
                                    <input type="text" 
                                           class="form-control @error('nama') is-invalid @enderror" 
                                           id="nama" 
                                           name="nama" 
                                           value="{{ old('nama') }}" 
                                           placeholder="Nama Lengkap" 
                                           required>
                                    @error('nama')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="nim" class="form-label">NIM</label>
                                    <input type="text" 
                                           class="form-control @error('nim') is-invalid @enderror" 
                                           id="nim" 
                                           name="nim" 
                                           value="{{ old('nim') }}" 
                                           placeholder="Nomor Induk Mahasiswa" 
                                           required>
                                    @error('nim')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="title" class="form-label">Judul TA</label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title') }}" 
                                           placeholder="Judul Tugas Akhir" 
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label class="form-label">Tanggal Sidang</label>
                                    <div class="row">
                                        <div class="col-3">
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="tanggal" 
                                                   placeholder="1" 
                                                   min="1" 
                                                   max="31" 
                                                   value="{{ old('tanggal', '1') }}" 
                                                   required>
                                        </div>
                                        <div class="col-5">
                                            <select class="form-control" name="bulan" required>
                                                <option value="Januari" {{ old('bulan') == 'Januari' ? 'selected' : '' }}>Januari</option>
                                                <option value="Februari" {{ old('bulan') == 'Februari' ? 'selected' : '' }}>Februari</option>
                                                <option value="Maret" {{ old('bulan') == 'Maret' ? 'selected' : '' }}>Maret</option>
                                                <option value="April" {{ old('bulan') == 'April' ? 'selected' : '' }}>April</option>
                                                <option value="Mei" {{ old('bulan') == 'Mei' ? 'selected' : '' }}>Mei</option>
                                                <option value="Juni" {{ old('bulan') == 'Juni' ? 'selected' : '' }}>Juni</option>
                                                <option value="Juli" {{ old('bulan') == 'Juli' ? 'selected' : '' }}>Juli</option>
                                                <option value="Agustus" {{ old('bulan') == 'Agustus' ? 'selected' : '' }}>Agustus</option>
                                                <option value="September" {{ old('bulan') == 'September' ? 'selected' : '' }}>September</option>
                                                <option value="Oktober" {{ old('bulan') == 'Oktober' ? 'selected' : '' }}>Oktober</option>
                                                <option value="November" {{ old('bulan') == 'November' ? 'selected' : '' }}>November</option>
                                                <option value="Desember" {{ old('bulan') == 'Desember' ? 'selected' : '' }}>Desember</option>
                                            </select>
                                        </div>
                                        <div class="col-4">
                                            <input type="number" 
                                                   class="form-control" 
                                                   name="tahun" 
                                                   placeholder="2025" 
                                                   min="2020" 
                                                   max="2030" 
                                                   value="{{ old('tahun', '2025') }}" 
                                                   required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column -->
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="pem1" class="form-label">Pembimbing 1</label>
                                    <input type="text" 
                                           class="form-control @error('pem1') is-invalid @enderror" 
                                           id="pem1" 
                                           name="pem1" 
                                           value="{{ old('pem1') }}" 
                                           placeholder="Pembimbing 1" 
                                           required>
                                    @error('pem1')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="pem2" class="form-label">Pembimbing 2</label>
                                    <input type="text" 
                                           class="form-control @error('pem2') is-invalid @enderror" 
                                           id="pem2" 
                                           name="pem2" 
                                           value="{{ old('pem2') }}" 
                                           placeholder="Pembimbing 2" 
                                           required>
                                    @error('pem2')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="tgl_buat_surat" class="form-label">Tgl Buat Surat</label>
                                    <input type="date" 
                                           class="form-control @error('tgl_buat_surat') is-invalid @enderror" 
                                           id="tgl_buat_surat" 
                                           name="tgl_buat_surat" 
                                           value="{{ old('tgl_buat_surat') }}" 
                                           required>
                                    @error('tgl_buat_surat')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Upload Section -->
                        <div class="mb-3">
                            <label for="file" class="form-label">Upload File PDF TA</label>
                            <input type="file" 
                                   class="form-control @error('file') is-invalid @enderror" 
                                   id="file" 
                                   name="file" 
                                   accept=".pdf" 
                                   required>
                            <div class="form-text">Format yang diizinkan: PDF (Maksimal 10MB)</div>
                            @error('file')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-arrow-up"></i> Kirim Data
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // File size validation
        document.getElementById('file').addEventListener('change', function() {
            const file = this.files[0];
            const maxSize = 10 * 1024 * 1024; // 10MB
            
            if (file && file.size > maxSize) {
                alert('File terlalu besar. Maksimal ukuran file adalah 10MB.');
                this.value = '';
            }
        });

        // PDF Popup Function
        function openPdfPopup(pdfId) {
            const popupUrl = `/pdf-viewer/${pdfId}`;
            const popup = window.open(popupUrl, 'pdfViewer', 
                'width=1200,height=800,scrollbars=yes,resizable=yes,toolbar=yes,menubar=yes,location=yes,status=yes');
            
            if (popup) {
                popup.focus();
            } else {
                // Fallback if popup is blocked
                alert('Popup diblokir oleh browser. Silakan izinkan popup untuk situs ini.');
            }
        }
    </script>
</body>
</html>
