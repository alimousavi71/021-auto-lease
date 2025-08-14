<?php

namespace App\Filament\Pages;

use App\Enums\SettingKey;
use App\Services\CachedSettingService;
use Filament\Forms;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Actions\Action;

class IntegrationSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Integrations';

    protected static ?int $navigationSort = 5;

    protected static string $view = 'filament.pages.integration-settings';

    public ?array $data = [];

    private CachedSettingService $settingService;

    public function boot(): void
    {
        $this->settingService = app(CachedSettingService::class);
    }

    public function mount(): void
    {
        $this->boot();
        $this->form->fill([
            'crisp_website_id' => $this->settingService->getCrispWebsiteId(),
            'crisp_enabled' => $this->settingService->getCrispEnabled(),
        ]);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Crisp Chat Integration')
                    ->description('Configure Crisp chat widget for customer support')
                    ->schema([
                        Forms\Components\TextInput::make('crisp_website_id')
                            ->label('Crisp Website ID')
                            ->helperText('Enter your Crisp website ID. You can find this in your Crisp dashboard under Settings > Website Settings.')
                            ->placeholder('xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx')
                            ->maxLength(255),
                        Forms\Components\Toggle::make('crisp_enabled')
                            ->label('Enable Crisp Chat')
                            ->helperText('Toggle to enable or disable the Crisp chat widget on your website')
                            ->default(true),
                    ])
                    ->columns(2),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Settings')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        // Save Crisp settings
        $this->settingService->set(SettingKey::CRISP_WEBSITE_ID, $data['crisp_website_id']);
        $this->settingService->set(SettingKey::CRISP_ENABLED, $data['crisp_enabled']);

        Notification::make()
            ->title('Integration settings saved successfully!')
            ->body('Your Crisp chat integration settings have been updated.')
            ->success()
            ->send();
    }


}
