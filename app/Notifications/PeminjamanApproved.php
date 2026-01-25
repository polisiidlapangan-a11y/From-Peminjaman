<?php

namespace App\Notifications;

use App\Models\Peminjaman;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class PeminjamanApproved extends Notification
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
                    ->subject('Peminjaman Barang Disetujui')
                    ->greeting('Halo ' . $notifiable->nama . ',')
                    ->line('Pengajuan peminjaman barang Anda telah disetujui!')
                    ->line('Detail Peminjaman:')
                    ->line('Barang: ' . $this->peminjaman->barang->nama_barang)
                    ->line('Jumlah: ' . $this->peminjaman->jumlah)
                    ->line('Tanggal Pinjam: ' . ($this->peminjaman->tanggal_pinjam?->format('d-m-Y') ?? 'N/A'))
                    ->line('Tanggal Kembali Estimasi: ' . ($this->peminjaman->tanggal_kembali_estimasi?->format('d-m-Y') ?? 'N/A'))
                    ->action('Lihat Detail', route('mahasiswa.peminjaman.show', $this->peminjaman->id))
                    ->line('Terima kasih telah menggunakan layanan kami!');
    }

    public function toArray(object $notifiable): array
    {
        return [
            'peminjaman_id' => $this->peminjaman->id,
            'barang' => $this->peminjaman->barang->nama_barang,
            'jumlah' => $this->peminjaman->jumlah,
            'status' => 'approved',
            'message' => 'Peminjaman Anda telah disetujui!',
        ];
    }
}
