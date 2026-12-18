<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PaymentResource\Pages;
use App\Models\Payment;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PaymentResource extends Resource
{
    protected static ?string $model = Payment::class;

    protected static ?string $navigationIcon = 'heroicon-o-signal';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?string $navigationLabel = 'Log webhook';

    protected static ?int $navigationSort = 2;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y H:i:s')->sortable(),
                Tables\Columns\TextColumn::make('order_number')->searchable()->fontFamily('mono')->size('xs'),
                Tables\Columns\TextColumn::make('transaction_status')->badge(),
                Tables\Columns\TextColumn::make('payment_type'),
                Tables\Columns\TextColumn::make('gross_amount'),
                Tables\Columns\IconColumn::make('signature_valid')->boolean(),
                Tables\Columns\TextColumn::make('result')->badge()->color(fn ($state) => in_array($state, ['paid', 'no_change', 'already_paid', 'pending']) ? 'success' : 'gray'),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([Tables\Filters\SelectFilter::make('transaction_status')->options(fn () => Payment::query()->distinct()->pluck('transaction_status', 'transaction_status')->all())])
            ->actions([Tables\Actions\ViewAction::make()]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\TextEntry::make('order_number'),
            Infolists\Components\TextEntry::make('result'),
            Infolists\Components\TextEntry::make('payload')->columnSpanFull()
                ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES))
                ->extraAttributes(['class' => 'font-mono text-xs whitespace-pre-wrap']),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPayments::route('/'),
            'view' => Pages\ViewPayment::route('/{record}'),
        ];
    }
}
