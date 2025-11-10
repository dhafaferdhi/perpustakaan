<?php

use App\Http\Controllers\PdfController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

// Rute untuk dashboard berdasarkan role
Route::get('/dashboard', function () {
    if (Auth::user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    } else {
        return redirect()->route('mahasiswa.dashboard');
    }
})->middleware(['auth'])->name('dashboard');

// Rute untuk mahasiswa
Route::middleware(['auth', 'CheckRole:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [PdfController::class, 'mahasiswaDashboard'])->name('dashboard');
    Route::get('/upload-pdf', [PdfController::class, 'mahasiswaUploadPdf'])->name('upload-pdf');
    Route::get('/pdf', [PdfController::class, 'mahasiswaPdf'])->name('pdf');
    Route::get('/pdf/{id}', [PdfController::class, 'mahasiswaPdfShow'])->name('pdf.show');
    Route::get('/notifications', [PdfController::class, 'mahasiswaNotifications'])->name('notifications');
    Route::post('/notifications/mark-all-read', [PdfController::class, 'markAllNotificationsRead'])->name('notifications.markAllRead');
    Route::delete('/notifications/delete-all', [PdfController::class, 'deleteAllNotifications'])->name('notifications.deleteAll');
});

// Rute untuk admin
Route::middleware(['auth', 'CheckRole:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [PdfController::class, 'index'])->name('dashboard');
    Route::post('/pdf/{id}/status', [PdfController::class, 'updateStatus'])->name('pdf.updateStatus');
    Route::delete('/pdf/{id}', [PdfController::class, 'destroy'])->name('pdf.destroy');
    // Surat TA preview dan download
    Route::get('/surat/ta/{id}', [PdfController::class, 'suratPreview'])->name('surat.ta.preview');
    Route::get('/surat/ta/{id}/download', [PdfController::class, 'suratDownload'])->name('surat.ta.download');
});

// Rute untuk PDF (dapat diakses oleh admin dan mahasiswa)
Route::middleware(['auth'])->group(function () {
    Route::get('/pdf-viewer/{id}', [PdfController::class, 'pdfViewer'])->name('pdf.viewer');
    Route::get('/pdf-stream/{id}', [PdfController::class, 'streamPdf'])->name('pdf.stream');
    Route::post('/pdf', [PdfController::class, 'store'])->name('pdf.store');
    Route::delete('/pdf/{id}', [PdfController::class, 'destroy'])->name('pdf.destroy');
});

// API route untuk cek session
Route::get('/api/check-session', function () {
    if (Auth::check()) {
        return response()->json(['status' => 'active']);
    }
    return response()->json(['status' => 'expired'], 401);
});

// Rute untuk authentication
require __DIR__.'/auth.php';
