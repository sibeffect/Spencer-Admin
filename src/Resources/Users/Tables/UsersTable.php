<?php

namespace Sibeffect\SpencerAdmin\Resources\Users\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class UsersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label(__('spencer-admin::admin.users.name'))
                    ->searchable()
                    ->sortable(),
                TextColumn::make('email')
                    ->label(__('spencer-admin::admin.users.email'))
                    ->searchable()
                    ->sortable(),
                IconColumn::make('is_admin')
                    ->label(__('spencer-admin::admin.users.is_admin'))
                    ->boolean(),
                IconColumn::make('is_active')
                    ->label(__('spencer-admin::admin.users.is_active'))
                    ->boolean(),
                TextColumn::make('created_at')
                    ->label(__('spencer-admin::admin.users.created_at'))
                    ->dateTime()
                    ->sortable(),
            ])
            ->defaultSort('name')
            ->filters([
                TernaryFilter::make('is_admin')
                    ->label(__('spencer-admin::admin.users.is_admin')),
                TernaryFilter::make('is_active')
                    ->label(__('spencer-admin::admin.users.is_active')),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->authorizeIndividualRecords(),
                ]),
            ]);
    }
}
