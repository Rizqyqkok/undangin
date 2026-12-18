<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PlanResource\Pages;
use App\Models\Plan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PlanResource extends Resource
{
    protected static ?string $model = Plan::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationGroup = 'Katalog';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\TextInput::make('name')->required()->maxLength(60),
                Forms\Components\TextInput::make('slug')->required()->alphaDash()->maxLength(40)->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('tagline')->maxLength(150)->columnSpanFull(),
                Forms\Components\TextInput::make('price')->label('Harga (IDR)')->numeric()->minValue(1000)->required()->prefix('Rp'),
                Forms\Components\TextInput::make('duration_days')->label('Masa aktif (hari)')->numeric()->minValue(1)->required(),
                Forms\Components\TextInput::make('sort')->numeric()->default(0),
                Forms\Components\Toggle::make('is_active')->default(true),
            ]),
            Forms\Components\Section::make('Batas fitur')->columns(3)->schema([
                Forms\Components\TextInput::make('features.max_guests')->label('Maks. tamu')->numeric()->required()->default(300),
                Forms\Components\TextInput::make('features.max_photos')->label('Maks. foto')->numeric()->required()->default(8),
                Forms\Components\Toggle::make('features.music')->label('Musik'),
                Forms\Components\Toggle::make('features.envelope')->label('Amplop digital'),
                Forms\Components\Toggle::make('features.premium_templates')->label('Template premium'),
                Forms\Components\Toggle::make('features.remove_branding')->label('Tanpa branding'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->searchable(),
                Tables\Columns\TextColumn::make('price')->money('IDR', locale: 'id')->sortable(),
                Tables\Columns\TextColumn::make('duration_days')->suffix(' hari'),
                Tables\Columns\TextColumn::make('features.max_guests')->label('Tamu'),
                Tables\Columns\TextColumn::make('features.max_photos')->label('Foto'),
                Tables\Columns\ToggleColumn::make('is_active'),
            ])
            ->defaultSort('sort')
            ->actions([Tables\Actions\EditAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPlans::route('/'),
            'create' => Pages\CreatePlan::route('/create'),
            'edit' => Pages\EditPlan::route('/{record}/edit'),
        ];
    }
}
