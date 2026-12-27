<?php

return [

    /*
     * The Eloquent model managed by the panel. It must implement Filament's
     * FilamentUser contract and use the HasAdminAccess trait.
     */
    'user_model' => env('AUTH_MODEL', 'App\\Models\\User'),

];
