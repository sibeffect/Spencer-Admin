<?php

namespace Sibeffect\SpencerAdmin\Pages;

use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Components\Attributes\Exposed;
use Filament\Support\Icons\Heroicon;
use Sibeffect\SpencerCore\Settings\Services\CompanySettings as CompanySettingsService;

/**
 * @property-read Schema $form
 */
class CompanySettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice;

    protected static ?int $navigationSort = 10;

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public static function getNavigationGroup(): string
    {
        return __('spencer-admin::admin.navigation.administration');
    }

    public static function getNavigationLabel(): string
    {
        return __('spencer-admin::admin.company.title');
    }

    public function getTitle(): string
    {
        return __('spencer-admin::admin.company.title');
    }

    /**
     * The application's config/company.php is only used until settings are saved.
     */
    public function mount(CompanySettingsService $settings): void
    {
        $this->form->fill(array_filter($settings->all()) ?: config('company', []));
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make(__('spencer-admin::admin.company.identity'))
                    ->columns(2)
                    ->schema([
                        $this->textInput('name')->required(),
                        $this->textInput('legal_name'),
                        // SVG files are refused because they can contain scripts.
                        FileUpload::make('logo')
                            ->label(__('spencer-admin::admin.company.logo'))
                            ->image()
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->maxSize(2048)
                            ->disk('public')
                            ->directory('company')
                            ->visibility('public')
                            ->columnSpanFull(),
                    ]),

                Section::make(__('spencer-admin::admin.company.contact'))
                    ->columns(2)
                    ->schema([
                        $this->textInput('email')->email(),
                        $this->textInput('phone')->tel(),
                        $this->textInput('website')->url()->columnSpanFull(),
                    ]),

                Section::make(__('spencer-admin::admin.company.address_section'))
                    ->columns(2)
                    ->schema([
                        $this->textInput('address')->columnSpanFull(),
                        $this->textInput('address_complement')->columnSpanFull(),
                        $this->textInput('postal_code'),
                        $this->textInput('city'),
                        $this->textInput('country'),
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
                        Action::make('save')
                            ->label(__('spencer-admin::admin.company.save'))
                            ->submit('save')
                            ->keyBindings(['mod+s']),
                    ])->key('form-actions'),
                ]),
        ]);
    }

    #[Exposed]
    public function save(CompanySettingsService $settings): void
    {
        $settings->update($this->form->getState());

        Notification::make()
            ->success()
            ->title(__('spencer-admin::admin.company.saved'))
            ->send();
    }

    private function textInput(string $name): TextInput
    {
        return TextInput::make($name)
            ->label(__("spencer-admin::admin.company.{$name}"))
            ->maxLength(255);
    }
}
