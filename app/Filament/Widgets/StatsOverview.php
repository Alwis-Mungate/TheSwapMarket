<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        return [
            Stat::make('My Products', Product::where('user_id', auth()->id())->count())
                ->description('Total products listed')
                ->descriptionIcon('heroicon-o-rectangle-stack'),

            Stat::make('My Orders', Order::whereHas(
                'product',
                fn ($q) => $q->where('user_id', auth()->id()),
            )->count())
                ->description('Orders on your products')
                ->descriptionIcon('heroicon-o-shopping-cart'),

            Stat::make('Reviews', Review::whereHas('order.product', fn ($q) => $q->where('user_id', auth()->id()))->count())
                ->description('Reviews on your products')
                ->descriptionIcon('heroicon-o-chat-bubble-left-right'),
        ];
    }
}
