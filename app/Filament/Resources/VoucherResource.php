<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VoucherResource\Pages;
use App\Models\Voucher;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VoucherResource extends Resource
{
    protected static ?string $model = Voucher::class;

    protected static ?string $navigationIcon = 'heroicon-o-ticket';

    protected static ?string $navigationGroup = 'Katalog';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\TextInput::make('code')->required()->maxLength(40)->unique(ignoreRecord: true)->regex('/^[A-Za-z0-9_-]+$/'),
                Forms\Components\Select::make('plan_id')->relationship('plan', 'name')->label('Khusus paket')->placeholder('Semua paket'),
                Forms\Components\Select::make('type')->options(['percent' => 'Persen (%)', 'fixed' => 'Nominal (Rp)'])->required()->live(),
                Forms\Components\TextInput::make('value')->numeric()->required()->minValue(1)
                    ->maxValue(fn (Forms\Get $get) => $get('type') === 'percent' ? 100 : null),
                Forms\Components\TextInput::make('max_discount')->numeric()->label('Maks. potongan (Rp)')->visible(fn (Forms\Get $get) => $get('type') === 'percent'),
                Forms\Components\TextInput::make('max_uses')->numeric()->label('Kuota pemakaian')->placeholder('Tanpa batas'),
                Forms\Components\DateTimePicker::make('starts_at'),
                Forms\Components\DateTimePicker::make('expires_at')->after('starts_at'),
                Forms\Components\Toggle::make('is_active')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')->searchable()->copyable()->weight('bold'),
                Tables\Columns\TextColumn::make('type')->formatStateUsing(fn ($state, Voucher $r) => $state === 'percent' ? $r->value.'%' : 'Rp'.number_format($r->value, 0, ',', '.'))->label('Nilai'),
                Tables\Columns\TextColumn::make('plan.name')->placeholder('Semua'),
                Tables\Columns\TextColumn::make('used_count')->label('Terpakai')->formatStateUsing(fn ($state, Voucher $r) => $state.($r->max_uses ? ' / '.$r->max_uses : '')),
                Tables\Columns\TextColumn::make('expires_at')->dateTime('d M Y')->placeholder('—'),
                Tables\Columns\ToggleColumn::make('is_active'),
            ])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVouchers::route('/'),
            'create' => Pages\CreateVoucher::route('/create'),
            'edit' => Pages\EditVoucher::route('/{record}/edit'),
        ];
    }
}
