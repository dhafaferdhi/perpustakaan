<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Bimbingan - CRUD PDF</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(135deg, #f0f4ff, #e8eefc, #f9fbff);
      overflow-x: hidden;
    }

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
      transition: all 0.3s;
      z-index: 1000;
    }

    .sidebar-collapsed {
      left: -250px;
    }

    .sidebar h4 {
      font-weight: bold;
      text-align: center;
      margin-bottom: 1rem;
    }

    .sidebar a,
    .sidebar form button {
      padding: 12px 20px;
      font-size: 16px;
      color: #fff;
      display: block;
      text-decoration: none;
      border: none;
      background: none;
      transition: 0.3s;
      width: 100%;
      text-align: left;
    }

    .sidebar a:hover,
    .sidebar form button:hover {
      background: rgba(255, 255, 255, 0.1);
      border-radius: 5px;
    }

    .content {
      margin-left: 250px;
      padding: 20px;
      transition: all 0.3s;
    }

    .content-expanded {
      margin-left: 0;
    }

    .topbar {
      background-color: #fff;
      padding: 15px 25px;
      box-shadow: 0 2px 4px rgba(0,0,0,0.05);
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .menu-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 1.5rem;
      cursor: pointer;
      color: #1e3c72;
    }

    .card {
      border: none;
      border-radius: 12px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      background-color: #fff;
    }

    .table th, .table td {
      vertical-align: middle;
      text-align: center;
    }

    .table-responsive {
      overflow-x: auto;
    }

    .btn-lihat {
      background-color: #198754;
      color: white;
    }

    .btn-nilai {
      background-color: #ffc107;
      color: black;
    }

    .btn-delete {
      background-color: #dc3545;
      color: white;
    }

    .btn-light:hover {
      background-color: #e2e6ea;
    }

    /* Responsive styles */
    @media (max-width: 991.98px) {
      .sidebar {
        left: -250px;
      }
      .content {
        margin-left: 0;
      }
      .menu-toggle {
        display: block;
      }
      .sidebar.show {
        left: 0;
      }
    }

    @media (max-width: 767.98px) {
      .table th, .table td {
        font-size: 0.85rem;
      }
      .btn-sm {
        padding: 0.25rem 0.4rem;
        font-size: 0.75rem;
      }
    }

    @media (max-width: 575.98px) {
      .topbar {
        padding: 10px 15px;
      }
      .topbar h4 {
        font-size: 1.2rem;
      }
    }
  </style>
