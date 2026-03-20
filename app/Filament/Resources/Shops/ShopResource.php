<?php

namespace App\Filament\Resources\Shops;

use App\Filament\Resources\Shops\Pages;
use App\Models\Shop;
use Filament\Forms;
use Filament\Forms\Components;
use Filament\Resources\Resource;
use Filament\Schemas\Schema; // Important pour v4
use Filament\Tables;
use Filament\Tables\Table;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;

class ShopResource extends Resource
{
    protected static ?string $model = Shop::class;

    // On type correctement pour éviter l'erreur PHP stricte
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        // On définit le formulaire DIRECTEMENT ici (plus de fichiers externes compliqués)
        return $schema->components([
            Components\TextInput::make('name')
                ->required()
                ->label('Nom de la boutique'),

            Components\TextInput::make('domain')
                ->required()
                ->suffix('.myshopify.com')
                ->label('Domaine Shopify'),

            Components\TextInput::make('access_token')
                ->password()
                ->revealable() // petit œil pour voir le token
                ->required()
                ->label('Token Admin (shpat_...)'),

            Components\Select::make('currency')
                ->options([
                    'EUR' => 'Euro',
                    'USD' => 'Dollar',
                    'XOF' => 'CFA',
                ])
                ->default('EUR')
                ->required(),

            Components\Toggle::make('is_active')
                ->label('Active')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        // On définit le tableau DIRECTEMENT ici
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable()
                    ->sortable(),
                
                Tables\Columns\TextColumn::make('domain')
                    ->searchable(),

                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
        ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListShops::route('/'),
            'create' => Pages\CreateShop::route('/create'),
            'edit' => Pages\EditShop::route('/{record}/edit'),
        ];
    }
}