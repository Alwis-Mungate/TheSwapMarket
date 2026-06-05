<?php

namespace App\Filament\SuperAdmin\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('Total Users', User::count())
                ->description('Registered accounts')
                ->descriptionIcon('heroicon-o-users'),

            Stat::make('Total Products', Product::count())
                ->description('Listed items')
                ->descriptionIcon('heroicon-o-rectangle-stack'),

            Stat::make('Total Orders', Order::count())
                ->description('All orders placed')
                ->descriptionIcon('heroicon-o-truck'),

            Stat::make('Revenue', '$'.number_format(Order::whereIn('status', ['completed', 'approved'])->sum('total_amount'), 2))
                ->description('Completed & approved orders')
                ->descriptionIcon('heroicon-o-currency-dollar'),

            Stat::make('Avg Rating', Review::avg('rating') ? number_format(Review::avg('rating'), 1).' / 5' : 'N/A')
                ->description('Across all reviews')
                ->descriptionIcon('heroicon-o-star'),
        ];
    }
}
