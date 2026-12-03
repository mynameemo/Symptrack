<?php

namespace App\Filament\Widgets;

use App\Models\Message;
use App\Models\User;
use App\Models\UserData;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class SymptrackStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected ?string $pollingInterval = null;

    protected function getStats(): array
    {
        $now = Carbon::now();

        // Daily counts for the last 14 days, bucketed in PHP so it works on any DB driver.
        $logDates = UserData::query()
            ->where('logged_at', '>=', $now->copy()->subDays(13)->startOfDay())
            ->pluck('logged_at');

        $dailyLogs = collect(range(13, 0))
            ->map(fn (int $daysAgo) => $logDates
                ->filter(fn ($d) => $d && $d->isSameDay($now->copy()->subDays($daysAgo)))
                ->count())
            ->values()
            ->all();

        $logsThisWeek = UserData::where('logged_at', '>=', $now->copy()->subDays(7))->count();
        $logsLastWeek = UserData::whereBetween('logged_at', [$now->copy()->subDays(14), $now->copy()->subDays(7)])->count();
        $weekDelta = $logsThisWeek - $logsLastWeek;

        $avgSeverity = UserData::where('logged_at', '>=', $now->copy()->subDays(30))->avg('severity');

        $newUsers = User::where('created_at', '>=', $now->copy()->subDays(30))->count();

        return [
            Stat::make('Registered users', number_format(User::count()))
                ->description($newUsers . ' joined in the last 30 days')
                ->descriptionIcon(Heroicon::OutlinedUserPlus)
                ->icon(Heroicon::OutlinedUsers)
                ->color('primary'),

            Stat::make('Symptom logs this week', number_format($logsThisWeek))
                ->description(($weekDelta >= 0 ? '+' : '') . $weekDelta . ' vs previous week')
                ->descriptionIcon($weekDelta >= 0 ? Heroicon::ArrowTrendingUp : Heroicon::ArrowTrendingDown)
                ->descriptionColor($weekDelta >= 0 ? 'success' : 'danger')
                ->chart($dailyLogs)
                ->chartColor('primary')
                ->icon(Heroicon::OutlinedClipboardDocumentList),

            Stat::make('Avg. severity (30d)', $avgSeverity ? number_format($avgSeverity, 1) . ' / 10' : '—')
                ->description('Across all logged symptoms')
                ->descriptionIcon(Heroicon::OutlinedHeart)
                ->color($avgSeverity >= 7 ? 'danger' : ($avgSeverity >= 4 ? 'warning' : 'success'))
                ->icon(Heroicon::OutlinedChartBar),

            Stat::make('Messages received', number_format(Message::count()))
                ->description('From the contact form')
                ->descriptionIcon(Heroicon::OutlinedEnvelope)
                ->color('warning')
                ->icon(Heroicon::OutlinedInboxStack),
        ];
    }
}
