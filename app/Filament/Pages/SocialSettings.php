<?php

namespace App\Filament\Pages;

use App\Enums\SettingKey;
use App\Services\CachedSettingService;
use Filament\Actions\Action;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Pages\Page;

class SocialSettings extends Page implements HasForms
{
    use InteractsWithForms;

    protected static ?string $navigationIcon = 'heroicon-o-share';

    protected static ?string $navigationGroup = 'Settings';

    protected static ?int $navigationSort = 102;

    protected static ?string $title = 'Social Settings';

    protected static ?string $navigationLabel = 'Social Settings';

    protected static string $view = 'filament.pages.social-settings';

    public ?array $data = [];

    private CachedSettingService $settingService;

    public function boot(): void
    {
        $this->settingService = app(CachedSettingService::class);
    }

    public function mount(): void
    {
        $this->boot();
        $socialLinks = $this->settingService->getSocialLinks();
        $this->form->fill($socialLinks);
    }

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Contact Information')
                    ->description('Manage your primary contact details')
                    ->schema([
                        TextInput::make('tel')
                            ->label('Phone Number')
                            ->tel()
                            ->placeholder('+1-234-567-8900')
                            ->helperText('Include country code for international numbers'),
                        TextInput::make('email')
                            ->label('Email Address')
                            ->email()
                            ->placeholder('info@autolease.com')
                            ->helperText('Primary contact email for your business'),
                        TextInput::make('address')
                            ->label('Physical Address')
                            ->placeholder('123 Main Street, City, Country')
                            ->helperText('Your business address that will be displayed publicly'),
                    ])->columns(2),

                Section::make('Social Media Links')
                    ->description('Add your social media profiles to connect with customers')
                    ->schema([
                        TextInput::make('facebook')
                            ->label('Facebook')
                            ->url()
                            ->placeholder('https://facebook.com/yourpage')
                            ->prefixIcon('heroicon-m-globe-alt'),
                        TextInput::make('twitter')
                            ->label('Twitter / X')
                            ->url()
                            ->placeholder('https://twitter.com/yourhandle')
                            ->prefixIcon('heroicon-m-globe-alt'),
                        TextInput::make('instagram')
                            ->label('Instagram')
                            ->url()
                            ->placeholder('https://instagram.com/yourhandle')
                            ->prefixIcon('heroicon-m-globe-alt'),
                        TextInput::make('linkedin')
                            ->label('LinkedIn')
                            ->url()
                            ->placeholder('https://linkedin.com/company/yourcompany')
                            ->prefixIcon('heroicon-m-globe-alt'),
                        TextInput::make('youtube')
                            ->label('YouTube')
                            ->url()
                            ->placeholder('https://youtube.com/yourchannel')
                            ->prefixIcon('heroicon-m-globe-alt'),
                    ])->columns(2),
            ])
            ->statePath('data');
    }

    protected function getFormActions(): array
    {
        return [
            Action::make('save')
                ->label('Save Social Settings')
                ->color('primary')
                ->icon('heroicon-m-check')
                ->submit('save'),
        ];
    }

    public function save(): void
    {
        $data = $this->form->getState();

        $this->settingService->set(SettingKey::SOCIAL_LINKS, $data);

        Notification::make()
            ->title('Social settings saved successfully!')
            ->body('Your contact information and social media links have been updated. Cache refreshed.')
            ->success()
            ->send();
    }
}
