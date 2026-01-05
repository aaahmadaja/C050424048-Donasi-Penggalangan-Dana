<?php

namespace App\Filament\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use App\Models\Donatur;
use App\Models\Donasi;
use App\Models\Pembayaran;

class DonasiStats extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 1;

    public static function canView() : bool
    {
        return auth()->user()->isAdmin() || auth()->user()->isOwner();
    }

    protected function getStats(): array
    {
        return [
            Stat::make(
                'Total Donasi',
                'Rp' . number_format(
                    Donasi::sum('jumlah'),
                    0,
                    ',',
                    '.'
                )
            )
            ->description('Akumulasi Donasi Terkumpul')
            ->icon('heroicon-o-banknotes')
            ->color('success')
            ->extraAttributes([
                'class' => 'bg-gray-900'
            ]),

            Stat::make(
                'Total Pembayaran Masuk',
                'Rp' . number_format(Pembayaran::where('status_pembayaran', 'berhasil')
                    ->sum('jumlah_pembayaran')),
                    0,
                    '.',
                    ','
            )
            ->description('Akumulasi pembayaran berhasil')
            ->icon('heroicon-o-banknotes')
            ->color('success'),

            Stat::make(
                'Transaksi Berhasil',
                Pembayaran::where('status_pembayaran', 'berhasil')->count()
            )
            ->description('Jumlah transaksi berhasil')
            ->icon('heroicon-o-check-circle')
            ->color('warning'),

            Stat::make(
                'Transaksi Pending',
                Pembayaran::where('status_pembayaran', 'pending')->count()
            )
            ->description('Jumlah transaksi tertunda')
            ->icon('heroicon-o-clock')
            ->color('warning'),

            Stat::make(
                'Transaksi Gagal',
                Pembayaran::where('status_pembayaran', 'gagal')->count()
            )
            ->description('Jumlah transaksi gagal')
            ->icon('heroicon-o-x-circle')
            ->color('warning'),

            Stat::make(
                'Jumlah Donatur',
                Donatur::count()
            )
            ->description('Donatur Terdaftar')
            ->icon('heroicon-o-user')
            ->color('warning'),
        ];
    }
}

