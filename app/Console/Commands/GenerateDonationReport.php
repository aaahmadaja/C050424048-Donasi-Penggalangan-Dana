<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Donasi;
use Illuminate\Support\Facades\Storage;

class GenerateDonationReport extends Command
{
    protected $signature = 'report:donasi {--type=monthly}';
    protected $description = 'Generate laporan donasi bulanan atau tahunan';

    public function handle()
    {
        $type = $this->option('type');
        $now = now();

        if ($type === 'monthly') {
            $donations = Donasi::whereYear('tanggal_donasi', $now->year)
                            ->whereMonth('tanggal_donasi', $now->month)
                            ->get();
            $filename = "laporan_donasi_bulanan_{$now->format('Y_m')}.csv";
        } elseif ($type === 'yearly') {
            $donations = Donasi::whereYear('tanggal_donasi', $now->year)->get();
            $filename = "laporan_donasi_tahunan_{$now->year}.csv";
        } else {
            $this->error("Option type harus 'monthly' atau 'yearly'");
            return 1;
        }

        $csv = "ID Donasi,Kampanye,Donatur,Tanggal,Jumlah,Pesan\n";
        foreach ($donations as $d) {
            $csv .= "{$d->id_donasi},{$d->kampanye->judul_kampanye},{$d->donatur->nama_donatur},{$d->tanggal_donasi},{$d->jumlah},{$d->pesan}\n";
        }

        Storage::put("reports/{$filename}", $csv);

        $this->info("Laporan {$type} berhasil dibuat: {$filename}");
        return 0;
    }
}
