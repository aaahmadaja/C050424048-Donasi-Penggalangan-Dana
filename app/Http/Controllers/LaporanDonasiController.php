<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizeRequest;
use App\Models\Pembayaran;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;


class LaporanDonasiController extends Controller
{
    public function pdf()
    {
        $data = Pembayaran::where('status_pembayaran', 'berhasil')->get();

        return Pdf::loadView('laporan.donasi-pdf', compact('data'))
            ->download('laporan-donasi.pdf');
    }

    protected function success(string $message)
    {
        session()->flash('success', $message);
    }

    protected function error(string $message)
    {
        session()->flash('error', $message);
    }

}
