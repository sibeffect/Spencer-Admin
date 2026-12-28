<?php

namespace Sibeffect\SpencerAdmin\Resources\Users\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Sibeffect\SpencerAdmin\Resources\Users\UserResource;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        $isCurrentUser = fn (?Model $record): bool => UserResource::isCurrentUser($record);

        return $schema->components([
            TextInput::make('name')
                ->label(__('spencer-admin::admin.users.name'))
                ->required()
                ->maxLength(255),

            TextInput::make('email')
                ->label(__('spencer-admin::admin.users.email'))
                ->email()
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            // Administrators change their own password from their profile,
            // which asks for the current one.
            TextInput::make('password')
                ->label(__('spencer-admin::admin.users.password'))
                ->helperText(fn (string $operation): ?string => $operation === 'edit'
                    ? __('spencer-admin::admin.users.password_help')
                    : null)
                ->password()
                ->revealable()
                ->autocomplete('new-password')
                ->rule(Password::default())
                ->required(fn (string $operation): bool => $operation === 'create')
                ->dehydrated(fn (?string $state): bool => filled($state))
                ->dehydrateStateUsing(fn (string $state): string => Hash::make($state))
                ->hidden($isCurrentUser)
                ->columnSpanFull(),

            // A disabled field is ignored on save, which protects the
            // administrator from locking themselves out.
            Toggle::make('is_admin')
                ->label(__('spencer-admin::admin.users.is_admin'))
                ->default(false)
                ->disabled($isCurrentUser),

            Toggle::make('is_active')
                ->label(__('spencer-admin::admin.users.is_active'))
                ->default(true)
                ->disabled($isCurrentUser),
        ]);
    }
}
