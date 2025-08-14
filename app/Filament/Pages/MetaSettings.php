<?php

namespace App\Filament\Pages;

use App\Enums\SettingKey;
use App\Models\Setting;
use App\Services\CachedSettingService;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class MetaSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-globe-alt';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 100;

    protected static ?string $title = 'Meta Settings';

    protected static ?string $navigationLabel = 'Meta Settings';

    protected static string $view = 'filament.pages.meta-settings';

    public ?array $data = [];

    private CachedSettingService $settingService;

    public function boot(): void
    {
        $this->settingService = app(CachedSettingService::class);
    }

    public function mount(): void
    {
        $this->boot();
        // Handle existing preview image URL
        $previewLink = $this->settingService->getSitePreviewLink();
        $previewFile = '';

        // If it's a full URL starting with our asset path, extract the file path
        if ($previewLink && str_contains($previewLink, 'storage/site-previews/')) {
            $previewFile = str_replace(asset('storage/'), '', $previewLink);
        }

        $this->form->fill([
            'site_title' => $this->settingService->getSiteTitle(),
            'site_description' => $this->settingService->getSiteDescription(),
            'site_keywords' => $this->settingService->getSiteKeywords(),
            'site_preview_link' => $previewFile,
            'slider_subtitle' => $this->settingService->getSliderSubtitle(),
            'slider_title' => $this->settingService->getSliderTitle(),
            'listing_title' => $this->settingService->getListingTitle(),
            'service_title' => $this->settingService->getServiceTitle(),
            'service_description' => $this->settingService->getServiceDescription(),
            'testimonial_title' => $this->settingService->getTestimonialTitle(),
            'testimonial_description' => $this->settingService->getTestimonialDescription(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('SEO & Meta Information')
                    ->description('Configure your website\'s SEO and meta information for better search engine visibility')
                    ->icon('heroicon-m-magnifying-glass')
                    ->schema([
                        TextInput::make('site_title')
                            ->label('Site Title')
                            ->placeholder('Auto Lease Platform - Premium Car Rental & Leasing')
                            ->helperText('This appears in browser tabs and search engine results')
                            ->maxLength(60)
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn ($state, $set) => $set('site_title', $state))
                            ->suffixAction(
                                \Filament\Forms\Components\Actions\Action::make('preview')
                                    ->icon('heroicon-m-eye')
                                    ->tooltip('Preview how this appears in search results')
                            )
                            ->required(),

                        Textarea::make('site_description')
                            ->label('Site Description')
                            ->placeholder('Find the perfect car for lease or rental at competitive prices...')
                            ->helperText('Meta description that appears in search engine results (150-160 characters recommended)')
                            ->rows(3)
                            ->maxLength(160)
                            ->live(onBlur: true)
                            ->required(),

                        TextInput::make('site_keywords')
                            ->label('Site Keywords')
                            ->placeholder('car lease, auto rental, vehicle leasing, car rental')
                            ->helperText('Comma-separated keywords for SEO (optional but helpful)')
                            ->maxLength(255),
                    ])->columns(2),

                Section::make('Social Media Preview Image')
                    ->description('Upload an image that appears when your site is shared on social media')
                    ->icon('heroicon-m-photo')
                    ->schema([
                        FileUpload::make('site_preview_link')
                            ->label('Preview Image')
                            ->image()
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '1200:630', // Facebook/Open Graph optimal ratio
                                '16:9',     // Alternative widescreen
                                '2:1',      // Twitter summary card with large image
                            ])
                            ->imageResizeMode('cover')
                            ->imageCropAspectRatio('1200:630')
                            ->imageResizeTargetWidth('1200')
                            ->imageResizeTargetHeight('630')
                            ->directory('site-previews')
                            ->disk('public')
                            ->visibility('public')
                            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                            ->maxSize(2048) // 2MB max
                            ->helperText('Recommended size: 1200x630px. This image appears when sharing your site on Facebook, Twitter, and other social platforms.')
                            ->columnSpanFull()
                            ->imagePreviewHeight('200')
                            ->loadingIndicatorPosition('center')
                            ->panelLayout('integrated')
                            ->removeUploadedFileButtonPosition('right')
                            ->uploadButtonPosition('left')
                            ->uploadProgressIndicatorPosition('left'),
                    ]),

                Section::make('Homepage Slider')
                    ->description('Configure the main slider content on your homepage')
                    ->icon('heroicon-m-presentation-chart-line')
                    ->schema([
                        TextInput::make('slider_subtitle')
                            ->label('Slider Subtitle')
                            ->placeholder('Over 95,000 classified ads listing')
                            ->helperText('Smaller text that appears above the main slider heading')
                            ->maxLength(100)
                            ->required(),

                        TextInput::make('slider_title')
                            ->label('Slider Main Title')
                            ->placeholder('Find what are you looking for')
                            ->helperText('Main heading text for the homepage slider')
                            ->maxLength(100)
                            ->required(),
                    ])->columns(2),

                Section::make('Page Titles & Headings')
                    ->description('Configure titles and headings for different sections of your website')
                    ->icon('heroicon-m-document-text')
                    ->schema([
                        TextInput::make('listing_title')
                            ->label('Listing Section Title')
                            ->placeholder('Our Premium Vehicle Collection')
                            ->helperText('Main heading for your vehicle listings page')
                            ->maxLength(100)
                            ->required(),

                        TextInput::make('service_title')
                            ->label('Services Section Title')
                            ->placeholder('Our Services')
                            ->helperText('Main heading for your services section')
                            ->maxLength(100)
                            ->required(),

                        Textarea::make('service_description')
                            ->label('Services Section Description')
                            ->placeholder('We provide comprehensive auto leasing and rental services...')
                            ->helperText('Description text that appears under the services title')
                            ->rows(3)
                            ->maxLength(300),

                        TextInput::make('testimonial_title')
                            ->label('Testimonials Section Title')
                            ->placeholder('What Our Customers Say')
                            ->helperText('Main heading for your testimonials section')
                            ->maxLength(100)
                            ->required(),

                        Textarea::make('testimonial_description')
                            ->label('Testimonials Section Description')
                            ->placeholder('Read testimonials from our satisfied customers...')
                            ->helperText('Description text that appears under the testimonials title')
                            ->rows(3)
                            ->maxLength(300),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Meta Settings')
                ->color('primary')
                ->icon('heroicon-m-check')
                ->submit('save'),

            Action::make('preview_seo')
                ->label('Preview SEO')
                ->color('gray')
                ->icon('heroicon-m-eye')
                ->url(fn () => '/')
                ->openUrlInNewTab()
                ->tooltip('Open your website to see how the changes look'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Save each setting individually using the cached service
        $this->settingService->set(SettingKey::SITE_TITLE, $data['site_title']);
        $this->settingService->set(SettingKey::SITE_DESCRIPTION, $data['site_description']);
        $this->settingService->set(SettingKey::SITE_KEYWORDS, $data['site_keywords']);

        // Handle file upload for preview image
        $previewImageUrl = '';
        if (! empty($data['site_preview_link'])) {
            // If it's a file upload, generate the full URL
            if (is_string($data['site_preview_link'])) {
                $previewImageUrl = asset('storage/'.$data['site_preview_link']);
            }
        }
        $this->settingService->set(SettingKey::SITE_PREVIEW_LINK, $previewImageUrl);

        $this->settingService->set(SettingKey::SLIDER_SUBTITLE, $data['slider_subtitle']);
        $this->settingService->set(SettingKey::SLIDER_TITLE, $data['slider_title']);

        $this->settingService->set(SettingKey::LISTING_TITLE, $data['listing_title']);
        $this->settingService->set(SettingKey::SERVICE_TITLE, $data['service_title']);
        $this->settingService->set(SettingKey::SERVICE_DESCRIPTION, $data['service_description']);
        $this->settingService->set(SettingKey::TESTIMONIAL_TITLE, $data['testimonial_title']);
        $this->settingService->set(SettingKey::TESTIMONIAL_DESCRIPTION, $data['testimonial_description']);

        Notification::make()
            ->title('Meta settings saved successfully!')
            ->body('Your SEO and page content settings have been updated. Cache refreshed.')
            ->success()
            ->send();
    }
}
