<?php

return [
    'paths' => [
        resource_path('views'),
    ],

    // Forzamos la ruta local interna para evitar errores de permisos en Windows
    'compiled' => storage_path('framework/views'),
];