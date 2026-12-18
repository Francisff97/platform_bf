<?php
// config/features.php
return [
    // Valori usati quando il flags server non è configurato o non risponde
    'defaults' => [
        'addons'               => (bool) env('FF_ADDONS', true),
        'email_templates'      => (bool) env('FF_EMAIL_TEMPLATES', false),
        'discord_integration'  => (bool) env('FF_DISCORD_INTEGRATION', false),
        'tutorials'            => (bool) env('FF_TUTORIALS', false),
        'announcements'        => (bool) env('FF_ANNOUNCEMENTS', false),
    ],

    // true = ignora il flags server e usa solo defaults + overrides
    'force_local' => (bool) env('FEATURES_FORCE_LOCAL', false),

    // Override locali (null = non impostato)
    'overrides' => [
        'addons'               => env('FEATURES_ADDONS'),
        'email_templates'      => env('FEATURES_EMAIL_TEMPLATES'),
        'discord_integration'  => env('FEATURES_DISCORD_INTEGRATION'),
        'tutorials'            => env('FEATURES_TUTORIALS'),
        'announcements'        => env('FEATURES_ANNOUNCEMENTS'),
    ],
];
