<?php

declare(strict_types=1);

use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;

return [
    /*
    |--------------------------------------------------------------------------
    | Database Table
    |--------------------------------------------------------------------------
    */
    'table_name' => 'email_templates',

    /*
    |--------------------------------------------------------------------------
    | Model & Resource Classes
    |--------------------------------------------------------------------------
    */
    'model' => EmailTemplate::class,
    'resource' => EmailTemplateResource::class,

    /*
    |--------------------------------------------------------------------------
    | Unlayer Configuration
    |--------------------------------------------------------------------------
    */
    'unlayer_project_id' => env('UNLAYER_PROJECT_ID', ''),

    /*
    |--------------------------------------------------------------------------
    | Base Template JSON Files
    |--------------------------------------------------------------------------
    | Block-based Unlayer JSON designs stored under version control.
    */
    'base_templates_path' => resource_path('templates/emails'),

    /*
    |--------------------------------------------------------------------------
    | HTML Minification
    |--------------------------------------------------------------------------
    | Automatically minifies compiled HTML before persisting to the database.
    */
    'minify_html' => true,

    /*
    |--------------------------------------------------------------------------
    | Branding Defaults
    |--------------------------------------------------------------------------
    */
    'brand' => [
        'name' => env('APP_NAME', 'Application'),
        'accent_color' => '#2563eb',
        'accent_secondary' => '#0f172a',
        'footer_text' => 'Este e-mail foi enviado automaticamente. Se você não esperava esta mensagem, pode ignorá-la com segurança.',
    ],

    /*
    |--------------------------------------------------------------------------
    | Categories & Statuses
    |--------------------------------------------------------------------------
    */
    'categories' => [
        'auth' => 'Autenticação',
        'system' => 'Sistema',
        'notification' => 'Notificação',
        'billing' => 'Cobrança',
        'transactional' => 'Transacional',
    ],

    'statuses' => [
        'draft' => 'Rascunho',
        'published' => 'Publicado',
        'archived' => 'Arquivado',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Templates
    |--------------------------------------------------------------------------
    | List of block-based default template definitions synced by
    | `php artisan email-templates:sync`. Apps can override or extend this.
    */
    'default_templates' => [],

    /*
    |--------------------------------------------------------------------------
    | System-Only Event Keys
    |--------------------------------------------------------------------------
    | Event keys reserved for global/sysadmin management.
    */
    'system_events' => [
        'auth.email-verification',
        'auth.password-reset',
        'auth.welcome',
        'auth.two-factor-recovery',
        'team.invitation',
    ],

    /*
    |--------------------------------------------------------------------------
    | Dynamic Merge Tags / Variable Dictionary
    |--------------------------------------------------------------------------
    | Shown in the editor tags bar and Unlayer merge tags dropdown.
    */
    'merge_tags' => [
        'user_name' => 'Nome do usuário',
        'user_email' => 'E-mail do usuário',
        'app_name' => 'Nome da aplicação',
        'action_url' => 'URL do botão de ação',
        'current_date' => 'Data atual',
    ],

    /*
    |--------------------------------------------------------------------------
    | Filament Navigation Defaults
    |--------------------------------------------------------------------------
    */
    'navigation' => [
        'group' => 'Comunicação',
        'icon' => 'heroicon-o-envelope-open',
        'label' => 'Templates de e-mail',
        'sort' => 20,
        'badge' => true,
    ],
];
