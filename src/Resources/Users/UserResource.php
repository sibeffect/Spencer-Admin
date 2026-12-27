<?php

namespace Sibeffect\SpencerAdmin\Resources\Users;

use BackedEnum;
use Filament\Facades\Filament;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Auth\Access\Response;
use Illuminate\Database\Eloquent\Model;
use Sibeffect\SpencerAdmin\Resources\Users\Pages\CreateUser;
use Sibeffect\SpencerAdmin\Resources\Users\Pages\EditUser;
use Sibeffect\SpencerAdmin\Resources\Users\Pages\ListUsers;
use Sibeffect\SpencerAdmin\Resources\Users\Schemas\UserForm;
use Sibeffect\SpencerAdmin\Resources\Users\Tables\UsersTable;

class UserResource extends Resource
{
    protected static ?string $slug = 'users';

    protected static ?string $recordTitleAttribute = 'name';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    public static function getModel(): string
    {
        return config('spencer-admin.user_model');
    }

    public static function getModelLabel(): string
    {
        return __('spencer-admin::admin.users.singular');
    }

    public static function getPluralModelLabel(): string
    {
        return __('spencer-admin::admin.users.plural');
    }

    public static function getNavigationGroup(): string
    {
        return __('spencer-admin::admin.navigation.administration');
    }

    public static function form(Schema $schema): Schema
    {
        return UserForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return UsersTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListUsers::route('/'),
            'create' => CreateUser::route('/create'),
            'edit' => EditUser::route('/{record}/edit'),
        ];
    }

    /**
     * Also applied to each record of a bulk deletion.
     */
    public static function getDeleteAuthorizationResponse(Model $record): Response
    {
        if (static::isCurrentUser($record)) {
            return Response::deny(__('spencer-admin::admin.users.cannot_delete_self'));
        }

        return parent::getDeleteAuthorizationResponse($record);
    }

    public static function isCurrentUser(?Model $record): bool
    {
        return $record !== null && $record->is(Filament::auth()->user());
    }
}
