<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use App\Models\Pembayaran;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class DonasiBulananChart extends ChartWidget
{
    protected int|string|array $columnSpan = 1;

    public function getHeading(): ?string
    {
        return 'Grafik Donasi Bulanan';
    }

    protected function getFilters(): ?array
    {
        return [
            '2025' => 'Tahun 2025',
            '2026' => 'Tahun 2026',
        ];
    }

    protected function getData(): array
    {

        $data = DB::table('donasis')
            ->selectRaw('MONTH(created_at) as bulan, SUM(jumlah) as total')
            ->groupBy('bulan')
            ->orderBy('bulan')
            ->get();

        $labels = [];
        $totals = [];

        foreach ($data as $row) {
            $labels[] = 'bulan' . $row->bulan;
            $totals[] = $row->total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Donasi Bulanan',
                    'data' => $totals,
                    'borderColor' => '#22c55e',
                    'backgroundColor' => 'rgba(34,197,94,0.2',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie'; // bisa: line, bar, pie
    }
}
