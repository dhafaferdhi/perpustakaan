<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Mahasiswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4e73df;
            --secondary-color: #858796;
            --success-color: #1cc88a;
            --info-color: #36b9cc;
            --warning-color: #f6c23e;
            --danger-color: #e74a3b;
        }
        
        body {
            font-family: 'Nunito', sans-serif;
            background-color: #f8f9fc;
        }
        
        .sidebar {
            width: 250px;
            background-color: #4e73df;
            background-image: linear-gradient(180deg, #4e73df 10%, #224abe 100%);
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            z-index: 1000;
            transition: all 0.3s;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
        }
        
        .sidebar-collapsed {
            margin-left: -250px;
        }
        
        .sidebar .nav-item {
            padding: 0 1rem;
            margin-bottom: 0.2rem;
        }
        
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            padding: 1rem;
            border-radius: 0.35rem;
        }
        
        .sidebar .nav-link:hover {
            color: #fff;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .nav-link.active {
            color: #fff;
            font-weight: 700;
            background-color: rgba(255, 255, 255, 0.1);
        }
        
        .sidebar .sidebar-brand {
            height: 4.375rem;
            text-decoration: none;
            font-size: 1rem;
            font-weight: 800;
            padding: 1.5rem 1rem;
            text-align: center;
            letter-spacing: 0.05rem;
            color: #fff;
        }
        
        .content {
            margin-left: 250px;
            padding: 1.5rem;
            transition: all 0.3s;
        }
        
        .content-expanded {
            margin-left: 0;
        }
        
        .topbar {
            height: 4.375rem;
            background-color: #fff;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            padding: 0 1rem;
        }
        
        .menu-toggle {
            display: none;
            background: none;
            border: none;
            color: var(--primary-color);
            font-size: 1.5rem;
            cursor: pointer;
        }
        
        .card {
            border: none;
            border-radius: 0.35rem;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-bottom: 1.5rem;
        }
        
        .card-header {
            background-color: #f8f9fc;
            border-bottom: 1px solid #e3e6f0;
            padding: 0.75rem 1.25rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        
        .status-badge {
            padding: 0.25rem 0.5rem;
            border-radius: 0.35rem;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .status-menunggu {
            background-color: var(--warning-color);
            color: #fff;
        }
        
        .status-diterima {
            background-color: var(--success-color);
            color: #fff;
        }
        
        .status-ditolak {
            background-color: var(--danger-color);
            color: #fff;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--danger-color);
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            font-size: 0.7rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                margin-left: -250px;
            }
            
            .sidebar-collapsed {
                margin-left: 0;
            }
            
            .content {
                margin-left: 0;
            }
            
            .menu-toggle {
                display: block;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <a href="#" class="sidebar-brand">DASHBOARD MAHASISWA</a>
        <hr class="sidebar-divider my-0" style="border-color: rgba(255,255,255,0.2);">
        <ul class="nav flex-column">
            <li class="nav-item">
                <a class="nav-link" href="{{ route('mahasiswa.dashboard') }}">
                    <i class="fas fa-fw fa-tachometer-alt mr-2"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('mahasiswa.upload-pdf') }}">
                    <i class="fas fa-fw fa-upload mr-2"></i>
                    <span>Upload Pengajuan TA</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('mahasiswa.pdf') }}">
                    <i class="fas fa-fw fa-file-pdf mr-2"></i>
                    <span>Pengajuan TA Saya</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link active" href="{{ route('mahasiswa.notifications') }}">
                    <i class="fas fa-fw fa-bell mr-2"></i>
                    <span>Notifikasi</span>
                    @if(auth()->user()->unreadNotifications->count() > 0)
                        <span class="notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                    @endif
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ route('profile.edit') }}">
                    <i class="fas fa-fw fa-user mr-2"></i>
                    <span>Profil</span>
                </a>
            </li>
            <li class="nav-item">
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <a class="nav-link" href="{{ route('logout') }}" onclick="event.preventDefault(); this.closest('form').submit();">
                        <i class="fas fa-fw fa-sign-out-alt mr-2"></i>
                        <span>Logout</span>
                    </a>
                </form>
            </li>
        </ul>
    </div>

    <!-- Content -->
    <div class="content" id="content">
        <!-- Topbar -->
        <div class="topbar">
            <button class="menu-toggle" id="menuToggle">
                <i class="fas fa-bars"></i>
            </button>
            <div class="ml-auto d-flex align-items-center">
                <div class="position-relative mx-3">
                    <a href="{{ route('mahasiswa.notifications') }}" class="text-secondary">
                        <i class="fas fa-bell fa-fw"></i>
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="notification-badge">{{ auth()->user()->unreadNotifications->count() }}</span>
                        @endif
                    </a>
                </div>
                <div>
                    <span class="mr-2 d-none d-lg-inline text-gray-600">{{ Auth::user()->name }}</span>
                </div>
            </div>
        </div>

        <!-- Page Content -->
        <div class="container-fluid">
            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">
                    <i class="fas fa-bell"></i> Notifikasi
                </h1>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i> {{ session('success') }}
                    @if(session('pdf_id'))
                        <br><small>Klik <a href="#" onclick="openPdfPopup({{ session('pdf_id') }})">di sini</a> untuk melihat PDF yang baru diupload.</small>
                    @endif
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Notifications -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-bell"></i> Semua Notifikasi
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <span class="badge bg-danger ms-2">{{ auth()->user()->unreadNotifications->count() }} Baru</span>
                        @endif
                    </h6>
                    @if(auth()->user()->notifications->count() > 0)
                        <form method="POST" action="{{ route('mahasiswa.notifications.deleteAll') }}" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus semua notifikasi?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">
                                <i class="fas fa-trash"></i> Hapus Semua
                            </button>
                        </form>
                    @endif
                </div>
                <div class="card-body">
                    @if(auth()->user()->notifications->count() > 0)
                        <div class="list-group">
                            @foreach(auth()->user()->notifications as $notification)
                                <div class="list-group-item {{ $notification->read_at ? '' : 'bg-light' }}">
                                    <div class="d-flex w-100 justify-content-between">
                                        <h5 class="mb-1">{{ $notification->data['title'] ?? 'Notifikasi' }}</h5>
                                        <small>{{ $notification->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-1">{{ $notification->data['message'] ?? 'Tidak ada pesan' }}</p>
                                    @if(isset($notification->data['rejection_reason']) && $notification->data['rejection_reason'])
                                        <div class="mt-2 p-2 bg-warning bg-opacity-10 border-start border-warning">
                                            <small class="text-muted"><strong>Saran Perbaikan:</strong></small><br>
                                            <small>{{ $notification->data['rejection_reason'] }}</small>
                                        </div>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        
                        <!-- Mark all as read button -->
                        @if(auth()->user()->unreadNotifications->count() > 0)
                            <div class="mt-3 text-center">
                                <form method="POST" action="{{ route('mahasiswa.notifications.markAllRead') }}" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-check-double"></i> Tandai Semua Sudah Dibaca
                                    </button>
                                </form>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-bell fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada notifikasi</h5>
                            <p class="text-muted">Notifikasi akan muncul di sini ketika ada pembaruan status pengajuan TA Anda.</p>
                        </div>
                    @endif
                </div>
            </div>


        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle sidebar on mobile
        document.getElementById('menuToggle').addEventListener('click', function() {
            document.getElementById('sidebar').classList.toggle('sidebar-collapsed');
            document.getElementById('content').classList.toggle('content-expanded');
        });

        // Auto-hide sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const menuToggle = document.getElementById('menuToggle');
            
            if (window.innerWidth <= 768 && 
                !sidebar.contains(event.target) && 
                !menuToggle.contains(event.target) && 
                !sidebar.classList.contains('sidebar-collapsed')) {
                sidebar.classList.add('sidebar-collapsed');
                document.getElementById('content').classList.add('content-expanded');
            }
        });

        // Adjust sidebar visibility on window resize
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                document.getElementById('sidebar').classList.remove('sidebar-collapsed');
                document.getElementById('content').classList.remove('content-expanded');
            } else {
                document.getElementById('sidebar').classList.add('sidebar-collapsed');
                document.getElementById('content').classList.add('content-expanded');
            }
        });

        // Initial check for mobile view
        if (window.innerWidth <= 768) {
            document.getElementById('sidebar').classList.add('sidebar-collapsed');
            document.getElementById('content').classList.add('content-expanded');
        }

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