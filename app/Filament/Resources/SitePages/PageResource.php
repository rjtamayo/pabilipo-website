<?php

namespace App\Filament\Resources\SitePages;

use App\Filament\Resources\SitePages\Pages\EditPage;
use App\Filament\Resources\SitePages\Pages\ListPages;
use App\Models\Page;
use App\Models\SeoSetting;
use App\Models\User;
use App\Support\PageTemplates;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;

class PageResource extends Resource
{
    protected static ?string $model = Page::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedDocumentText;

    protected static ?string $navigationLabel = 'Pages';

    protected static ?string $slug = 'pages';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'name';

    // Pages come from Blade templates in the code, never from the admin.
    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return self::user()?->canEditSeo() ?? false;
    }

    // Only a page whose template was removed from the code can be deleted.
    public static function canDelete(Model $record): bool
    {
        return (self::user()?->isAdmin() ?? false) && $record->template_missing;
    }

    private static function user(): ?User
    {
        return auth()->user();
    }

    // ---- Form ----------------------------------------------------------------

    public static function form(Schema $schema): Schema
    {
        $isAdmin = fn (): bool => self::user()?->isAdmin() ?? false;

        return $schema->components([
            Tabs::make('Page')->columnSpanFull()->persistTabInQueryString()->tabs([

                Tab::make('Page')->icon(Heroicon::OutlinedDocument)->schema([
                    TextEntry::make('name')->label('Page name')
                        ->helperText('Set by the "Page:" line in the template.'),
                    TextEntry::make('template_file')->label('Template')
                        ->state(fn (Page $record) => 'resources/views/pages/'.str_replace('.', '/', $record->template).'.blade.php')
                        ->fontFamily('mono'),
                    TextEntry::make('template_missing')->label('Template status')
                        ->state(fn (Page $record) => $record->template_missing
                            ? 'Template file not found: the page is not served. Restore the file or delete this page.'
                            : 'Template found')
                        ->color(fn (Page $record) => $record->template_missing ? 'danger' : 'success'),
                    TextInput::make('slug')->label('URL')
                        ->prefix(url('/').'/')
                        ->required()
                        ->disabled(fn (Page $record) => ! $isAdmin() || $record->isHome())
                        ->helperText('Changing the URL of an enabled page adds a 301 redirect from the old URL automatically.')
                        ->unique(ignoreRecord: true)
                        ->dehydrateStateUsing(fn (?string $state) => Page::normaliseSlug($state)),
                    Toggle::make('is_enabled')->label('Enabled (visible on the website)')
                        ->disabled(fn () => ! $isAdmin())
                        ->helperText('Only admins can enable or disable pages.'),
                ]),

                Tab::make('Search result')->icon(Heroicon::OutlinedMagnifyingGlass)->schema([
                    TextEntry::make('serp_preview')->label('Google preview')
                        ->state(fn (Get $get, Page $record) => self::serpPreview($record, $get))
                        ->html(),
                    TextInput::make('seo_title')->label('SEO title')
                        ->maxLength(255)
                        ->live(debounce: 400)
                        ->placeholder(fn (Page $record) => $record->name.' '.SeoSetting::current()->title_separator.' '.SeoSetting::current()->site_name)
                        ->hint(fn (?string $state) => mb_strlen((string) $state).' / 60 characters')
                        ->helperText('Leave empty to use "Page name | Site name".'),
                    Textarea::make('meta_description')->label('Meta description')
                        ->rows(3)
                        ->live(debounce: 400)
                        ->hint(fn (?string $state) => mb_strlen((string) $state).' / 160 characters')
                        ->helperText('Leave empty to use the site default from SEO Settings.'),
                    TextInput::make('focus_keyword')->label('Focus keyword')
                        ->live(debounce: 400)
                        ->helperText('The search phrase this page should rank for, e.g. "pabili app".'),
                    TextEntry::make('seo_checklist')->label('SEO checklist')
                        ->state(fn (Get $get, Page $record) => self::checklist($record, $get))
                        ->html(),
                ]),

                Tab::make('Indexing')->icon(Heroicon::OutlinedGlobeAlt)->schema([
                    TextInput::make('canonical_url')->label('Canonical URL')
                        ->url()
                        ->placeholder(fn (Page $record) => $record->url())
                        ->helperText('Leave empty to use this page\'s own URL (recommended).'),
                    Toggle::make('robots_index')->label('Allow search engines to show this page (index)'),
                    Toggle::make('robots_follow')->label('Allow search engines to follow links on this page (follow)'),
                    Toggle::make('in_sitemap')->label('Include in the XML sitemap')
                        ->helperText('Disabled pages, noindex pages and pages whose canonical URL points elsewhere are always left out of /sitemap.xml.'),
                ]),

                Tab::make('Social sharing')->icon(Heroicon::OutlinedShare)->schema([
                    TextInput::make('og_title')->label('Share title')
                        ->placeholder('Uses the SEO title when empty'),
                    Textarea::make('og_description')->label('Share description')->rows(3)
                        ->placeholder('Uses the meta description when empty'),
                    FileUpload::make('og_image')->label('Share image')
                        ->image()->disk('public')->directory('seo')->visibility('public')
                        ->maxSize(2048)
                        ->helperText('1200 × 630 px, JPG or PNG, under 2 MB. Uses the site default when empty. Shown on Facebook, Messenger, X and LinkedIn.'),
                ]),

                Tab::make('Structured data')->icon(Heroicon::OutlinedCodeBracket)->schema([
                    Select::make('schema_type')->label('Page type')
                        ->options(Page::SCHEMA_TYPES)
                        ->required()
                        ->selectablePlaceholder(false),
                    Textarea::make('schema_extra')->label('Extra JSON-LD (advanced)')
                        ->rows(8)
                        ->extraInputAttributes(['class' => 'font-mono'])
                        ->helperText('Optional. A JSON object or list of objects, added to the page as-is (for example an FAQPage). Organization and WebSite data are added automatically.')
                        ->rules([fn () => function (string $attribute, $value, \Closure $fail) {
                            if (filled($value) && json_decode($value) === null) {
                                $fail('This is not valid JSON.');
                            }
                        }]),
                ]),
            ]),
        ]);
    }

    /** Builds an unsaved copy of the page with what is typed in the form, for previews and checks. */
    private static function draft(Page $record, Get $get): Page
    {
        return (clone $record)->forceFill([
            'seo_title' => $get('seo_title'),
            'meta_description' => $get('meta_description'),
            'focus_keyword' => $get('focus_keyword'),
            'robots_index' => (bool) $get('robots_index'),
            'og_image' => $get('og_image') ? 'set' : null,
        ]);
    }

    private static function serpPreview(Page $record, Get $get): HtmlString
    {
        $page = self::draft($record, $get);
        $url = e(Str::after($page->url(), '://'));
        $title = e(Str::limit($page->metaTitle(), 60));
        $description = e(Str::limit((string) $page->metaDescription(), 160) ?: 'No meta description: Google will pick text from the page.');

        return new HtmlString(<<<HTML
            <div style="max-width:600px;font-family:Arial,sans-serif;padding:14px 16px;border:1px solid rgba(127,127,127,.25);border-radius:12px;background:#fff">
              <div style="font-size:12px;color:#4d5156;margin-bottom:4px">{$url}</div>
              <div style="font-size:20px;line-height:1.3;color:#1a0dab;margin-bottom:4px">{$title}</div>
              <div style="font-size:14px;line-height:1.58;color:#4d5156">{$description}</div>
            </div>
            HTML);
    }

    private static function checklist(Page $record, Get $get): HtmlString
    {
        $items = array_map(
            fn (array $check) => '<li style="margin:2px 0">'.($check['ok'] ? '✅' : '⚠️').' '.e($check['text']).'</li>',
            self::draft($record, $get)->seoChecks()
        );

        return new HtmlString('<ul style="list-style:none;padding:0;margin:0">'.implode('', $items).'</ul>');
    }

    // ---- Table ---------------------------------------------------------------

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('name')
            ->columns([
                TextColumn::make('name')->searchable()->sortable()
                    ->description(fn (Page $record) => $record->template_missing ? 'Template file missing' : null),
                TextColumn::make('slug')->label('URL')
                    ->formatStateUsing(fn (Page $record) => $record->path())
                    ->url(fn (Page $record) => $record->url(), shouldOpenInNewTab: true)
                    ->searchable(),
                ToggleColumn::make('is_enabled')->label('Enabled')
                    ->disabled(fn (Page $record) => ! (self::user()?->isAdmin() ?? false) || $record->template_missing),
                IconColumn::make('seo')->label('SEO')
                    ->state(fn (Page $record) => $record->seoStatus())
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color(fn (string $state) => match ($state) { 'green' => 'success', 'amber' => 'warning', default => 'danger' })
                    ->tooltip(fn (string $state) => match ($state) { 'green' => 'Good', 'amber' => 'Needs work', default => 'Poor' }),
                IconColumn::make('robots_index')->label('Indexable')->boolean(),
                TextColumn::make('template')->fontFamily('mono')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('seo_updated_at')->label('SEO updated')->since()->sortable(),
                TextColumn::make('template_updated_at')->label('Template updated')->since()->sortable()->toggleable(),
            ])
            ->filters([
                TernaryFilter::make('is_enabled')->label('Enabled'),
                TernaryFilter::make('template_missing')->label('Template missing'),
            ])
            ->recordActions([
                Action::make('view')->label('View')->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->url(fn (Page $record) => $record->url(), shouldOpenInNewTab: true),
                EditAction::make()->label('Edit SEO'),
                DeleteAction::make()->visible(fn (Page $record) => self::canDelete($record)),
            ]);
    }

    public static function syncAction(): Action
    {
        return Action::make('sync')
            ->label('Detect new templates')
            ->icon(Heroicon::OutlinedArrowPath)
            ->action(function () {
                $result = PageTemplates::sync();
                $body = sprintf('%d added (disabled), %d updated, %d missing.', count($result['added']), count($result['updated']), count($result['missing']));
                if ($result['warnings']) {
                    $body .= ' '.implode(' ', $result['warnings']);
                }

                \Filament\Notifications\Notification::make()
                    ->title('Templates synced')
                    ->body($body)
                    ->status($result['warnings'] ? 'warning' : 'success')
                    ->send();
            });
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPages::route('/'),
            'edit' => EditPage::route('/{record}/edit'),
        ];
    }
}
