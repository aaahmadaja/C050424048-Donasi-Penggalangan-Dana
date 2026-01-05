<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanDonasiController;
use App\Exports\LaporanDonasiExport;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/laporan/donasi/pdf', [LaporanDonasiController::class, 'pdf']);
Route::get('/laporan/donasi/excel', fn () => 
    Excel::download(new LaporanDonasiExport, 'laporan-donasi.xlsx')
);