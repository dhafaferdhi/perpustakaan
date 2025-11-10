<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Notification;
use App\Notifications\StatusChanged;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf as DompdfFacade;

class PdfController extends Controller
{
    /**
     * Tampilkan semua PDF di dashboard admin
     */
    public function index()
    {
        $pdfs = Pdf::with('user')->get();
        return view('admin.pdf.index', compact('pdfs'));
    }
    
    /**
     * Tampilkan halaman upload PDF untuk mahasiswa
     */
    public function mahasiswaUploadPdf()
    {
        return view('upload');
    }

    /**
     * Tampilkan dashboard mahasiswa
     */
    public function mahasiswaDashboard()
    {
        $user = Auth::user();
        $pdfs = Pdf::where('user_id', $user->id)->get();
        return view('mahasiswa.dashboard', compact('pdfs'));
    }
    
    /**
     * Tampilkan PDF milik mahasiswa yang login
     */
    public function mahasiswaPdf()
    {
        $user = Auth::user();
        $pdfs = Pdf::where('user_id', $user->id)->get();
        return view('mahasiswa.pdf', compact('pdfs'));
    }
    
    /**
     * Tampilkan detail PDF untuk mahasiswa
     */
    public function mahasiswaPdfShow($id)
    {
        $user = Auth::user();
        $pdf = Pdf::findOrFail($id);
        
        // Pastikan mahasiswa hanya bisa melihat PDF miliknya sendiri
        if ($pdf->user_id != $user->id) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat pengajuan TA ini.');
        }
        
