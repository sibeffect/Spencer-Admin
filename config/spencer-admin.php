<?php

return [

    /*
     * The Eloquent model managed by the panel. It must implement Filament's
     * FilamentUser contract and use the HasAdminAccess trait.
     */
    'user_model' => env('AUTH_MODEL', 'App\\Models\\User'),

    /*
     * Appearance of every page of the panel, including the login page.
     */
    'brand_name' => 'Spencer Admin',

    // Path relative to the public directory, such as 'images/logo.svg'.
    // Replaces the brand name when set.
    'brand_logo' => null,

    // Hexadecimal color, such as '#2563eb'. Filament's amber when null.
    'primary_color' => null,

    // Vite entry point of a custom Filament theme, such as
    // 'resources/css/filament/admin/theme.css'. Filament's theme when null.
    'theme' => null,

];
