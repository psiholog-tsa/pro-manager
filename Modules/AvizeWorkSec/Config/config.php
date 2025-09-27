<?php

return [
    'name' => 'AvizeWorkSec',
    'alias' => 'avizeworksec',
    'description' => 'Modulul AvizeWorkSec al platformei SaaS.',
    'version' => '1.0.0',
    'author' => 'Pro-Manager Team',
    
    // Configurații specifice modulului
    'default_series' => 'AVZ',
    'default_validity_days' => 365,
    'max_file_size' => 10240, // KB
    
    // Permisiuni
    'permissions' => [
        'view_own' => 'avizeworksec.view_own',
        'view_all' => 'avizeworksec.view_all',
        'create' => 'avizeworksec.create',
        'edit_own' => 'avizeworksec.edit_own',
        'edit_all' => 'avizeworksec.edit_all',
        'delete_own' => 'avizeworksec.delete_own',
        'delete_all' => 'avizeworksec.delete_all',
        'export' => 'avizeworksec.export',
    ],
];