        return view('mahasiswa.show', compact('pdf'));
    }
    
    /**
     * Tampilkan detail PDF atau daftar PDF (untuk admin/dosen)
     */
    public function show(Request $request)
    {
        // Pastikan pengguna adalah admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda tidak memiliki akses untuk halaman ini.');
        }
        
        // Jika ada parameter id, ambil data berdasarkan id untuk detail
        if ($request->has('id')) {
            $pdf = Pdf::findOrFail($request->id);
            return view('show-detail', compact('pdf'));
        }
        
        // Jika tidak ada parameter, tampilkan semua data untuk halaman bimbingan
        $pdfs = Pdf::all();
        return view('show', compact('pdfs'));
    }
    
    /**
     * Tampilkan PDF dalam popup viewer
     */
    public function pdfViewer($id)
    {
        $pdf = Pdf::with('user')->findOrFail($id);
        
        // Pastikan user hanya bisa melihat PDF miliknya sendiri (untuk mahasiswa)
        if (Auth::user()->role === 'mahasiswa' && $pdf->user_id !== Auth::id()) {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda tidak memiliki akses untuk melihat pengajuan TA ini.');
        }
        
        return view('pdf-viewer', compact('pdf'));
    }

    /**
     * Stream file PDF secara aman (menghindari 403 pada /storage)
     */
    public function streamPdf($id)
    {
        $pdf = Pdf::with('user')->findOrFail($id);

        // Cek hak akses: mahasiswa hanya miliknya sendiri
        if (Auth::user()->role === 'mahasiswa' && $pdf->user_id !== Auth::id()) {
            abort(403);
        }

        $path = storage_path('app/public/pdfs/' . $pdf->file_path);
        if (!file_exists($path)) {
            abort(404);
        }

        if (request()->boolean('download')) {
            return response()->download($path, ($pdf->title ?? 'document') . '.pdf', [
                'Content-Type' => 'application/pdf',
            ]);
        }

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Cache-Control' => 'private, max-age=0, must-revalidate',
        ]);
    }
    
    /**
     * Simpan PDF baru (untuk mahasiswa)
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|string|max:255',
            'nim' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'pem1' => 'required|string|max:255',
            'pem2' => 'required|string|max:255',
            'tanggal' => 'required|numeric|min:1|max:31',
            'bulan' => 'required|string',
            'tahun' => 'required|numeric|min:2020|max:2030',
            'tgl_buat_surat' => 'required|date',
            'file' => 'required|mimes:pdf|max:10240', // max 10MB
        ]);
        
        try {
            // Upload file
            $pdfFile = $request->file('file');
            $pdfFileName = time() . '_' . $pdfFile->getClientOriginalName();
            $pdfPath = $pdfFile->storeAs('pdfs', $pdfFileName, 'public');
            
            // Format tanggal sidang
            $tanggalSidang = $request->tanggal . ' ' . $request->bulan . ' ' . $request->tahun;
            
            // Generate nomor surat otomatis
            $lastPdf = Pdf::orderBy('id', 'desc')->first();
            $nomorUrut = $lastPdf ? $lastPdf->id + 1 : 1;
            $nomorSurat = 'TA/' . date('Y') . '/' . str_pad($nomorUrut, 3, '0', STR_PAD_LEFT);
            
            // Simpan data ke database dengan status default 'pending'
            $pdf = Pdf::create([
                'nomor_surat' => $nomorSurat,
                'nama' => $request->nama,
                'nim' => $request->nim,
                'title' => $request->title,
                'user_id' => Auth::id(),
                'pem1' => $request->pem1,
                'pem2' => $request->pem2,
                'tanggal_sidang' => $tanggalSidang,
                'tgl_buat_surat' => $request->tgl_buat_surat,
                'file_path' => $pdfFileName,
                'status' => 'pending'
            ]);
            
            // Redirect ke dashboard mahasiswa dengan PDF ID untuk popup
            return redirect()->route('mahasiswa.dashboard')
                ->with('success', 'Pengajuan TA berhasil dikirim dan sedang menunggu persetujuan.')
                ->with('pdf_id', $pdf->id);
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat mengupload file. Silakan coba lagi.');
        }
    }
    
    /**
     * Hapus PDF
     */
    public function destroy($id)
    {
        // Pastikan pengguna adalah admin atau pemilik PDF
        $pdf = Pdf::findOrFail($id);
        
        if (Auth::user()->role !== 'admin' && $pdf->user_id !== Auth::id()) {
            return redirect()->back()->with('error', 'Anda tidak memiliki akses untuk menghapus pengajuan ini.');
        }

        try {
            // Hapus file PDF dari storage
            if ($pdf->file_path && Storage::disk('public')->exists('pdfs/' . $pdf->file_path)) {
                Storage::disk('public')->delete('pdfs/' . $pdf->file_path);
            }
            
            // Hapus data dari database
            $pdf->delete();
            
            $redirectRoute = Auth::user()->role === 'admin' ? 'admin.dashboard' : 'mahasiswa.dashboard';
            return redirect()->route($redirectRoute)->with('success', 'Pengajuan berhasil dihapus.');
            
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus pengajuan.');
        }
    }
    
    public function updateStatus(Request $request, $id)
    {
        // Pastikan pengguna adalah admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda tidak memiliki akses untuk halaman ini.');
        }

        // validasi input
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
            'rejection_reason' => 'nullable|string|max:500',
        ]);

        try {
            // cari data PDF berdasarkan ID
            $pdf = Pdf::findOrFail($id);
            
            // simpan status lama untuk pengecekan perubahan
            $oldStatus = $pdf->status;
            
            // update status
            $pdf->status = $request->status;
            if ($request->status === 'rejected' && $request->rejection_reason) {
                $pdf->rejection_reason = $request->rejection_reason;
            }
            $pdf->save();
            
            // Kirim notifikasi jika status berubah
            if ($oldStatus !== $request->status && $pdf->user) {
                // Simpan notifikasi ke database dengan alasan penolakan jika ada
                $pdf->user->notify(new StatusChanged($pdf, $request->status, $request->rejection_reason));
            }

            return redirect()->route('admin.dashboard')->with('success', 'Status berhasil diperbarui menjadi ' . ucfirst($request->status));
        } catch (\Exception $e) {
            return redirect()->route('admin.dashboard')->with('error', 'Terjadi kesalahan saat memperbarui status: ' . $e->getMessage());
        }
    }

    /**
     * Tampilkan preview surat bukti penyerahan TA (HTML) untuk dicetak dari browser.
     */
    public function suratPreview($id)
    {
        // Hanya admin yang dapat mencetak dari dashboard admin
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $record = Pdf::with('user')->findOrFail($id);
        return view('surat.ta', [
            'record' => $record,
        ]);
    }

    /**
     * Export surat bukti penyerahan TA ke PDF (DOMPDF).
     */
    public function suratDownload($id)
    {
        if (Auth::user()->role !== 'admin') {
            return redirect()->route('mahasiswa.dashboard')->with('error', 'Anda tidak memiliki akses ke halaman ini.');
        }

        $record = Pdf::with('user')->findOrFail($id);
        $pdf = DompdfFacade::loadView('surat.ta', [
            'record' => $record,
        ])->setPaper('A4', 'portrait');

        return $pdf->stream('Bukti_Penyerahan_TA_'.$record->nim.'.pdf');
    }

    /**
     * Tampilkan halaman notifikasi untuk mahasiswa
     */
    public function mahasiswaNotifications()
    {
        $user = Auth::user();
        return view('mahasiswa.notifications');
    }

    /**
     * Tandai semua notifikasi sebagai sudah dibaca
     */
    public function markAllNotificationsRead()
    {
        $user = Auth::user();
        $user->unreadNotifications->markAsRead();
        
        return redirect()->route('mahasiswa.notifications')->with('success', 'Semua notifikasi telah ditandai sebagai sudah dibaca.');
    }

    /**
     * Hapus semua notifikasi
     */
    public function deleteAllNotifications()
    {
        $user = Auth::user();
        $user->notifications()->delete();
        
        return redirect()->route('mahasiswa.notifications')->with('success', 'Semua notifikasi telah dihapus.');
    }
}
