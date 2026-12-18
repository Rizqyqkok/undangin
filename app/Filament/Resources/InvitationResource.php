<?php

namespace App\Filament\Resources;

use App\Filament\Resources\InvitationResource\Pages;
use App\Models\Invitation;
use Filament\Forms;
use Filament\Infolists;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class InvitationResource extends Resource
{
    protected static ?string $model = Invitation::class;

    protected static ?string $navigationIcon = 'heroicon-o-envelope-open';

    protected static ?string $navigationGroup = 'Pengguna';

    protected static ?string $navigationLabel = 'Undangan';

    public static function canCreate(): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->withoutGlobalScopes([SoftDeletingScope::class]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->searchable()->limit(30),
                Tables\Columns\TextColumn::make('slug')->searchable()->url(fn (Invitation $r) => $r->isLive() ? $r->publicUrl() : null, true)->placeholder('—'),
                Tables\Columns\TextColumn::make('user.email')->searchable()->label('Pemilik'),
                Tables\Columns\TextColumn::make('template.name'),
                Tables\Columns\TextColumn::make('plan.name')->placeholder('—'),
                Tables\Columns\TextColumn::make('status')->badge()->color(fn ($state) => match ($state) {
                    'published' => 'success', 'taken_down' => 'danger', default => 'warning',
                }),
                Tables\Columns\TextColumn::make('active_until')->dateTime('d M Y')->placeholder('—')->sortable(),
                Tables\Columns\TextColumn::make('views_count')->label('Views')->sortable(),
                Tables\Columns\TextColumn::make('created_at')->dateTime('d M Y')->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')->options(['draft' => 'Draf', 'published' => 'Published', 'taken_down' => 'Taken down']),
                Tables\Filters\SelectFilter::make('template')->relationship('template', 'name'),
                Tables\Filters\TrashedFilter::make(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\Action::make('takedown')
                    ->label('Takedown')->icon('heroicon-o-no-symbol')->color('danger')
                    ->visible(fn (Invitation $r) => ! $r->isTakenDown())
                    ->form([Forms\Components\Textarea::make('reason')->label('Alasan')->required()->maxLength(255)])
                    ->action(function (Invitation $r, array $data) {
                        $r->forceFill(['status' => Invitation::STATUS_TAKEN_DOWN, 'takedown_reason' => $data['reason']])->save();
                    }),
                Tables\Actions\Action::make('restore_publish')
                    ->label('Pulihkan')->icon('heroicon-o-arrow-uturn-left')->color('gray')
                    ->visible(fn (Invitation $r) => $r->isTakenDown())
                    ->requiresConfirmation()
                    ->action(fn (Invitation $r) => $r->forceFill(['status' => Invitation::STATUS_DRAFT, 'takedown_reason' => null])->save()),
                Tables\Actions\Action::make('extend')
                    ->label('Perpanjang')->icon('heroicon-o-calendar')
                    ->form([Forms\Components\TextInput::make('days')->numeric()->minValue(1)->default(30)->required()])
                    ->visible(fn (Invitation $r) => $r->plan_id !== null)
                    ->action(function (Invitation $r, array $data) {
                        $base = $r->active_until && $r->active_until->isFuture() ? $r->active_until : now();
                        $r->forceFill(['active_until' => $base->copy()->addDays((int) $data['days'])])->save();
                    }),
            ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist->schema([
            Infolists\Components\Section::make()->columns(3)->schema([
                Infolists\Components\TextEntry::make('title'),
                Infolists\Components\TextEntry::make('slug'),
                Infolists\Components\TextEntry::make('status')->badge(),
                Infolists\Components\TextEntry::make('user.email'),
                Infolists\Components\TextEntry::make('template.name'),
                Infolists\Components\TextEntry::make('plan.name'),
                Infolists\Components\TextEntry::make('active_until')->dateTime(),
                Infolists\Components\TextEntry::make('published_at')->dateTime(),
                Infolists\Components\TextEntry::make('takedown_reason'),
                Infolists\Components\TextEntry::make('views_count'),
                Infolists\Components\TextEntry::make('guests_count')->state(fn (Invitation $r) => $r->guests()->count())->label('Tamu'),
                Infolists\Components\TextEntry::make('wishes_count')->state(fn (Invitation $r) => $r->wishes()->count())->label('Ucapan'),
            ]),
            Infolists\Components\Section::make('Data (JSON)')->collapsed()->schema([
                Infolists\Components\TextEntry::make('data')->hiddenLabel()
                    ->formatStateUsing(fn ($state) => json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES))
                    ->extraAttributes(['class' => 'font-mono text-xs whitespace-pre-wrap']),
            ]),
        ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInvitations::route('/'),
            'view' => Pages\ViewInvitation::route('/{record}'),
        ];
    }
}
