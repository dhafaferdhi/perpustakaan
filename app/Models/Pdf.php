<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Notifiable;

class Pdf extends Model
{
    use HasFactory, Notifiable;
    
    protected $table = 'pdfs';
    
    protected $fillable = [
        'nomor_surat',
        'nama',
        'nim',
        'title',
        'user_id',
        'pem1',
        'pem2',
        'tanggal_sidang',
        'tgl_buat_surat',
        'description',
        'file_path',
        'nilai',
        'status',
        'rejection_reason'
    ];

    /**
     * Get the user that owns the PDF.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the status badge class.
     */
    public function getStatusBadgeClassAttribute()
    {
        return match($this->status) {
            'approved' => 'bg-success',
            'rejected' => 'bg-danger',
            default => 'bg-warning'
        };
    }

    /**
     * Get the status text.
     */
    public function getStatusTextAttribute()
    {
        return match($this->status) {
            'approved' => 'Diterima',
            'rejected' => 'Ditolak',
            default => 'Menunggu'
        };
    }
}
