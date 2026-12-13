<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Datos del disco')
                    ->columns(2)
                    ->components([
                        TextInput::make('name')
                            ->label('Álbum')
                            ->required()
                            ->maxLength(255)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug((string) $state)))
                            ->columnSpanFull(),
                        TextInput::make('slug')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true)
                            ->helperText('Se utiliza en la dirección del disco.'),
                        TextInput::make('sku')
                            ->label('Referencia')
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),
                        Select::make('category_id')
                            ->label('Género')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('artist')
                            ->label('Artista')
                            ->required()
                            ->maxLength(150),
                        TextInput::make('record_label')
                            ->label('Sello discográfico')
                            ->maxLength(150),
                        TextInput::make('release_year')
                            ->label('Año de publicación')
                            ->numeric()
                            ->minValue(1887)
                            ->maxValue((int) date('Y') + 1),
                        Select::make('format')
                            ->label('Formato')
                            ->options([
                                'LP' => 'LP',
                                '2LP' => 'Doble LP',
                                'EP' => 'EP',
                                'Single' => 'Single',
                                'Box set' => 'Box set',
                            ])
                            ->required()
                            ->default('LP'),
                        Select::make('condition')
                            ->label('Estado')
                            ->options([
                                'Nuevo' => 'Nuevo',
                                'Usado - Excelente' => 'Usado - Excelente',
                                'Usado - Muy bueno' => 'Usado - Muy bueno',
                                'Usado - Bueno' => 'Usado - Bueno',
                            ])
                            ->required()
                            ->default('Nuevo'),
                        TextInput::make('price')
                            ->label('Precio')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('€'),
                        TextInput::make('compare_price')
                            ->label('Precio anterior')
                            ->numeric()
                            ->minValue(0)
                            ->prefix('€')
                            ->helperText('Precio anterior para mostrar una oferta.'),
                        TextInput::make('stock')
                            ->label('Unidades disponibles')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->default(0),
                        Textarea::make('description')
                            ->label('Descripción')
                            ->required()
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),
                Section::make('Presentación')
                    ->columns(3)
                    ->components([
                        TextInput::make('icon')
                            ->label('Icono')
                            ->required()
                            ->maxLength(16)
                            ->default('💿')
                            ->helperText('Emoji que se muestra en la ficha.'),
                        TextInput::make('cover_image_url')
                            ->label('URL de la portada')
                            ->url()
                            ->maxLength(2048)
                            ->helperText('URL HTTPS de una portada autorizada.'),
                        ColorPicker::make('accent_color')
                            ->required()
                            ->default('#6366f1'),
                        Toggle::make('is_active')
                            ->label('Visible en la tienda')
                            ->default(true),
                        Toggle::make('is_featured')
                            ->label('Destacado en portada'),
                    ]),
            ]);
    }
}
