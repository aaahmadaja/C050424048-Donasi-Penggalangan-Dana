<?php

namespace App\Filament\Widgets;

use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class DonasiTahunanChart extends ChartWidget
{
    protected int|string|array $columnSpan = 1;

    public function getHeading(): ?string
    {
        return 'Grafik Donasi Tahunan';
    }

    protected function getData(): array
    {
        $data = DB::table('donasis')
            ->selectRaw('YEAR(created_at) as tahun, SUM(jumlah) as total')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->get();

        $labels = [];
        $totals = [];

        foreach ($data as $row) {
            $labels[] = (string) $row->tahun;
            $totals[] = (float) $row->total;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total Donasi Tahunan',
                    'data' => $totals,
                    'backgroundColor' => '#38BDf8'
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
