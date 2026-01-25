<?php

namespace App\Notifications;

use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PeminjamanRejected extends Notification
{
    use Queueable;

    protected $peminjaman;

    public function __construct(Peminjaman $peminjaman)
    {
        $this->peminjaman = $peminjaman;
    }

    public function via(object $notifiable): array
    {
        return ['mail', 'database'];
    }

    public function toMail(object $notifiable): MailMessage
    {
        return (new MailMessage)
                    ->subject('Peminjaman Barang Ditolak')
                    ->greeting('Halo ' . $notifiable->nama . ',')
                    ->line('Maaf, pengajuan peminjaman barang Anda telah ditolak.')
                    ->line('Detail Peminjaman:')
                    ->line('Barang: ' . $this->peminjaman->barang->nama_barang)
                    ->line('Jumlah: ' . $this->peminjaman->jumlah)
                    ->line('Alasan Penolakan: ' . $this->peminjaman->alasan_penolakan)
                    ->action('Lihat Detail', route('mahasiswa.peminjaman.show', $this->peminjaman->id))
                    ->line('Silakan hubungi staff untuk informasi lebih lanjut.');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'peminjaman_id' => $this->peminjaman->id,
            'barang' => $this->peminjaman->barang->nama_barang,
            'jumlah' => $this->peminjaman->jumlah,
            'status' => 'rejected',
            'alasan' => $this->peminjaman->alasan_penolakan,
            'message' => 'Peminjaman Anda telah ditolak.',
        ];
    }
}
