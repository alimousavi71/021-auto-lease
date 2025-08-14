<?php

namespace App\Filament\Pages;

use App\Enums\SettingKey;
use App\Services\CachedSettingService;
use Filament\Actions\Action;
use Filament\Forms\Components\Actions\Action as FormAction;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class ServiceSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 101;

    protected static ?string $title = 'Service Settings';

    protected static ?string $navigationLabel = 'Services';

    protected static string $view = 'filament.pages.service-settings';

    public ?array $data = [];

    private CachedSettingService $settingService;

    public function boot(): void
    {
        $this->settingService = app(CachedSettingService::class);
    }

    public function mount(): void
    {
        $this->boot();
        $services = $this->settingService->getServices();

        // Process services to remove button and image fields
        $processedServices = [];
        foreach ($services as $service) {
            $processedService = [
                'service_title' => $service['service_title'] ?? '',
                'service_description' => $service['service_description'] ?? '',
                'service_icon' => $service['service_icon'] ?? '',
            ];

            $processedServices[] = $processedService;
        }

        $this->form->fill([
            'service_title' => $this->settingService->getServiceTitle(),
            'service_description' => $this->settingService->getServiceDescription(),
            'services' => $processedServices,
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Service Section Settings')
                    ->description('Configure the main service section heading and description')
                    ->icon('heroicon-m-cog-6-tooth')
                    ->schema([
                        TextInput::make('service_title')
                            ->label('Section Title')
                            ->placeholder('Our Services')
                            ->helperText('Main heading for the services section')
                            ->maxLength(100)
                            ->required(),

                        Textarea::make('service_description')
                            ->label('Section Description')
                            ->placeholder('Discover our comprehensive range of automotive services...')
                            ->helperText('Description text that appears under the services title')
                            ->rows(3)
                            ->maxLength(300),
                    ])->columns(2),

                Section::make('Service Items')
                    ->description('Add and manage individual service offerings with Font Awesome icons')
                    ->icon('heroicon-m-squares-2x2')
                    ->schema([
                        Repeater::make('services')
                            ->label('Services')
                            ->schema([
                                TextInput::make('service_title')
                                    ->label('Service Title')
                                    ->placeholder('Browse Inventory')
                                    ->helperText('Name of the service')
                                    ->maxLength(100)
                                    ->required()
                                    ->columnSpan(1),

                                TextInput::make('service_icon')
                                    ->label('Service Icon (FontAwesome)')
                                    ->placeholder('fas fa-search')
                                    ->helperText('FontAwesome icon class (e.g., fas fa-search, fas fa-dollar-sign, fas fa-car)')
                                    ->maxLength(100)
                                    ->required()
                                    ->columnSpan(1),

                                Textarea::make('service_description')
                                    ->label('Service Description')
                                    ->placeholder('Find the ideal car for you and browse our affordable inventory.')
                                    ->helperText('Brief description of the service')
                                    ->rows(2)
                                    ->maxLength(200)
                                    ->columnSpan(2),
                            ])
                            ->columns(2)
                            ->collapsible()
                            ->collapsed(false)
                            ->itemLabel(fn (array $state): ?string => $state['service_title'] ?? 'New Service')
                            ->addActionLabel('Add New Service')
                            ->reorderableWithButtons()
                            ->cloneable()
                            ->deleteAction(
                                fn (FormAction $action) => $action->requiresConfirmation()
                            )
                            ->minItems(1)
                            ->maxItems(8)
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
                ->label('Save Service Settings')
                ->color('primary')
                ->icon('heroicon-m-check')
                ->submit('save'),

            Action::make('preview')
                ->label('Preview Section')
                ->color('gray')
                ->icon('heroicon-m-eye')
                ->url(fn () => '/#services')
                ->openUrlInNewTab()
                ->tooltip('Preview how services look on your website'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Process service data - only keep title, description, and icon
        $services = [];
        foreach ($data['services'] as $service) {
            $processedService = [
                'service_title' => $service['service_title'],
                'service_description' => $service['service_description'] ?? '',
                'service_icon' => $service['service_icon'] ?? '',
            ];

            $services[] = $processedService;
        }

        // Save settings using the cached service
        $this->settingService->set(SettingKey::SERVICE_TITLE, $data['service_title']);
        $this->settingService->set(SettingKey::SERVICE_DESCRIPTION, $data['service_description']);
        $this->settingService->set(SettingKey::SERVICES, $services);

        Notification::make()
            ->title('Service settings saved successfully!')
            ->body('Your service section and service items have been updated. Cache refreshed.')
            ->success()
            ->send();
    }
}
