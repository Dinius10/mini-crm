<?php
//define('BASE_PATH', '/'); en produccion
define('BASE_PATH', '/local_web/mini-crm/public/');
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'mini_crm');
define('DB_USER', 'root');
define('DB_PASS', '');

define('APP_NAME', 'Mini CRM');

// Permisos por recurso/acción
$PERMISSIONS = [
    'users' => [
        'view' => ['admin','manager'],
        'create' => ['admin'],
        'edit' => ['admin'],
        'delete' => ['admin']
    ],
    'leads' => [
        'view' => ['admin','manager','user'],
        'create' => ['admin','manager','user'],
        'edit' => ['admin','manager'],
        'delete' => ['admin']
    ]
];
