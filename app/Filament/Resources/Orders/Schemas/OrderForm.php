<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Enums\OrderStatus;
use Filament\Forms\Components\ToggleButtons;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order Details')
                    ->columnSpanFull()
                    ->columns(2)
                    ->schema([
                        TextEntry::make('buyer.name')
                            ->label('Buyer')
                            ->disabled(),
                        TextEntry::make('seller.name')
                            ->label('Seller')
                            ->disabled(),
                        TextEntry::make('product.title')
                            ->label('Product')
                            ->disabled(),
                        TextEntry::make('quantity')
                            ->numeric()
                            ->disabled(),
                        TextEntry::make('total_amount')
                            ->numeric()
                            ->disabled(),

                        ToggleButtons::make('status')->options(OrderStatus::class)->inline(),

                        TextEntry::make('address')
                            ->columnSpanFull()
                            ->disabled(),
                    ]),

            ]);
    }
}
