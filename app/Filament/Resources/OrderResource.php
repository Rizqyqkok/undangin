<?php

namespace App\Filament\Resources;

use App\Filament\Resources\OrderResource\Pages;
use App\Models\Order;
use App\Services\Payment\OrderActivator;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';

    protected static ?string $navigationGroup = 'Transaksi';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return (string) Order::where('status', Order::STATUS_PENDING)->count() ?: null;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('number')->searchable()->copyable()->fontFamily('mono')->size('xs'),
                Tables\Columns\TextColumn::make('user.email')->searchable()->label('Klien'),
                Tables\Columns\TextColumn::make('invitation.title')->limit(25)->label('Undangan'),
                Tables\Columns\TextColumn::make('plan.name'),
                Tables\Columns\TextColumn::make('total')->money('IDR', locale: 'id')->sortable(),
                Tables\Columns\TextColumn::make('voucher.code')->placeholder('—'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'paid' => 'success', 'pending' => 'warning', 'failed' => 'danger', default => 'gray',
                }),
                Tables\Columns\TextColumn::make('payment_type')->placeholder('—'),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y H:i')->sortable(),
                Tables\Columns\TextColumn::make('paid_at')->dateTime('d M Y H:i')->placeholder('—')->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(Order::STATUSES),
                Tables\Filters\SelectFilter::make('plan')->relationship('plan', 'name'),
                Tables\Filters\Filter::make('created_at')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('from')->label('Dari'),
                        \Filament\Forms\Components\DatePicker::make('until')->label('Sampai'),
                    ])
                    ->query(fn (Builder $q, array $data) => $q
                        ->when($data['from'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '>=', $d))
                        ->when($data['until'] ?? null, fn ($q, $d) => $q->whereDate('created_at', '<=', $d))),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('markPaid')
                    ->label('Tandai lunas')->icon('heroicon-o-check-badge')->color('success')
                    ->requiresConfirmation()
                    ->modalDescription('Gunakan hanya jika pembayaran sudah diverifikasi manual di dashboard Midtrans.')
                    ->visible(fn (Order $r) => ! $r->isPaid())
                    ->action(function (Order $r) {
                        $r->update(['status' => Order::STATUS_PAID, 'paid_at' => now(), 'payment_type' => $r->payment_type ?? 'manual']);
                        app(OrderActivator::class)->activate($r);
                    }),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make()->columns(3)->schema([
                Infolists\Components\TextEntry::make('number'),
                Infolists\Components\TextEntry::make('status')->badge(),
                Infolists\Components\TextEntry::make('payment_type'),
                Infolists\Components\TextEntry::make('user.email'),
                Infolists\Components\TextEntry::make('invitation.title'),
                Infolists\Components\TextEntry::make('plan.name'),
                Infolists\Components\TextEntry::make('subtotal')->money('IDR', locale: 'id'),
                Infolists\Components\TextEntry::make('discount')->money('IDR', locale: 'id'),
                Infolists\Components\TextEntry::make('total')->money('IDR', locale: 'id'),
                Infolists\Components\TextEntry::make('created_at')->dateTime(),
                Infolists\Components\TextEntry::make('paid_at')->dateTime(),
                Infolists\Components\TextEntry::make('activated_at')->dateTime(),
            ]),
            Infolists\Components\Section::make('Notifikasi Midtrans')->schema([
                Infolists\Components\RepeatableEntry::make('payments')->columns(5)->schema([
                    Infolists\Components\TextEntry::make('created_at')->dateTime('d M H:i:s'),
                    Infolists\Components\TextEntry::make('transaction_status')->badge(),
                    Infolists\Components\TextEntry::make('payment_type'),
                    Infolists\Components\IconEntry::make('signature_valid')->boolean(),
                    Infolists\Components\TextEntry::make('result'),
                ]),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListOrders::route('/'),
            'view' => Pages\ViewOrder::route('/{record}'),
        ];
    }
}
