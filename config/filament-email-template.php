<?php

declare(strict_types=1);

use A21ns1g4ts\FilamentEmailTemplate\Clusters\EmailTemplatesCluster;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Pages\EmailTemplateStudioPage;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;

return [
    /*
    |--------------------------------------------------------------------------
    | Database Table & Multi-Scope Columns
    |--------------------------------------------------------------------------
    | Set `use_scope_columns` to false when using separate tenant databases
    | (e.g. stancl/tenancy) where `email_templates` does not have `scope`,
    | `tenant_id`, `app_type`, `app_id`, or `metadata` columns.
    */
    'table_name' => 'email_templates',
    'use_scope_columns' => true,

    /*
    |--------------------------------------------------------------------------
    | Model, Resource, Cluster & Studio Page Classes
    |--------------------------------------------------------------------------
    */
    'model' => EmailTemplate::class,
    'resource' => EmailTemplateResource::class,
    'use_cluster' => false,
    'cluster' => EmailTemplatesCluster::class,
    'studio_page' => EmailTemplateStudioPage::class,
    'default_view_mode' => 'grid', // 'grid', 'list', or 'table'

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
    | Studio Copy & Labels
    |--------------------------------------------------------------------------
    | Override these values to match your application's domain and rules.
    */
    'studio' => [
        'cluster_label' => 'E-mails',
        'cluster_breadcrumb' => 'E-mails',
        'cluster_title' => 'Templates de E-mail',
        'navigation_label' => 'Template Studio',
        'resource_label' => 'Modelos de E-mail',
        'title' => 'Studio de Templates de E-mail',
        'heading' => 'Central de Modelos de E-mail & Notificações',
        'description' => 'Personalize e gerencie todas as comunicações transacionais disparadas pela aplicação. Cada evento conta com um modelo padrão ativo, com suporte a visualização interativa Desktop e Mobile, e disparo de testes.',
        'engine_badge' => 'Motor: Responsivo HTML',
        'status_badge' => 'Automações Ativas',
    ],

    /*
    |--------------------------------------------------------------------------
    | Event Labels (Template Studio)
    |--------------------------------------------------------------------------
    | Metadata used to group templates into sections inside the Studio page.
    */
    'event_labels' => [
        'auth.email-verification' => [
            'label' => 'Verificação de E-mail',
            'description' => 'Confirmação de e-mail cadastrado para ativação da conta e segurança do acesso.',
            'icon' => 'heroicon-o-shield-check',
            'color' => 'teal',
        ],
        'auth.password-reset' => [
            'label' => 'Redefinição de Senha',
            'description' => 'E-mail com token e link temporário para o usuário escolher uma nova senha.',
            'icon' => 'heroicon-o-key',
            'color' => 'info',
        ],
        'auth.welcome' => [
            'label' => 'Boas-vindas / Conta Criada',
            'description' => 'E-mail de boas-vindas com instruções de acesso quando a conta é ativada.',
            'icon' => 'heroicon-o-user-group',
            'color' => 'primary',
        ],
        'team.invitation' => [
            'label' => 'Convite de Usuário / Equipe',
            'description' => 'Convite institucional para novos membros acessarem a plataforma ou workspace.',
            'icon' => 'heroicon-o-user-plus',
            'color' => 'warning',
        ],
        'geral' => [
            'label' => 'Outros Modelos & Notificações',
            'description' => 'Comunicações institucionais e notificações diversas.',
            'icon' => 'heroicon-o-envelope',
            'color' => 'gray',
        ],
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
