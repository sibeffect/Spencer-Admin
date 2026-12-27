# Spencer Admin

A ready-to-use administration panel for Laravel 13, built with Filament 5: login, password reset, profile, user management and a dashboard, available at `/admin`.

## Requirements

- PHP 8.5
- Laravel 13
- `sibeffect/spencer-core`

## Installation

```bash
composer require sibeffect/spencer-admin
php artisan filament:assets
php artisan migrate
```

The migration adds two columns to the `users` table: `is_admin` (default `false`) and `is_active` (default `true`).

Then add the contract and the trait to your `User` model:

```php
use Filament\Models\Contracts\FilamentUser;
use Sibeffect\SpencerAdmin\Concerns\HasAdminAccess;

class User extends Authenticatable implements FilamentUser
{
    use HasAdminAccess;
}
```

Only users with both `is_admin` and `is_active` can open the panel. Do not add these columns to the model's fillable attributes.

To refresh Filament's assets on every Composer update, add this to the `post-autoload-dump` scripts of your application:

```json
"@php artisan filament:upgrade"
```

## Test administrator

In the `local` and `testing` environments:

```bash
php artisan db:seed --class="Sibeffect\SpencerAdmin\Database\Seeders\AdminSeeder"
```

This creates `admin@spencer.test` with the password `password`. Running it again resets that account.

In production, grant access to an existing user with `php artisan tinker`:

```php
App\Models\User::where('email', 'you@example.com')->sole()->forceFill(['is_admin' => true])->save();
```

## Configuration

The user model defaults to `App\Models\User`, or to `AUTH_MODEL` when it is set. To change it:

```bash
php artisan vendor:publish --tag="spencer-admin-config"
```

Password reset emails are queued: configure a mailer and run a queue worker.

## Extending the panel

Classes placed in `src/Resources`, `src/Pages` and `src/Widgets` are registered automatically. The dashboard displays every registered widget.

## Testing

```bash
composer test
composer analyse
```

## License

The MIT License (MIT). See [LICENSE.md](LICENSE.md).
