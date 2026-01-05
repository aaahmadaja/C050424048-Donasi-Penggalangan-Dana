<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LaporanDonasi;
use App\Models\Pembayaran;

class GenerateLaporanTahunan extends Command
{
    protected $signature = 'laporan:tahunan';
    protected $description = 'Generate laporan donasi tahunan';

    public function handle()
    {
        $tahun = now()->subYear()->year;

        $pembayaran = Pembayaran::where('status_pembayaran', 'berhasil')
            ->whereYear('tanggal_pembayaran', $tahun);

        LaporanDonasi::create([
            'jenis_laporan' => 'tahunan',
            'periode'       => (string) $tahun,
            'total_donasi'  => $pembayaran->count(),
            'total_dana'    => $pembayaran->sum('jumlah_pembayaran'),
            'dibuat_pada'   => now(),
        ]);

        $this->info('Laporan donasi tahunan berhasil dibuat.');
    }
}
