<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Pdf;

class StatusChanged extends Notification
{
    use Queueable;

    protected $pdf;
    protected $newStatus;
    protected $rejectionReason;

    /**
     * Create a new notification instance.
     */
    public function __construct(Pdf $pdf, string $newStatus, ?string $rejectionReason = null)
    {
        $this->pdf = $pdf;
        $this->newStatus = $newStatus;
        $this->rejectionReason = $rejectionReason;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database']; // Bisa ditambahkan 'mail' jika ingin mengirim email
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Status Pengajuan TA Diperbarui')
                    ->line('Status pengajuan TA Anda telah diperbarui.')
                    ->line('Judul TA: ' . $this->pdf->judul_ta)
                    ->line('Status baru: ' . $this->newStatus)
                    ->action('Lihat Detail', url('/show-detail/' . $this->pdf->id))
                    ->line('Terima kasih telah menggunakan aplikasi kami!');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $message = 'Status pengajuan TA Anda telah diperbarui menjadi ' . $this->newStatus;
        
        if ($this->newStatus === 'rejected' && $this->rejectionReason) {
            $message .= '. Alasan: ' . $this->rejectionReason;
        }
        
        return [
            'pdf_id' => $this->pdf->id,
            'title' => 'Status Pengajuan TA Diperbarui',
            'judul_ta' => $this->pdf->title ?? $this->pdf->judul_ta ?? 'N/A',
            'status' => $this->newStatus,
            'message' => $message,
            'rejection_reason' => $this->rejectionReason,
        ];
    }
}