</head>
<body>

  <!-- Sidebar -->
  <div class="sidebar">
    <h4>FITUR</h4>
    <a href="{{ route('dashboard') }}"><i class="fas fa-tachometer-alt me-2"></i> Dashboard</a>
    <a href="#"><i class="fas fa-users me-2"></i> Pengguna</a>
    <a href="{{ url('/show') }}"><i class="fas fa-file-pdf me-2"></i> Kelola PDF</a>
    <form action="{{ route('logout') }}" method="POST">
      @csrf
      <button type="submit"><i class="fas fa-sign-out-alt me-2"></i> Logout</button>
    </form>
  </div>

  <!-- Content -->
  <div class="content">
    <!-- Topbar -->
    <div class="topbar">
      <div class="d-flex align-items-center">
        <button class="menu-toggle me-2" id="sidebarToggle">
          <i class="fas fa-bars"></i>
        </button>
        <h4 class="mb-0">HASIL PENGIRIMAN</h4>
      </div>
      <div class="dropdown">
        <button class="btn btn-light dropdown-toggle" data-bs-toggle="dropdown">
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

    <!-- Main Content -->
    <div class="mt-4">
      <div class="card">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Data Mahasiswa</h5>
          <a href="{{ route('dashboard') }}" class="btn btn-light"><i class="fas fa-plus"></i> Tambah Data</a>
        </div>
        <div class="card-body">
          <p>Dibawah ini merupakan data mahasiswa:</p>

          @if(session('success'))
          <div class="alert alert-success">
            {{ session('success') }}
          </div>
          @endif

          <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
              <thead class="table-light">
                <tr>
                  <th>No</th>
                  <th>Nama</th>
                  <th>Pembimbing 1</th>
                  <th>NIM</th>
                  <th>Pembimbing 2</th>
                  <th>Judul TA</th>
                  <th>Tgl Buat Surat</th>
                  <th>Tanggal Sidang</th>
                  <th>Laporan</th>
                  <th>Nilai</th>
                  <th>Status</th>
                  <th>Aksi</th>
                </tr>
              </thead>
              <tbody>
                @forelse($pdfs as $key => $pdf)
                <tr>
                  <td>{{ $key + 1 }}</td>
                  <td>{{ $pdf->nama }}</td>
                  <td>{{ $pdf->pem1 }}</td>
                  <td>{{ $pdf->nim }}</td>
                  <td>{{ $pdf->pem2 }}</td>
                  <td>{{ $pdf->judul_ta }}</td>
                  <td>{{ $pdf->tgl_buat_surat }}</td>
                  <td>{{ $pdf->tanggal_sidang }}</td>
                  <td>
                    <a href="{{ url('/show?id=' . $pdf->id) }}" class="btn btn-sm btn-lihat">Lihat Dokumen</a>
                  </td>
                  <td>{{ $pdf->nilai ?? '-' }}</td>
                  <td>
                    <span class="badge {{ $pdf->status == 'Menunggu' ? 'bg-warning' : ($pdf->status == 'Diterima' ? 'bg-success' : 'bg-danger') }}">
                      {{ $pdf->status ?? 'Menunggu' }}
                    </span>
                  </td>
                  <td>
                    <button class="btn btn-sm btn-info mb-1" data-bs-toggle="modal" data-bs-target="#statusModal{{ $pdf->id }}">Status</button>
                    <form action="{{ route('pdf.destroy', $pdf->id) }}" method="POST" style="display:inline;">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')">Delete</button>
                    </form>
                    
                    <!-- Modal Nilai -->
                    <div class="modal fade" id="nilaiModal{{ $pdf->id }}" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Beri Nilai untuk {{ $pdf->nama }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <form action="{{ route('pdf.nilai', $pdf->id) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                              <label class="form-label">Nilai</label>
                              <input type="text" name="nilai" class="form-control" value="{{ $pdf->nilai ?? '' }}" required>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                              <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                    
                    <!-- Modal Status -->
                    <div class="modal fade" id="statusModal{{ $pdf->id }}" tabindex="-1">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <div class="modal-header">
                            <h5 class="modal-title">Update Status Pengajuan TA {{ $pdf->nama }}</h5>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                          </div>
                          <form action="{{ route('pdf.updateStatus', $pdf->id) }}" method="POST">
                            @csrf
                            <div class="modal-body">
                              <label class="form-label">Status</label>
                              <select name="status" class="form-select" required>
                                <option value="Menunggu" {{ $pdf->status == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                                <option value="Diterima" {{ $pdf->status == 'Diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="Ditolak" {{ $pdf->status == 'Ditolak' ? 'selected' : '' }}>Ditolak</option>
                              </select>
                            </div>
                            <div class="modal-footer">
                              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                              <button type="submit" class="btn btn-primary">Simpan</button>
                            </div>
                          </form>
                        </div>
                      </div>
                    </div>
                  </td>
                </tr>
                @empty
                <tr>
                  <td colspan="11" class="text-center">Tidak ada data</td>
                </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

  @if(session('success'))
  <script>alert("{{ session('success') }}");</script>
  @endif
  
  <script>
    // Toggle sidebar on mobile
    document.addEventListener('DOMContentLoaded', function() {
      const sidebarToggle = document.getElementById('sidebarToggle');
      const sidebar = document.querySelector('.sidebar');
      const content = document.querySelector('.content');
      
      sidebarToggle.addEventListener('click', function() {
        sidebar.classList.toggle('show');
      });
      
      // Auto-hide sidebar when clicking outside on mobile
      document.addEventListener('click', function(event) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnToggle = sidebarToggle.contains(event.target);
        
        if (!isClickInsideSidebar && !isClickOnToggle && window.innerWidth < 992 && sidebar.classList.contains('show')) {
          sidebar.classList.remove('show');
        }
      });
      
      // Adjust on window resize
      window.addEventListener('resize', function() {
        if (window.innerWidth >= 992) {
          sidebar.classList.remove('show');
        }
      });
    });
  </script>

</body>
</html>
