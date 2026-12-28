<?php

namespace Sibeffect\SpencerAdmin\Resources\Users\Pages;

use Filament\Resources\Pages\CreateRecord;
use Illuminate\Database\Eloquent\Model;
use Sibeffect\SpencerAdmin\Resources\Users\UserResource;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    /**
     * The data only contains validated form fields; is_admin and is_active
     * are not fillable on the model.
     */
    protected function handleRecordCreation(array $data): Model
    {
        $user = new ($this->getModel());
        $user->forceFill($data)->save();

        return $user;
    }
}
