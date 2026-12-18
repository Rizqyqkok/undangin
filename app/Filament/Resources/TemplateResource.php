<?php

namespace App\Filament\Resources;

use App\Filament\Resources\TemplateResource\Pages;
use App\Models\Template;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TemplateResource extends Resource
{
    protected static ?string $model = Template::class;

    protected static ?string $navigationIcon = 'heroicon-o-swatch';

    protected static ?string $navigationGroup = 'Katalog';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\TextInput::make('name')->required()->maxLength(120),
                Forms\Components\TextInput::make('component')
                    ->label('Komponen (folder)')
                    ->helperText('resources/views/components/invitation/{component}/index.blade.php')
                    ->required()->alphaDash()->maxLength(60)->unique(ignoreRecord: true)
                    ->rule(fn () => function ($attr, $value, $fail) {
                        if (! is_file(resource_path("views/components/invitation/{$value}/index.blade.php"))) {
                            $fail('Folder template tidak ditemukan.');
                        }
                    }),
                Forms\Components\TextInput::make('category')->required()->maxLength(40),
                Forms\Components\TextInput::make('sort')->numeric()->default(0),
                Forms\Components\Textarea::make('description')->maxLength(255)->columnSpanFull(),
                Forms\Components\Toggle::make('is_premium')->label('Premium'),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
            ]),
            Forms\Components\Section::make('Schema & data contoh')->collapsed()->schema([
                Forms\Components\Textarea::make('schema')
                    ->rows(16)->required()
                    ->formatStateUsing(fn ($state) => is_array($state) ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $state)
                    ->dehydrateStateUsing(fn ($state) => json_decode($state, true))
                    ->rule('json'),
                Forms\Components\Textarea::make('sample_data')
                    ->rows(16)->required()
                    ->formatStateUsing(fn ($state) => is_array($state) ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) : $state)
                    ->dehydrateStateUsing(fn ($state) => json_decode($state, true))
                    ->rule('json'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('thumb')->label('')->getStateUsing(fn (Template $r) => $r->thumbnailUrl())->height(64),
                Tables\Columns\TextColumn::make('name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('component')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('category')->sortable(),
                Tables\Columns\IconColumn::make('is_premium')->boolean()->label('Premium'),
                Tables\Columns\ToggleColumn::make('is_active')->label('Aktif'),
                Tables\Columns\TextColumn::make('invitations_count')->counts('invitations')->label('Dipakai')->sortable(),
            ])
            ->defaultSort('sort')
            ->filters([
                Tables\Filters\SelectFilter::make('category')->options(fn () => Template::query()->distinct()->pluck('category', 'category')->all()),
                Tables\Filters\TernaryFilter::make('is_premium'),
            ])
            ->actions([
                Tables\Actions\Action::make('preview')->icon('heroicon-o-eye')->url(fn (Template $r) => route('templates.preview', $r), true),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make()->disabled(fn (Template $r) => $r->invitations()->exists()),
            ])
            ->headerActions([
                Tables\Actions\Action::make('sync')->label('Sinkronkan dari folder')->icon('heroicon-o-arrow-path')
                    ->action(function () {
                        $keys = app(\App\Support\TemplateRegistry::class)->sync();
                        \Filament\Notifications\Notification::make()->title('Tersinkron: '.implode(', ', $keys))->success()->send();
                    }),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListTemplates::route('/'),
            'create' => Pages\CreateTemplate::route('/create'),
            'edit' => Pages\EditTemplate::route('/{record}/edit'),
        ];
    }
}
