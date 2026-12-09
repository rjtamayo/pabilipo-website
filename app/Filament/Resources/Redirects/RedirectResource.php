<?php

namespace App\Filament\Resources\Redirects;

use App\Filament\Resources\Redirects\Pages\CreateRedirect;
use App\Filament\Resources\Redirects\Pages\EditRedirect;
use App\Filament\Resources\Redirects\Pages\ListRedirects;
use App\Models\Redirect;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class RedirectResource extends Resource
{
    protected static ?string $model = Redirect::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedArrowUturnRight;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'from_path';

    public static function canViewAny(): bool
    {
        return self::user()?->canEditSeo() ?? false;
    }

    public static function canCreate(): bool
    {
        return self::canViewAny();
    }

    public static function canEdit(Model $record): bool
    {
        return self::canViewAny();
    }

    public static function canDelete(Model $record): bool
    {
        return self::canViewAny();
    }

    private static function user(): ?User
    {
        return auth()->user();
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columnSpanFull()->columns(2)->schema([
                TextInput::make('from_path')->label('Old URL')
                    ->required()
                    ->placeholder('/about-us/')
                    ->helperText('A path or a full pabilipo.ph URL. Case, trailing slash and ?query are ignored.')
                    ->rules([fn (?Redirect $record) => function (string $attribute, $value, \Closure $fail) use ($record) {
                        $exists = Redirect::query()
                            ->where('from_path', Redirect::normalisePath($value))
                            ->when($record, fn ($query) => $query->whereKeyNot($record->getKey()))
                            ->exists();
                        if ($exists) {
                            $fail('There is already a redirect for this URL.');
                        }
                    }]),
                Select::make('status_code')->label('Type')
                    ->options([
                        301 => '301 Moved permanently (passes rankings)',
                        302 => '302 Temporary',
                        410 => '410 Gone (deleted on purpose)',
                    ])
                    ->default(301)
                    ->required()
                    ->selectablePlaceholder(false)
                    ->live(),
                TextInput::make('to_url')->label('New URL')
                    ->placeholder('/ or /contact or https://…')
                    ->required(fn (Get $get) => (int) $get('status_code') !== 410)
                    ->hidden(fn (Get $get) => (int) $get('status_code') === 410)
                    ->rules([fn (Get $get) => function (string $attribute, $value, \Closure $fail) use ($get) {
                        if (filled($value) && Redirect::normalisePath($value) === Redirect::normalisePath($get('from_path'))
                            && ! str_contains((string) $value, '://')) {
                            $fail('The new URL is the same as the old one: this would loop.');
                        }
                    }]),
                Toggle::make('is_enabled')->label('Active')->default(true),
                TextInput::make('note')->columnSpanFull()->placeholder('Why this redirect exists (optional)'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('from_path')
            ->columns([
                TextColumn::make('from_path')->label('Old URL')->searchable()->sortable()->fontFamily('mono'),
                TextColumn::make('to_url')->label('New URL')->searchable()->placeholder('—')->fontFamily('mono'),
                TextColumn::make('status_code')->label('Type')->badge()
                    ->color(fn (int $state) => match ($state) { 301 => 'success', 302 => 'warning', default => 'gray' }),
                ToggleColumn::make('is_enabled')->label('Active'),
                TextColumn::make('hits')->numeric()->sortable(),
                TextColumn::make('last_hit_at')->label('Last used')->since()->sortable()->placeholder('Never'),
                TextColumn::make('note')->limit(40)->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status_code')->label('Type')->options([301 => '301', 302 => '302', 410 => '410']),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRedirects::route('/'),
            'create' => CreateRedirect::route('/create'),
            'edit' => EditRedirect::route('/{record}/edit'),
        ];
    }
}
