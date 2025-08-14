<?php

namespace App\Filament\Pages;

use App\Enums\SettingKey;
use App\Models\Page as PageModel;
use App\Services\CachedSettingService;
use Filament\Actions\Action;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class FooterSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-list-bullet';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Footer Menu';

    protected static ?int $navigationSort = 6;

    protected static string $view = 'filament.pages.footer-settings';

    public ?array $data = [];

    private CachedSettingService $settingService;

    public function boot(): void
    {
        $this->settingService = app(CachedSettingService::class);
    }

    public function mount(): void
    {
        $this->boot();
        $footerMenu = $this->settingService->getFooterMenu();

        // Transform the data to match the form structure
        $formData = [
            'footer_menu' => [
                'about' => [
                    [
                        'title' => $footerMenu['about']['title'] ?? 'About 021 Auto Leasing',
                        'links' => array_map(function($link) {
                            return [
                                'text' => $link['text'],
                                'type' => $link['type'],
                                'url' => $link['type'] === 'custom' ? $link['url'] : '',
                                'page_id' => $link['type'] === 'page' ? ($link['page_id'] ?? null) : null,
                            ];
                        }, $footerMenu['about']['links'] ?? [])
                    ]
                ],
                'services' => [
                    [
                        'title' => $footerMenu['services']['title'] ?? 'Services',
                        'links' => array_map(function($link) {
                            return [
                                'text' => $link['text'],
                                'type' => $link['type'],
                                'url' => $link['type'] === 'custom' ? $link['url'] : '',
                                'page_id' => $link['type'] === 'page' ? ($link['page_id'] ?? null) : null,
                            ];
                        }, $footerMenu['services']['links'] ?? [])
                    ]
                ],
                'support' => [
                    [
                        'title' => $footerMenu['support']['title'] ?? 'Support',
                        'links' => array_map(function($link) {
                            return [
                                'text' => $link['text'],
                                'type' => $link['type'],
                                'url' => $link['type'] === 'custom' ? $link['url'] : '',
                                'page_id' => $link['type'] === 'page' ? ($link['page_id'] ?? null) : null,
                            ];
                        }, $footerMenu['support']['links'] ?? [])
                    ]
                ]
            ]
        ];

        $this->form->fill($formData);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Footer Menu Management')
                    ->description('Configure the footer menu sections and their links. You can link to pages or use custom URLs.')
                    ->schema([
                        Forms\Components\Repeater::make('footer_menu.about')
                            ->label('About Section')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Section Title')
                                    ->required()
                                    ->default('About 021 Auto Leasing'),
                                Forms\Components\Repeater::make('links')
                                    ->label('Links')
                                    ->schema([
                                        Forms\Components\TextInput::make('text')
                                            ->label('Link Text')
                                            ->required(),
                                        Forms\Components\Select::make('type')
                                            ->label('Link Type')
                                            ->options([
                                                'custom' => 'Custom URL',
                                                'page' => 'Page from Pages Module',
                                            ])
                                            ->reactive()
                                            ->required(),
                                        Forms\Components\TextInput::make('url')
                                            ->label('Custom URL')
                                            ->visible(fn ($get) => $get('type') === 'custom')
                                            ->placeholder('https://example.com or /about-us'),
                                        Forms\Components\Select::make('page_id')
                                            ->label('Select Page')
                                            ->options(PageModel::active()->pluck('name', 'id'))
                                            ->visible(fn ($get) => $get('type') === 'page')
                                            ->searchable(),
                                    ])
                                    ->defaultItems(5)
                                    ->minItems(1)
                                    ->maxItems(10)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['text'] ?? null),
                            ])
                            ->collapsible()
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(1),

                        Forms\Components\Repeater::make('footer_menu.services')
                            ->label('Services Section')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Section Title')
                                    ->required()
                                    ->default('Services'),
                                Forms\Components\Repeater::make('links')
                                    ->label('Links')
                                    ->schema([
                                        Forms\Components\TextInput::make('text')
                                            ->label('Link Text')
                                            ->required(),
                                        Forms\Components\Select::make('type')
                                            ->label('Link Type')
                                            ->options([
                                                'custom' => 'Custom URL',
                                                'page' => 'Page from Pages Module',
                                            ])
                                            ->reactive()
                                            ->required(),
                                        Forms\Components\TextInput::make('url')
                                            ->label('Custom URL')
                                            ->visible(fn ($get) => $get('type') === 'custom')
                                            ->placeholder('https://example.com or /services'),
                                        Forms\Components\Select::make('page_id')
                                            ->label('Select Page')
                                            ->options(PageModel::active()->pluck('name', 'id'))
                                            ->visible(fn ($get) => $get('type') === 'page')
                                            ->searchable(),
                                    ])
                                    ->defaultItems(5)
                                    ->minItems(1)
                                    ->maxItems(10)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['text'] ?? null),
                            ])
                            ->collapsible()
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(1),

                        Forms\Components\Repeater::make('footer_menu.support')
                            ->label('Support Section')
                            ->schema([
                                Forms\Components\TextInput::make('title')
                                    ->label('Section Title')
                                    ->required()
                                    ->default('Support'),
                                Forms\Components\Repeater::make('links')
                                    ->label('Links')
                                    ->schema([
                                        Forms\Components\TextInput::make('text')
                                            ->label('Link Text')
                                            ->required(),
                                        Forms\Components\Select::make('type')
                                            ->label('Link Type')
                                            ->options([
                                                'custom' => 'Custom URL',
                                                'page' => 'Page from Pages Module',
                                            ])
                                            ->reactive()
                                            ->required(),
                                        Forms\Components\TextInput::make('url')
                                            ->label('Custom URL')
                                            ->visible(fn ($get) => $get('type') === 'custom')
                                            ->placeholder('https://example.com or /support'),
                                        Forms\Components\Select::make('page_id')
                                            ->label('Select Page')
                                            ->options(PageModel::active()->pluck('name', 'id'))
                                            ->visible(fn ($get) => $get('type') === 'page')
                                            ->searchable(),
                                    ])
                                    ->defaultItems(5)
                                    ->minItems(1)
                                    ->maxItems(10)
                                    ->collapsible()
                                    ->itemLabel(fn (array $state): ?string => $state['text'] ?? null),
                            ])
                            ->collapsible()
                            ->defaultItems(1)
                            ->minItems(1)
                            ->maxItems(1),
                    ])
                    ->columns(1),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Footer Settings')
                ->color('primary')
                ->icon('heroicon-m-check')
                ->submit('save'),

            Action::make('preview')
                ->label('Preview Footer')
                ->color('gray')
                ->icon('heroicon-m-eye')
                ->url(fn () => '/')
                ->openUrlInNewTab()
                ->tooltip('Open your website to see how the footer looks'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Process the footer menu data
        $footerMenu = [];

        foreach (['about', 'services', 'support'] as $section) {
            if (isset($data['footer_menu'][$section][0])) {
                $sectionData = $data['footer_menu'][$section][0];
                $footerMenu[$section] = [
                    'title' => $sectionData['title'],
                    'links' => []
                ];

                foreach ($sectionData['links'] as $link) {
                    $processedLink = [
                        'text' => $link['text'],
                        'type' => $link['type']
                    ];

                    if ($link['type'] === 'custom') {
                        $processedLink['url'] = $link['url'] ?? '#';
                    } elseif ($link['type'] === 'page') {
                        $page = PageModel::find($link['page_id']);
                        if ($page) {
                            $processedLink['url'] = '/' . $page->slug;
                            $processedLink['page_id'] = $page->id;
                        } else {
                            $processedLink['url'] = '#';
                        }
                    }

                    $footerMenu[$section]['links'][] = $processedLink;
                }
            }
        }

        // Save the footer menu setting
        $this->settingService->set(SettingKey::FOOTER_MENU, $footerMenu);

        Notification::make()
            ->title('Footer settings saved successfully!')
            ->body('Your footer menu configuration has been updated.')
            ->success()
            ->send();
    }
}
