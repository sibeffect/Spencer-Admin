<?php

namespace Sibeffect\SpencerAdmin\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Sibeffect\SpencerAdmin\Resources\Users\UserResource;

class UserStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $model = UserResource::getModel();

        return [
            Stat::make(__('spencer-admin::admin.stats.users'), $model::query()->count()),
            Stat::make(__('spencer-admin::admin.stats.admins'), $model::query()->where('is_admin', true)->count()),
            Stat::make(__('spencer-admin::admin.stats.active'), $model::query()->where('is_active', true)->count()),
        ];
    }
}
