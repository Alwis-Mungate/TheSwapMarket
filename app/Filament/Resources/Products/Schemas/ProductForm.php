<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Basic Information')
                    ->description('Provide the core details about this product.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->columnSpanFull(),
                        Select::make('category_id')
                            ->relationship('category', 'name')
                            ->required(),
                        Select::make('condition')
                            ->required()
                            ->options([
                                'new' => 'New',
                                'like_new' => 'Like New',
                                'good' => 'Good',
                                'fair' => 'Fair',
                                'poor' => 'Poor',
                            ]),
                        Select::make('location')
                            ->required()
                            ->searchable()
                            ->options([
                                'Gauteng' => [
                                    'johannesburg' => 'Johannesburg',
                                    'pretoria' => 'Pretoria',
                                    'soweto' => 'Soweto',
                                    'vereeniging' => 'Vereeniging',
                                    'vanderbijlpark' => 'Vanderbijlpark',
                                    'springs' => 'Springs',
                                    'boksburg' => 'Boksburg',
                                    'benoni' => 'Benoni',
                                    'kempton_park' => 'Kempton Park',
                                    'alberton' => 'Alberton',
                                    'germiston' => 'Germiston',
                                    'brakpan' => 'Brakpan',
                                    'randburg' => 'Randburg',
                                    'roodepoort' => 'Roodepoort',
                                    'midrand' => 'Midrand',
                                    'centurion' => 'Centurion',
                                    'carletonville' => 'Carletonville',
                                ],
                                'Western Cape' => [
                                    'cape_town' => 'Cape Town',
                                    'stellenbosch' => 'Stellenbosch',
                                    'paarl' => 'Paarl',
                                    'worcester' => 'Worcester',
                                    'george' => 'George',
                                    'mossel_bay' => 'Mossel Bay',
                                    'knysna' => 'Knysna',
                                    'hermanus' => 'Hermanus',
                                    'oudtshoorn' => 'Oudtshoorn',
                                    'beaufort_west' => 'Beaufort West',
                                    'saldanha' => 'Saldanha',
                                    'vredenburg' => 'Vredenburg',
                                    'ceres' => 'Ceres',
                                    'caledon' => 'Caledon',
                                    'swellendam' => 'Swellendam',
                                    'robertson' => 'Robertson',
                                    'malmesbury' => 'Malmesbury',
                                ],
                                'Eastern Cape' => [
                                    'gqeberha' => 'Gqeberha (Port Elizabeth)',
                                    'east_london' => 'East London',
                                    'makhanda' => 'Makhanda (Grahamstown)',
                                    'bhisho' => 'Bhisho',
                                    'queenstown' => 'Queenstown (Komani)',
                                    'king_williams_town' => 'King William\'s Town (Qonce)',
                                    'mthatha' => 'Mthatha (Umtata)',
                                    'kariega' => 'Kariega (Uitenhage)',
                                    'jeffreys_bay' => 'Jeffreys Bay',
                                    'port_alfred' => 'Port Alfred',
                                    'port_st_johns' => 'Port St Johns',
                                    'butterworth' => 'Butterworth',
                                    'aliwal_north' => 'Aliwal North',
                                    'cradock' => 'Cradock',
                                    'graaff_reinet' => 'Graaff-Reinet',
                                ],
                                'KwaZulu-Natal' => [
                                    'durban' => 'Durban (eThekwini)',
                                    'pietermaritzburg' => 'Pietermaritzburg',
                                    'richards_bay' => 'Richards Bay',
                                    'newcastle' => 'Newcastle',
                                    'ladysmith' => 'Ladysmith',
                                    'margate' => 'Margate',
                                    'port_shepstone' => 'Port Shepstone',
                                    'empangeni' => 'Empangeni',
                                    'vryheid' => 'Vryheid',
                                    'estcourt' => 'Estcourt',
                                    'kokstad' => 'Kokstad',
                                    'scottburgh' => 'Scottburgh',
                                    'ballito' => 'Ballito',
                                    'umhlanga' => 'Umhlanga',
                                ],
                                'Mpumalanga' => [
                                    'mbombela' => 'Mbombela (Nelspruit)',
                                    'emalahleni' => 'eMalahleni (Witbank)',
                                    'middelburg' => 'Middelburg',
                                    'secunda' => 'Secunda',
                                    'sabie' => 'Sabie',
                                    'graskop' => 'Graskop',
                                    'barberton' => 'Barberton',
                                    'lydenburg' => 'Lydenburg',
                                    'white_river' => 'White River',
                                    'hazyview' => 'Hazyview',
                                    'ermelo' => 'Ermelo',
                                    'piet_Retief' => 'Piet Retief',
                                    'standerton' => 'Standerton',
                                    'malalane' => 'Malalane',
                                ],
                                'Limpopo' => [
                                    'polokwane' => 'Polokwane (Pietersburg)',
                                    'tzaneen' => 'Tzaneen',
                                    'thohoyandou' => 'Thohoyandou',
                                    'musina' => 'Musina',
                                    'mokopane' => 'Mokopane (Potgietersrus)',
                                    'lephalale' => 'Lephalale (Ellisras)',
                                    'bela_bela' => 'Bela-Bela (Warmbaths)',
                                    'modimolle' => 'Modimolle (Nylstroom)',
                                    'louis_trichardt' => 'Louis Trichardt (Makhado)',
                                    'burgersfort' => 'Burgersfort',
                                    'phalaborwa' => 'Phalaborwa',
                                ],
                                'North West' => [
                                    'mahikeng' => 'Mahikeng (Mafikeng)',
                                    'rustenburg' => 'Rustenburg',
                                    'potchefstroom' => 'Potchefstroom',
                                    'klerksdorp' => 'Klerksdorp',
                                    'brits' => 'Brits',
                                    'lichtenburg' => 'Lichtenburg',
                                    'vryburg' => 'Vryburg',
                                    'wolmaransstad' => 'Wolmaransstad',
                                    'zeerust' => 'Zeerust',
                                    'stilfontein' => 'Stilfontein',
                                    'hartbeespoort' => 'Hartbeespoort',
                                ],
                                'Free State' => [
                                    'bloemfontein' => 'Bloemfontein (Mangaung)',
                                    'welkom' => 'Welkom',
                                    'kroonstad' => 'Kroonstad',
                                    'bethlehem' => 'Bethlehem',
                                    'sasolburg' => 'Sasolburg',
                                    'phuthaditjhaba' => 'Phuthaditjhaba',
                                    'virginia' => 'Virginia',
                                    'odendaalsrus' => 'Odendaalsrus',
                                    'harrismith' => 'Harrismith',
                                    'bothaville' => 'Bothaville',
                                    'parys' => 'Parys',
                                    'frankfort' => 'Frankfort',
                                    'ficksburg' => 'Ficksburg',
                                    'ladybrand' => 'Ladybrand',
                                    'zastron' => 'Zastron',
                                ],
                                'Northern Cape' => [
                                    'kimberley' => 'Kimberley',
                                    'upington' => 'Upington',
                                    'springbok' => 'Springbok',
                                    'kuruman' => 'Kuruman',
                                    'colesberg' => 'Colesberg',
                                    'de_aar' => 'De Aar',
                                    'calvinia' => 'Calvinia',
                                    'carnarvon' => 'Carnarvon',
                                    'prieska' => 'Prieska',
                                    'kathu' => 'Kathu',
                                    'postmasburg' => 'Postmasburg',
                                    'aggeneyseys' => 'Aggeneys',
                                    'sutherland' => 'Sutherland',
                                ],
                            ]),
                        Textarea::make('description')
                            ->columnSpanFull(),

                    ]),

                Section::make('Pricing & Status And Image')
                    ->columns(2)
                    ->schema([
                        TextInput::make('price')
                            ->required()
                            ->numeric()
                            ->prefix('ZAR'),
                        Select::make('status')
                            ->required()
                            ->default('active')
                            ->options([
                                'active' => 'Active',
                                'inactive' => 'Inactive',
                                'sold' => 'Sold',
                            ]),
                        FileUpload::make('image')
                            ->disk('public')
                            ->image()
                            ->columnSpanFull(),
                    ]),

            ]);
    }
}
