<?php

namespace App\Filament\Pages;

use App\Models\SeoSetting;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\HtmlString;

/**
 * Site-wide SEO defaults, like Yoast's "Site basics" and "Site representation".
 *
 * @property-read Schema $form
 */
class SeoSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static ?string $navigationLabel = 'SEO Settings';

    protected static ?string $title = 'SEO Settings';

    protected static ?int $navigationSort = 3;

    /** @var array<string, mixed>|null */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->canEditSeo() ?? false;
    }

    public function mount(): void
    {
        $this->form->fill(SeoSetting::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Site basics')->columns(2)->schema([
                    TextInput::make('site_name')->required()->maxLength(80),
                    TextInput::make('title_separator')->required()->maxLength(10)
                        ->helperText('Between the page name and site name in default titles, e.g. "About Us | Pabili Po".'),
                    Textarea::make('default_meta_description')->label('Default meta description')->rows(3)->columnSpanFull()
                        ->helperText('Used by pages that have no meta description of their own.'),
                    FileUpload::make('default_og_image')->label('Default share image')
                        ->image()->disk('public')->directory('seo')->visibility('public')->maxSize(2048)->columnSpanFull()
                        ->helperText('1200 × 630 px. Used when a page has no share image of its own.'),
                ]),

                Section::make('Organization')->description('Tells Google who runs the site (Organization structured data).')->columns(2)->schema([
                    TextInput::make('organization_name')->required(),
                    FileUpload::make('organization_logo')->label('Logo')
                        ->image()->disk('public')->directory('seo')->visibility('public')->maxSize(1024),
                    Textarea::make('organization_description')->rows(2)->columnSpanFull(),
                    TagsInput::make('social_profiles')->label('Social profile URLs')->columnSpanFull()
                        ->placeholder('https://www.facebook.com/…')
                        ->nestedRecursiveRules(['url']),
                ]),

                Section::make('Analytics and verification')->description('Only output on the live site (production).')->columns(2)->schema([
                    TextInput::make('ga4_id')->label('GA4 measurement ID')->placeholder('G-XXXXXXXXXX')
                        ->regex('/^G-[A-Z0-9]+$/'),
                    TextInput::make('gtm_id')->label('Google Tag Manager ID')->placeholder('GTM-XXXXXXX')
                        ->regex('/^GTM-[A-Z0-9]+$/')
                        ->helperText('Use either GA4 or GTM, not both, unless GTM doesn\'t load GA4.'),
                    TextInput::make('google_site_verification')->label('Google Search Console code')
                        ->helperText('Paste the code or the whole <meta> tag. Not needed if you verify by DNS (recommended).'),
                    TextInput::make('bing_site_verification')->label('Bing Webmaster code')
                        ->helperText('Paste the code or the whole <meta> tag.'),
                ]),

                Section::make('robots.txt')->description('Served at /robots.txt on the live site. Staging always blocks all crawlers.')->schema([
                    Textarea::make('robots_txt')->hiddenLabel()->rows(8)
                        ->extraInputAttributes(['class' => 'font-mono'])
                        ->placeholder("User-agent: *\nDisallow: /admin\n\nSitemap: https://pabilipo.ph/sitemap.xml")
                        ->helperText('Leave empty for the default shown. The sitemap line is added automatically.'),
                    TextEntry::make('sitemap_info')->label('XML sitemap')
                        ->state(fn () => new HtmlString(
                            '<a href="/sitemap.xml" target="_blank" class="underline">/sitemap.xml</a> lists every enabled, indexable page. '
                            .'Submit '.e(rtrim((string) config('app.url'), '/').'/sitemap.xml').' in Google Search Console once the site is live.'
                        )),
                ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Save settings')->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        $settings = SeoSetting::current();
        $settings->fill($this->form->getState());
        $settings->save();

        Notification::make()->title('SEO settings saved')->success()->send();
    }
}
