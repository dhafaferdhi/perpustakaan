<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Data PDF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f5f5f5;
            font-family: 'Segoe UI', sans-serif;
        }
        .header {
            background: linear-gradient(180deg, #1e3c72, #2a5298);
            color: white;
            padding: 10px 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
        .header img {
            height: 40px;
            margin-left: 20px;
        }
        .header .dashboard-link {
            margin-right: 20px;
            color: white;
            text-decoration: none;
            display: flex;
            align-items: center;
        }
        .header .dashboard-link i {
            margin-right: 5px;
        }
        .content {
            padding: 20px;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            margin-bottom: 20px;
        }
        .pdf-container {
            width: 100%;
            height: 600px;
            overflow: hidden;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }
        .pdf-embed {
            width: 100%;
            height: 100%;
        }
        .status-badge {
            font-size: 0.9rem;
            padding: 5px 10px;
            border-radius: 20px;
        }
        
        /* Responsive styles */
        @media (max-width: 767.98px) {
            .header img {
                height: 30px;
            }
            .content {
                padding: 15px;
            }
            .pdf-container {
                height: 400px;
            }
        }
        
        @media (max-width: 575.98px) {
            .header {
                padding: 8px 0;
            }
            .header img {
                height: 25px;
                margin-left: 10px;
            }
            .header .dashboard-link {
                margin-right: 10px;
                font-size: 0.9rem;
            }
            .content {
                padding: 10px;
            }
            .pdf-container {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <img src="https://unsika.ac.id/wp-content/uploads/2019/12/logo-web-unsika.png" alt="Logo Universitas Singaperbangsa Karawang">
        <a href="{{ route('dashboard') }}" class="dashboard-link"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
    </div>

    <div class="container content">
        <h2>Detail Data PDF</h2>
        <div class="card">
            <div class="card-body">
                @if($pdf)
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Nama:</strong> {{ $pdf->nama }}</p>
                            <p><strong>NIM:</strong> {{ $pdf->nim }}</p>
                            <p><strong>Judul TA:</strong> {{ $pdf->judul_ta }}</p>
                            <p><strong>Pembimbing 1:</strong> {{ $pdf->pem1 }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Pembimbing 2:</strong> {{ $pdf->pem2 }}</p>
                            <p><strong>Tanggal Buat Surat:</strong> {{ $pdf->tgl_buat_surat }}</p>
                            <p><strong>Tanggal Sidang:</strong> {{ $pdf->tanggal_sidang }}</p>
                            <p>
                                <strong>Status Pengajuan:</strong> 
                                <span class="badge status-badge {{ $pdf->status == 'Menunggu' ? 'bg-warning' : ($pdf->status == 'Diterima' ? 'bg-success' : 'bg-danger') }}">
                                    {{ $pdf->status ?? 'Menunggu' }}
                                </span>
                            </p>
                        </div>
                    </div>
                    
                    <p class="mt-3"><strong>File PDF:</strong></p>
                    <div class="pdf-container">
                        <embed src="{{ asset('storage/pdfs/' . $pdf->file_path) }}" type="application/pdf" class="pdf-embed" />
                    </div>
                @else
                    <div class="alert alert-danger">
                        Data PDF tidak ditemukan.
                    </div>
                @endif

                <a href="{{ url('/show') }}" class="btn btn-secondary mt-3">Kembali</a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>