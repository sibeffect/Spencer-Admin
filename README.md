# Spencer Admin

A ready-to-use administration panel for Laravel 13, built with Filament 5: login, profile, user management, company settings and a dashboard, available at `/admin`.

## Requirements

- PHP 8.5
- Laravel 13
- `sibeffect/spencer-core`

## Installation

```bash
composer require sibeffect/spencer-admin
php artisan filament:assets
php artisan vendor:publish --tag="spencer-core-migrations"
php artisan migrate
php artisan storage:link
```

The storage link is needed to display the company logo.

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

## Company settings

The page at `/admin/company-settings` edits the settings stored by Spencer Core. Read them with its facade:

```php
use Sibeffect\SpencerCore\Facades\CompanySettings;

CompanySettings::getName();
CompanySettings::get('city');
Storage::disk('public')->url(CompanySettings::getLogo());
```

`config('company')` only provides the initial values of the form while nothing has been saved yet.

## Customizing the appearance

Everything is done from your application, and applies to the login page as well.

Publish the configuration to change `brand_name`, `brand_logo` and `primary_color`:

```bash
php artisan vendor:publish --tag="spencer-admin-config"
```

For custom CSS, publish the theme:

```bash
php artisan vendor:publish --tag="spencer-admin-theme"
```

1. Add `resources/css/filament/admin/theme.css` to the `input` array of the Laravel plugin in `vite.config.js`. Tailwind CSS 4 is required.
2. Set `'theme' => 'resources/css/filament/admin/theme.css'` in `config/spencer-admin.php`.
3. Run `npm run build`, or `npm run dev` while working on the styles.

## Extending the panel

Classes placed in `src/Resources`, `src/Pages` and `src/Widgets` are registered automatically. The dashboard displays every registered widget.

## Testing

```bash
composer test
composer analyse
```

## License

The MIT License (MIT). See [LICENSE.md](LICENSE.md).
