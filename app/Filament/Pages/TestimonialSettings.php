<?php

namespace App\Filament\Pages;

use App\Enums\SettingKey;
use App\Services\CachedSettingService;
use Filament\Actions\Action;
use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class TestimonialSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-chat-bubble-left-ellipsis';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 103;

    protected static ?string $title = 'Testimonial Settings';

    protected static ?string $navigationLabel = 'Testimonials';

    protected static string $view = 'filament.pages.testimonial-settings';

    public ?array $data = [];

    private CachedSettingService $settingService;

    public function boot(): void
    {
        $this->settingService = app(CachedSettingService::class);
    }

    public function mount(): void
    {
        $this->boot();
        $testimonials = $this->settingService->getTestimonials();

        // Process testimonials to handle existing image URLs
        $processedTestimonials = [];
        foreach ($testimonials as $testimonial) {
            $processedTestimonial = [
                'comment' => $testimonial['comment'] ?? '',
                'customer_name' => $testimonial['customer_name'] ?? '',
                'customer_description' => $testimonial['customer_description'] ?? '',
                'customer_avatar' => '',
            ];

            // Handle existing avatar URLs - extract file path for the file upload component
            if (! empty($testimonial['customer_avatar'])) {
                $avatarUrl = $testimonial['customer_avatar'];
                if (str_contains($avatarUrl, 'storage/testimonials/avatars/')) {
                    $processedTestimonial['customer_avatar'] = str_replace(asset('storage/'), '', $avatarUrl);
                }
            }

            $processedTestimonials[] = $processedTestimonial;
        }

        $this->form->fill([
            'testimonial_title' => $this->settingService->getTestimonialTitle(),
            'testimonial_description' => $this->settingService->getTestimonialDescription(),
            'testimonials' => $processedTestimonials,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Testimonial Section Settings')
                    ->description('Configure the main testimonial section heading and description')
                    ->icon('heroicon-m-megaphone')
                    ->schema([
                        TextInput::make('testimonial_title')
                            ->label('Section Title')
                            ->placeholder('What Our Customers Say')
                            ->helperText('Main heading for the testimonials section')
                            ->maxLength(100)
                            ->required(),

                        Textarea::make('testimonial_description')
                            ->label('Section Description')
                            ->placeholder('Read testimonials from our satisfied customers...')
                            ->helperText('Description text that appears under the testimonials title')
                            ->rows(3)
                            ->maxLength(300),
                    ])->columns(2),

                Section::make('Customer Testimonials')
                    ->description('Add and manage customer testimonials with photos and details')
                    ->icon('heroicon-m-star')
                    ->schema([
                        Repeater::make('testimonials')
                            ->label('Testimonials')
                            ->schema([
                                Textarea::make('comment')
                                    ->label('Testimonial Comment')
                                    ->placeholder('My experience with auto sales services has exceeded expectations...')
                                    ->helperText('The customer\'s testimonial text')
                                    ->rows(3)
                                    ->maxLength(500)
                                    ->required()
                                    ->columnSpanFull(),

                                TextInput::make('customer_name')
                                    ->label('Customer Name')
                                    ->placeholder('Arlene McCoy')
                                    ->helperText('Full name of the customer')
                                    ->maxLength(100)
                                    ->required()
                                    ->columnSpan(1),

                                TextInput::make('customer_description')
                                    ->label('Customer Description')
                                    ->placeholder('Happy Customer')
                                    ->helperText('Brief description or title')
                                    ->maxLength(100)
                                    ->columnSpan(1),

                                FileUpload::make('customer_avatar')
                                    ->label('Customer Photo')
                                    ->image()
                                    ->imageEditor()
                                    ->imageEditorAspectRatios([
                                        '1:1', // Square aspect ratio for avatars
                                    ])
                                    ->imageResizeMode('cover')
                                    ->imageCropAspectRatio('1:1')
                                    ->imageResizeTargetWidth('200')
                                    ->imageResizeTargetHeight('200')
                                    ->directory('testimonials/avatars')
                                    ->disk('public')
                                    ->visibility('public')
                                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                                    ->maxSize(1024) // 1MB max
                                    ->helperText('Square image recommended (200x200px)')
                                    ->imagePreviewHeight('60')
                                    ->panelLayout('compact')
                                    ->removeUploadedFileButtonPosition('right')
                                    ->uploadButtonPosition('left')
                                    ->uploadProgressIndicatorPosition('left')
                                    ->columnSpan(1),
                            ])
                            ->columns(3)
                            ->collapsible()
                            ->collapsed(false)
                            ->itemLabel(fn (array $state): ?string => $state['customer_name'] ?? 'New Testimonial')
                            ->addActionLabel('Add New Testimonial')
                            ->reorderableWithButtons()
                            ->cloneable()
                            ->deleteAction(
                                fn (FormAction $action) => $action->requiresConfirmation()
                            )
                            ->minItems(1)
                            ->maxItems(10)
                            ->defaultItems(1)
                            ->grid(1)
                            ->columnSpanFull(),
                    ]),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Testimonial Settings')
                ->color('primary')
                ->icon('heroicon-m-check')
                ->submit('save'),

            Action::make('preview')
                ->label('Preview Section')
                ->color('gray')
                ->icon('heroicon-m-eye')
                ->url(fn () => '/#testimonials')
                ->openUrlInNewTab()
                ->tooltip('Preview how testimonials look on your website'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Process testimonial data and handle image uploads
        $testimonials = [];
        foreach ($data['testimonials'] as $testimonial) {
            $processedTestimonial = [
                'comment' => $testimonial['comment'],
                'customer_name' => $testimonial['customer_name'],
                'customer_description' => $testimonial['customer_description'] ?? '',
                'customer_avatar' => '',
            ];

            // Handle avatar image upload
            if (! empty($testimonial['customer_avatar'])) {
                if (is_string($testimonial['customer_avatar'])) {
                    $processedTestimonial['customer_avatar'] = asset('storage/'.$testimonial['customer_avatar']);
                }
            }

            $testimonials[] = $processedTestimonial;
        }

        // Save settings using the cached service
        $this->settingService->set(SettingKey::TESTIMONIAL_TITLE, $data['testimonial_title']);
        $this->settingService->set(SettingKey::TESTIMONIAL_DESCRIPTION, $data['testimonial_description']);
        $this->settingService->set(SettingKey::TESTIMONIALS, $testimonials);

        Notification::make()
            ->title('Testimonial settings saved successfully!')
            ->body('Your testimonial section and customer testimonials have been updated. Cache refreshed.')
            ->success()
            ->send();
    }
}
