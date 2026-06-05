<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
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
                            ->label('Buyer'),
                        TextEntry::make('seller.name')
                            ->label('Seller'),
                        TextEntry::make('product.title')
                            ->label('Product'),
                        TextEntry::make('quantity')
                            ->numeric(),
                        TextEntry::make('total_amount')
                            ->numeric(),
                        TextEntry::make('status')
                            ->badge(),
                        TextEntry::make('address')
                            ->columnSpanFull()
                            ->placeholder('No address'),
                        TextEntry::make('created_at')
                            ->dateTime()
                            ->placeholder('-'),
                        TextEntry::make('updated_at')
                            ->dateTime()
                            ->placeholder('-'),
                    ]),
            ]);
    }
}
