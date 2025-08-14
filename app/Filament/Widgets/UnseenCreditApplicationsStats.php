<?php

namespace App\Filament\Widgets;

use App\Models\CreditApplication;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class UnseenCreditApplicationsStats extends BaseWidget
{
    protected function getStats(): array
    {
        $totalApplications = CreditApplication::count();
        $unseenApplications = CreditApplication::where('is_seen', false)->count();
        $seenApplications = CreditApplication::where('is_seen', true)->count();
        $recentApplications = CreditApplication::where('created_at', '>=', now()->subDays(7))->count();

        return [
            Stat::make('Unseen Applications', $unseenApplications)
                ->description('Applications not yet reviewed')
                ->descriptionIcon('heroicon-m-eye-slash')
                ->color('danger')
                ->url(route('filament.admin.resources.credit-applications.index', ['tableFilters[is_seen][value]' => '0'])),

            Stat::make('Total Applications', $totalApplications)
                ->description('All credit applications')
                ->descriptionIcon('heroicon-m-document-text')
                ->color('primary')
                ->url(route('filament.admin.resources.credit-applications.index')),

            Stat::make('Seen Applications', $seenApplications)
                ->description('Applications already reviewed')
                ->descriptionIcon('heroicon-m-eye')
                ->color('success')
                ->url(route('filament.admin.resources.credit-applications.index', ['tableFilters[is_seen][value]' => '1'])),

            Stat::make('Recent Applications (7 days)', $recentApplications)
                ->description('Applications submitted this week')
                ->descriptionIcon('heroicon-m-clock')
                ->color('info'),
        ];
    }
}
