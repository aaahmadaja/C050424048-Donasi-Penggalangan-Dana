<?php

namespace App\Exports;

use App\Models\Pembayaran;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanDonasiExport implements FromCollection, WithHeadings
{
    public function collection()
    {
        return Pembayaran::where('status_pembayaran', 'berhasil')
            ->select(
                'pembayaran_id',
                'id_donasi',
                'metode_pembayaran',
                'jumlah_pembayaran',
                'tanggal_pembayaran'
            )
            ->get();
    }

    public function headings(): array
    {
        return [
            'ID Pembayaran',
            'ID Donasi',
            'Metode',
            'Jumlah',
            'Tanggal',
        ];
    }
}
