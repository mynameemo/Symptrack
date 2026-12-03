<?php

namespace App\Filament\Widgets;

use App\Models\UserData;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class SeverityTrendChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Symptom activity';

    protected ?string $description = 'Logs per day and average severity';

    protected ?string $maxHeight = '280px';

    protected int | string | array $columnSpan = 1;

    public ?string $filter = '90';

    protected function getFilters(): ?array
    {
        return [
            '7' => 'Last 7 days',
            '30' => 'Last 30 days',
            '90' => 'Last 90 days',
        ];
    }

    protected function getData(): array
    {
        $days = (int) ($this->filter ?: 30);
        $start = Carbon::now()->subDays($days - 1)->startOfDay();

        $logs = UserData::query()
            ->where('logged_at', '>=', $start)
            ->get(['logged_at', 'severity'])
            ->groupBy(fn ($row) => $row->logged_at?->toDateString());

        $labels = [];
        $counts = [];
        $severity = [];

        for ($i = 0; $i < $days; $i++) {
            $date = $start->copy()->addDays($i);
            $bucket = $logs->get($date->toDateString(), collect());

            $labels[] = $date->format($days > 30 ? 'M j' : 'D j');
            $counts[] = $bucket->count();
            $severity[] = $bucket->isEmpty() ? null : round($bucket->avg('severity'), 1);
        }

        return [
            'datasets' => [
                [
                    'type' => 'bar',
                    'label' => 'Logs',
                    'data' => $counts,
                    'backgroundColor' => 'rgba(13, 115, 119, 0.75)',
                    'borderRadius' => 6,
                    'yAxisID' => 'y',
                    'order' => 2,
                ],
                [
                    'type' => 'line',
                    'label' => 'Avg. severity',
                    'data' => $severity,
                    'borderColor' => '#c9943a',
                    'backgroundColor' => '#c9943a',
                    'tension' => 0.35,
                    'spanGaps' => true,
                    'pointRadius' => 3,
                    'yAxisID' => 'y1',
                    'order' => 1,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['position' => 'bottom', 'labels' => ['usePointStyle' => true, 'boxWidth' => 8]],
            ],
            'scales' => [
                'x' => ['grid' => ['display' => false]],
                'y' => ['beginAtZero' => true, 'ticks' => ['precision' => 0], 'title' => ['display' => true, 'text' => 'Logs']],
                'y1' => [
                    'position' => 'right',
                    'min' => 0,
                    'max' => 10,
                    'grid' => ['drawOnChartArea' => false],
                    'title' => ['display' => true, 'text' => 'Severity'],
                ],
            ],
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
