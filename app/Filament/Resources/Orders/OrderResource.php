<?php

namespace App\Filament\Resources\Orders;

use App\Filament\Resources\Orders\Pages;
use App\Models\Order;
use Filament\Forms;
use Filament\Forms\Components;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use BackedEnum;
use Filament\Actions\ViewAction;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    // Typage strict requis par PHP 8+ et Filament v4
    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationLabel = 'Commandes';
    
    protected static ?string $recordTitleAttribute = 'order_number';

    public static function form(Schema $schema): Schema
    {
        // On utilise ->components() comme dans la doc v4
        return $schema->components([
            Components\TextInput::make('Détails de la commande')
                ->schema([
                    Components\TextInput::make('order_number')
                        ->label('Numéro')
                        ->disabled(),

                    Components\TextInput::make('total_price')
                        ->label('Montant Total')
                        ->suffix('€')
                        ->disabled(),

                    Components\TextInput::make('financial_status')
                        ->label('Statut Paiement')
                        ->disabled(),

                    Components\TextInput::make('fulfillment_status')
                        ->label('Statut Livraison')
                        ->disabled(),

                    Components\DateTimePicker::make('processed_at')
                        ->label('Date de commande')
                        ->disabled(),
                ])->columns(2),

                // SECTION 2: Infos Client (NOUVEAU)
            Components\TextInput::make('Information Client')
                ->schema([
                    Components\TextInput::make('customer_first_name')
                        ->label('Prénom')
                        ->disabled(),
                    
                    Components\TextInput::make('customer_last_name')
                        ->label('Nom')
                        ->disabled(),

                    Components\TextInput::make('customer_email')
                        ->label('Email')
                        ->disabled()
                        ->columnSpanFull(),
                ])->columns(2)
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('order_number')
                    ->label('Réf.')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                Tables\Columns\TextColumn::make('shop.name')
                    ->label('Boutique')
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                // Colonne Client
                Tables\Columns\TextColumn::make('customer_last_name')
                    ->label('Client')
                    ->formatStateUsing(fn ($record) => $record->customer_first_name . ' ' . $record->customer_last_name)
                    ->description(fn ($record) => $record->customer_email)
                    ->searchable(['customer_first_name', 'customer_last_name', 'customer_email'])
                    ->sortable(),

                Tables\Columns\TextColumn::make('financial_status')
                    ->label('Paiement')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'paid' => 'success',
                        'pending' => 'warning',
                        'refunded' => 'danger',
                        'voided' => 'danger',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('fulfillment_status')
                    ->label('Livraison')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'fulfilled' => 'success',
                        'unfulfilled' => 'warning',
                        default => 'gray',
                    }),

                Tables\Columns\TextColumn::make('total_price')
                    ->label('Total')
                    ->money('EUR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('processed_at')
                    ->label('Date')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
            ])
            ->defaultSort('processed_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('financial_status')
                    ->options([
                        'paid' => 'Payé',
                        'pending' => 'En attente',
                        'refunded' => 'Remboursé',
                    ])
                    ->label('Statut Paiement'),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
            // Ajoute 'view' si tu veux utiliser ViewAction
            //'view' => Pages\ViewOrder::route('/{record}'), 
        ];
    }
}