<?php

return [

    'paths' => ['api/*', 'sanctum/csrf-cookie'],
    'allowed_methods' => ['*'],                     
    'allowed_origins' => ['http://localhost:5173', 'https://baltenrelampagospastufutsal.fubolzona.com'],  // La dirección de tu aplicación React
// ss
    'allowed_origins_patterns' => [],
    'allowed_headers' => ['*'],
    'exposed_headers' => [],
    'max_age' => 0,
    'supports_credentials' => true,

];
