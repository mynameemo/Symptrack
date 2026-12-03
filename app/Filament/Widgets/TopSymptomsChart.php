<?php

namespace App\Filament\Widgets;

use App\Models\UserData;
use Filament\Widgets\ChartWidget;

class TopSymptomsChart extends ChartWidget
{
    protected static ?int $sort = 3;

    protected ?string $heading = 'Most logged symptoms';

    protected ?string $description = 'Top 6, all time';

    protected ?string $maxHeight = '280px';

    protected int | string | array $columnSpan = 1;

    protected function getData(): array
    {
        $top = UserData::query()
            ->selectRaw('symptom_name, COUNT(*) as total')
            ->whereNotNull('symptom_name')
            ->groupBy('symptom_name')
            ->orderByDesc('total')
            ->limit(6)
            ->pluck('total', 'symptom_name');

        return [
            'datasets' => [
                [
                    'data' => $top->values()->all(),
                    'backgroundColor' => ['#0d7377', '#14a0a5', '#c9943a', '#1a1f2e', '#6fc3c6', '#e2bd7a'],
                    'borderWidth' => 0,
                    'hoverOffset' => 6,
                ],
            ],
            'labels' => $top->keys()->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '62%',
            'plugins' => [
                'legend' => ['position' => 'bottom', 'labels' => ['usePointStyle' => true, 'boxWidth' => 8]],
            ],
            'scales' => [
                'x' => ['display' => false],
                'y' => ['display' => false],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }
}
