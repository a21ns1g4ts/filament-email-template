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
        'company_name' => 'Nome da empresa / workspace',
        'inviter_name' => 'Nome de quem convidou',
        'action_url' => 'URL do botão de ação',
        'current_date' => 'Data atual',
    ],

    /*
    |--------------------------------------------------------------------------
    | Variable Dictionary Groups
    |--------------------------------------------------------------------------
    | Grouped variable cards displayed in the Dictionary tab inside the editor.
    */
    'variable_groups' => [
        [
            'title' => 'Usuário & Autenticação',
            'icon' => 'heroicon-m-user',
            'color' => 'primary',
            'variables' => [
                'user_name' => 'Nome completo do usuário',
                'user_email' => 'Endereço de e-mail do usuário',
                'action_url' => 'Link de ação (verificação, reset, convite)',
            ],
        ],
        [
            'title' => 'Aplicação & Equipe',
            'icon' => 'heroicon-m-building-office-2',
            'color' => 'success',
            'variables' => [
                'app_name' => 'Nome da aplicação',
                'company_name' => 'Nome da empresa / workspace',
                'inviter_name' => 'Nome de quem enviou o convite',
                'current_date' => 'Data atual (DD/MM/AAAA)',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Sample Variables (Preview & Test Emails)
    |--------------------------------------------------------------------------
    */
    'sample_variables' => [
        'user_name' => 'Maria Silva',
        'user_email' => 'maria@example.test',
        'app_name' => env('APP_NAME', 'Application'),
        'company_name' => 'Acme Ltda',
        'inviter_name' => 'João Souza',
        'action_url' => 'https://example.test/action',
        'current_date' => '27/12/2026',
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
