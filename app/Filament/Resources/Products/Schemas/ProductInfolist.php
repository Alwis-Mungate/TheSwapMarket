<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('title')
                            ->columnSpanFull(),
                        TextEntry::make('category.name')
                            ->label('Category'),
                        TextEntry::make('condition'),
                        TextEntry::make('location'),
                        TextEntry::make('user.name')
                            ->label('Seller'),
                        TextEntry::make('description')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),

                Section::make('Pricing & Status')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('price')
                            ->money('ZAR'),
                        IconEntry::make('status')
                            ->icon(fn (string $state): string => match ($state) {
                                'active' => 'heroicon-o-check-circle',
                                'inactive' => 'heroicon-o-x-circle',
                                'sold' => 'heroicon-o-currency-dollar',
                            })
                            ->color(fn (string $state): string => match ($state) {
                                'active' => 'success',
                                'inactive' => 'danger',
                                'sold' => 'warning',
                            }),
                    ]),

                Section::make('Media')
                    ->schema([
                        ImageEntry::make('image')
                            ->disk('public')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ]),

                Section::make('Timeline')
                    ->columns(2)
                    ->schema([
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
