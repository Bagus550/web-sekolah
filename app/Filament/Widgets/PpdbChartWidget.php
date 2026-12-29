<?php

namespace App\Filament\Widgets;

use App\Models\PpdbRegistration;
use Filament\Widgets\ChartWidget;

class PpdbChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Pendaftar per Program';
    protected static ?int $sort = 2;
    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $reguler = PpdbRegistration::where('program_choice', 'reguler')->count();
        $fullDay = PpdbRegistration::where('program_choice', 'full_day')->count();
        $pesantren = PpdbRegistration::where('program_choice', 'pesantren')->count();

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Calon Siswa',
                    'data' => [$reguler, $fullDay, $pesantren],
                    'backgroundColor' => [
                        '#059669', // Emerald
                        '#d97706', // Amber
                        '#0284c7', // Sky Blue
                    ],
                ],
            ],
            'labels' => ['Reguler', 'Full Day School', 'Pesantren Mitra'],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
