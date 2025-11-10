<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - CRUD PDF</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <style>
        /* Tampilan mirip contoh foto kedua: header tipis dan layout lebar */
        .letter-preview-hint{font-size:12px;color:#6c757d}
    </style>
</head>
<body class="bg-light">

    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-graduation-cap"></i> ITENAS Admin
            </a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <i class="fas fa-user"></i> {{ Auth::user()->name }}
                </span>
                <button type="button" class="btn btn-outline-light btn-sm me-2" data-bs-toggle="modal" data-bs-target="#changePasswordModal">
                    <i class="fas fa-user-cog"></i> Profil
                </button>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">
                        <i class="fas fa-sign-out-alt"></i> Logout
                    </button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2><i class="fas fa-file-pdf"></i> Kelola PDF</h2>
            <a href="{{ url('/') }}" class="btn btn-secondary">
                <i class="fas fa-home"></i> Home
            </a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <!-- Tabel PDF -->
        <div class="card">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-list"></i> Daftar PDF Mahasiswa
            </div>
            <div class="card-body">
                @if($pdfs->count() > 0)
                    <table class="table table-bordered table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>#</th>
                                <th>Nomor Surat</th>
                                <th>Nama</th>
                                <th>NIM</th>
                                <th>Judul TA</th>
                                <th>Pembimbing 1</th>
                                <th>Pembimbing 2</th>
                                <th>Tanggal Sidang</th>
                                <th>File</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pdfs as $pdf)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $pdf->nomor_surat ?? '-' }}</td>
                                    <td>{{ $pdf->nama ?? $pdf->user->name ?? 'N/A' }}</td>
                                    <td>{{ $pdf->nim ?? '-' }}</td>
                                    <td>{{ $pdf->title }}</td>
                                    <td>{{ $pdf->pem1 ?? '-' }}</td>
                                    <td>{{ $pdf->pem2 ?? '-' }}</td>
                                    <td>{{ $pdf->tanggal_sidang ?? '-' }}</td>
                                    <td>
                                        <span class="text-muted">PDF tersimpan</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $pdf->status === 'approved' ? 'success' : ($pdf->status === 'rejected' ? 'danger' : 'warning') }}">
                                            {{ ucfirst($pdf->status ?? 'pending') }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#statusModal{{ $pdf->id }}">
                                                <i class="fas fa-edit"></i> Status
                                            </button>
                                            <a href="{{ route('admin.surat.ta.preview', $pdf->id) }}" class="btn btn-sm btn-success" target="_blank">
                                                <i class="fas fa-print"></i> Cetak Surat
                                            </a>
                                            
                                            <form action="{{ route('admin.pdf.destroy', $pdf->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Modal Status -->
                                <div class="modal fade" id="statusModal{{ $pdf->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Update Status</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <form action="{{ route('admin.pdf.updateStatus', $pdf->id) }}" method="POST">
                                                @csrf
                                                                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="status" class="form-label">Status</label>
                                                    <select name="status" class="form-control" required onchange="toggleRejectionReason(this.value)">
                                                        <option value="pending" {{ $pdf->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                        <option value="approved" {{ $pdf->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                                        <option value="rejected" {{ $pdf->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                    </select>
                                                </div>
                                                <div class="mb-3" id="rejectionReasonDiv" style="display: none;">
                                                    <label for="rejection_reason" class="form-label">Alasan Penolakan</label>
                                                    <textarea name="rejection_reason" class="form-control" rows="3" placeholder="Berikan alasan penolakan dan saran perbaikan...">{{ $pdf->rejection_reason ?? '' }}</textarea>
                                                    <small class="form-text text-muted">Alasan ini akan dikirim ke mahasiswa sebagai notifikasi.</small>
                                                </div>
                                            </div>
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                    <button type="submit" class="btn btn-primary">Update Status</button>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-file-pdf fa-3x text-muted mb-3"></i>
                        <p class="text-muted">Belum ada PDF yang diupload</p>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Modal: Ubah Password (Profil) -->
    <div class="modal fade" id="changePasswordModal" tabindex="-1" aria-labelledby="changePasswordLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="changePasswordLabel"><i class="fas fa-user-cog me-1"></i> Profil - Ubah Password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="{{ route('password.update') }}">
                    @csrf
                    @method('put')
                    <div class="modal-body">
                        @if (session('status') === 'password-updated')
                            <div class="alert alert-success">Password berhasil diperbarui.</div>
                        @endif

                        <div class="mb-3">
                            <label for="current_password" class="form-label">Password Saat Ini</label>
                            <input type="password" class="form-control @error('current_password', 'updatePassword') is-invalid @enderror" id="current_password" name="current_password" autocomplete="current-password" required>
                            @error('current_password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password Baru</label>
                            <input type="password" class="form-control @error('password', 'updatePassword') is-invalid @enderror" id="password" name="password" autocomplete="new-password" required>
                            @error('password', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password Baru</label>
                            <input type="password" class="form-control @error('password_confirmation', 'updatePassword') is-invalid @enderror" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
                            @error('password_confirmation', 'updatePassword')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // PDF Popup Function
        function openPdfPopup(pdfId) {
            const pdfUrl = `/pdf-viewer/${pdfId}`;
            const popup = window.open(pdfUrl, 'pdfViewer', 
                'width=1200,height=800,scrollbars=yes,resizable=yes,toolbar=yes,menubar=yes,location=yes,status=yes');
            
            if (popup) {
                popup.focus();
            } else {
                // Fallback if popup is blocked
                window.open(pdfUrl, '_blank');
            }
        }

        // Auto-refresh notifications
        setInterval(function() {
            // You can add auto-refresh logic here if needed
        }, 30000); // Refresh every 30 seconds

        // Auto-open change password modal if there are validation errors or after success
        (function() {
            const hasErrors = @json($errors->updatePassword->any());
            const passwordUpdated = @json(session('status') === 'password-updated');
            if (hasErrors || passwordUpdated) {
                const modalEl = document.getElementById('changePasswordModal');
                if (modalEl) {
                    const modal = new bootstrap.Modal(modalEl);
                    modal.show();
                }
            }
        })();

        // Toggle rejection reason field based on status selection
        function toggleRejectionReason(status) {
            const rejectionDiv = document.getElementById('rejectionReasonDiv');
            if (status === 'rejected') {
                rejectionDiv.style.display = 'block';
            } else {
                rejectionDiv.style.display = 'none';
            }
        }

        // Initialize rejection reason visibility on page load
        document.addEventListener('DOMContentLoaded', function() {
            const statusSelects = document.querySelectorAll('select[name="status"]');
            statusSelects.forEach(select => {
                toggleRejectionReason(select.value);
            });
        });
    </script>
</body>
</html>
