<?php

use Illuminate\Support\Str;
use Sibeffect\SpencerAdmin\Tests\Fixtures\User;
use Sibeffect\SpencerAdmin\Tests\TestCase;

uses(TestCase::class)->in(__DIR__);

function createUser(array $attributes = []): User
{
    $user = new User;
    $user->forceFill([
        'name' => 'Jane',
        'email' => Str::random(12).'@example.com',
        'password' => 'password',
        ...$attributes,
    ])->save();

    return $user->refresh();
}

function createAdmin(array $attributes = []): User
{
    return createUser(['is_admin' => true, ...$attributes]);
}
