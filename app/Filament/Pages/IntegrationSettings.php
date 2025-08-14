<?php

namespace App\Filament\Pages;

use App\Enums\SettingKey;
use App\Services\CachedSettingService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Actions\Action;

class IntegrationSettings extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-cog-6-tooth';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?string $navigationLabel = 'Integrations';

    protected static ?int $navigationSort = 5;

    protected static string $view = 'filament.pages.integration-settings';

    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill($this->getFormData());
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Crisp Chat Integration')
                    ->description('Configure Crisp chat widget for customer support')
                    ->schema([
                        Forms\Components\TextInput::make('data.crisp_website_id')
                            ->label('Crisp Website ID')
                            ->helperText('Enter your Crisp website ID. You can find this in your Crisp dashboard under Settings > Website Settings.')
                            ->placeholder('xxxxxxxx-xxxx-xxxx-xxxx-xxxxxxxxxxxx')
                            ->maxLength(255),
                        Forms\Components\Toggle::make('data.crisp_enabled')
                            ->label('Enable Crisp Chat')
                            ->helperText('Toggle to enable or disable the Crisp chat widget on your website')
                            ->default(true),
                    ])
                    ->columns(2),
            ]);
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
        if (isset($data['data']['crisp_website_id'])) {
            app(CachedSettingService::class)->set(SettingKey::CRISP_WEBSITE_ID, $data['data']['crisp_website_id']);
        }

        // Save Crisp enabled/disabled setting
        if (isset($data['data']['crisp_enabled'])) {
            app(CachedSettingService::class)->set(SettingKey::CRISP_ENABLED, $data['data']['crisp_enabled']);
        }

        Notification::make()
            ->title('Settings saved successfully')
            ->success()
            ->send();
    }

    private function getFormData(): array
    {
        $settingService = app(CachedSettingService::class);

        return [
            'crisp_website_id' => $settingService->getCrispWebsiteId(),
            'crisp_enabled' => $settingService->getCrispEnabled(),
        ];
    }
}
