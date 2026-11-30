<?php
// config/app.php

return [
    'app_name' => 'Altmod',
    'app_version' => '1.0.0',
    'environment' => 'development', // production, development
    'debug' => true,
    
    'session' => [
        'lifetime' => 120, // minutes
        'secure' => false, // true for HTTPS only
        'httponly' => true,
    ],
    
    'upload' => [
        'max_size' => 5242880, // 5MB in bytes
        'allowed_types' => ['jpg', 'jpeg', 'png', 'gif'],
        'path' => BASE_PATH . '/public/uploads/',
    ],
    
    'pagination' => [
        'per_page' => 12,
    ],
    
    'mail' => [
        'from_email' => 'noreply@altmod.com',
        'from_name' => 'Altmod',
    ],
];