<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PDF Viewer - {{ $pdf->title ?? 'Document' }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fc;
            font-family: 'Nunito', sans-serif;
        }
        .pdf-container {
            background: white;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            margin: 20px auto;
            max-width: 95%;
            height: 90vh;
            display: flex;
            flex-direction: column;
        }
        .pdf-header {
            background: linear-gradient(135deg, #4e73df, #224abe);
            color: white;
            padding: 15px 20px;
            border-radius: 10px 10px 0 0;
            display: flex;
            justify-content: between;
            align-items: center;
        }
        .pdf-content {
            flex: 1;
            padding: 0;
            position: relative;
        }
        .pdf-iframe {
            width: 100%;
            height: 100%;
            border: none;
            border-radius: 0 0 10px 10px;
        }
        .btn-download {
            background: linear-gradient(135deg, #28a745, #20c997);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .btn-download:hover {
            background: linear-gradient(135deg, #20c997, #28a745);
            color: white;
            transform: translateY(-2px);
        }
        .btn-close {
            background: linear-gradient(135deg, #dc3545, #c82333);
            border: none;
            color: white;
            padding: 8px 16px;
            border-radius: 5px;
            transition: all 0.3s ease;
        }
        .btn-close:hover {
            background: linear-gradient(135deg, #c82333, #dc3545);
            color: white;
        }
        .pdf-info {
            background: #f8f9fa;
            padding: 15px;
            border-bottom: 1px solid #dee2e6;
        }
        .info-item {
            margin-bottom: 8px;
        }
        .info-label {
            font-weight: bold;
            color: #495057;
        }
        .info-value {
            color: #6c757d;
        }
        .status-badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
        }
        .status-pending { background-color: #ffc107; color: #212529; }
        .status-approved { background-color: #28a745; color: white; }
        .status-rejected { background-color: #dc3545; color: white; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <div class="pdf-container">
            <!-- Header -->
            <div class="pdf-header">
                <div>
                    <h5 class="mb-0">
                        <i class="fas fa-file-pdf"></i> 
                        {{ $pdf->title ?? 'PDF Document' }}
                    </h5>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('pdf.stream', $pdf->id) }}?download=1" 
                       download 
                       class="btn-download">
                        <i class="fas fa-download"></i> Download
                    </a>
                    <button onclick="window.close()" class="btn-close">
                        <i class="fas fa-times"></i> Tutup
                    </button>
                </div>
            </div>

            <!-- PDF Info -->
            <div class="pdf-info">
                <div class="row">
                    <div class="col-md-3">
                        <div class="info-item">
                            <span class="info-label">Nomor Surat:</span>
                            <span class="info-value">{{ $pdf->nomor_surat ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-item">
                            <span class="info-label">Nama:</span>
                            <span class="info-value">{{ $pdf->nama ?? $pdf->user->name ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-item">
                            <span class="info-label">NIM:</span>
                            <span class="info-value">{{ $pdf->nim ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="info-item">
                            <span class="info-label">Status:</span>
                            <span class="status-badge status-{{ $pdf->status ?? 'pending' }}">
                                {{ ucfirst($pdf->status ?? 'pending') }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <div class="info-item">
                            <span class="info-label">Judul TA:</span>
                            <span class="info-value">{{ $pdf->title ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <span class="info-label">Pembimbing 1:</span>
                            <span class="info-value">{{ $pdf->pem1 ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <span class="info-label">Pembimbing 2:</span>
                            <span class="info-value">{{ $pdf->pem2 ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
                <div class="row mt-2">
                    <div class="col-md-4">
                        <div class="info-item">
                            <span class="info-label">Tanggal Sidang:</span>
                            <span class="info-value">{{ $pdf->tanggal_sidang ?? 'N/A' }}</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="info-item">
                            <span class="info-label">Tgl Buat Surat:</span>
                            <span class="info-value">{{ $pdf->tgl_buat_surat ?? 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- PDF Content -->
            <div class="pdf-content">
                @if($pdf->file_path && file_exists(storage_path('app/public/pdfs/' . $pdf->file_path)))
                    <iframe 
                        src="{{ route('pdf.stream', $pdf->id) }}#toolbar=1&navpanes=1&scrollbar=1" 
                        class="pdf-iframe"
                        title="PDF Viewer">
                    </iframe>
                @else
                    <div class="d-flex align-items-center justify-content-center h-100">
                        <div class="text-center">
                            <i class="fas fa-file-pdf fa-4x text-muted mb-3"></i>
                            <h5 class="text-muted">PDF tidak ditemukan</h5>
                            <p class="text-muted">File PDF mungkin telah dihapus atau tidak tersedia.</p>
                            <a href="{{ Auth::user()->role === 'admin' ? route('admin.dashboard') : route('mahasiswa.dashboard') }}" class="btn btn-primary">
                                <i class="fas fa-arrow-left"></i> Kembali ke Dashboard
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Auto-resize iframe
        function resizeIframe() {
            const container = document.querySelector('.pdf-container');
            const header = document.querySelector('.pdf-header');
            const info = document.querySelector('.pdf-info');
            const iframe = document.querySelector('.pdf-iframe');
            
            const headerHeight = header.offsetHeight;
            const infoHeight = info.offsetHeight;
            const containerHeight = container.offsetHeight;
            
            iframe.style.height = (containerHeight - headerHeight - infoHeight) + 'px';
        }

        // Resize on load and window resize
        window.addEventListener('load', resizeIframe);
        window.addEventListener('resize', resizeIframe);

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey || e.metaKey) {
                switch(e.key) {
                    case 's':
                        e.preventDefault();
                        document.querySelector('.btn-download').click();
                        break;
                    case 'w':
                        e.preventDefault();
                        window.close();
                        break;
                }
            }
        });
    </script>
</body>
</html>
