<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\LaporanDonasi;
use App\Models\Pembayaran;

class GenerateLaporanBulanan extends Command
{
    protected $signature = 'laporan:bulanan';
    protected $description = 'Generate laporan donasi bulanan';

    public function handle()
    {
        $periode = now()->subMonth()->format('Y-m');

        $pembayaran = Pembayaran::where('status_pembayaran', 'berhasil')
            ->whereMonth('tanggal_pembayaran', now()->subMonth()->month)
            ->whereYear('tanggal_pembayaran', now()->subMonth()->year);

        LaporanDonasi::create([
            'jenis_laporan' => 'bulanan',
            'periode'       => $periode,
            'total_donasi'  => $pembayaran->count(),
            'total_dana'    => $pembayaran->sum('jumlah_pembayaran'),
            'dibuat_pada'   => now(),
        ]);

        $this->info('Laporan donasi bulanan berhasil dibuat.');
    }
}
