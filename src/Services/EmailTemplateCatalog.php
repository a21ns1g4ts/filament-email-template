<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Services;

use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use RuntimeException;

class EmailTemplateCatalog
{
    public function __construct(
        protected ?UnlayerDesignCompiler $compiler = null,
    ) {
        $this->compiler ??= app(UnlayerDesignCompiler::class);
    }

    /**
     * @return list<string>
     */
    public static function systemEvents(): array
    {
        $events = config('filament-email-template.system_events', []);

        return is_array($events) ? array_values(array_map('strval', $events)) : [];
    }

    public static function isSystemEvent(?string $eventKey): bool
    {
        if ($eventKey === null || $eventKey === '') {
            return false;
        }

        return in_array($eventKey, static::systemEvents(), true);
    }

    public static function baseTemplatesDirectory(): string
    {
        return (string) config('filament-email-template.base_templates_path', resource_path('templates/emails'));
    }

    public static function baseTemplateFilePath(string $eventKey): string
    {
        $safeKey = trim((string) preg_replace('/[^a-zA-Z0-9_.-]/', '_', $eventKey), '_') ?: 'template';

        return static::baseTemplatesDirectory() . "/{$safeKey}.json";
    }

    public static function hasBaseTemplateFile(string $eventKey): bool
    {
        return File::exists(static::baseTemplateFilePath($eventKey));
    }

    /**
     * @return array<string, mixed>|null
     */
    public static function loadBaseTemplateFile(string $eventKey): ?array
    {
        $path = static::baseTemplateFilePath($eventKey);
        if (! File::exists($path)) {
            return null;
        }

        try {
            $decoded = json_decode((string) File::get($path), true, 512, JSON_THROW_ON_ERROR);
            if (is_array($decoded) && isset($decoded['body']) && is_array($decoded['body'])) {
                return $decoded;
            }
        } catch (\Throwable) {
            return null;
        }

        return null;
    }

    /**
     * @param  array<string, mixed>  $designJson
     * @return array{path: string, filename: string, bytes: int}
     */
    public static function saveBaseTemplateFile(string $eventKey, array $designJson): array
    {
        if (! isset($designJson['body']) || ! is_array($designJson['body'])) {
            throw new RuntimeException('O JSON do template Unlayer não possui a estrutura body válida.');
        }

        $path = static::baseTemplateFilePath($eventKey);
        File::ensureDirectoryExists(dirname($path));

        $content = json_encode(
            $designJson,
            JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR,
        ) . "\n";

        $writtenBytes = File::put($path, $content, true);
        clearstatcache(true, $path);

        if ($writtenBytes === false || hash_file('sha256', $path) !== hash('sha256', $content)) {
            throw new RuntimeException("Falha ao salvar template base no arquivo: {$path}");
        }

        return [
            'path' => $path,
            'filename' => basename($path),
            'bytes' => (int) $writtenBytes,
        ];
    }

    /**
     * Built-in auth and system defaults using native Unlayer blocks.
     *
     * @return list<array<string, mixed>>
     */
    public function builtInConfigs(): array
    {
        return [
            [
                'key' => 'auth.email-verification',
                'name' => 'Verificação de e-mail',
                'description' => 'Enviado para confirmar o endereço de e-mail de uma nova conta.',
                'category' => 'auth',
                'is_system' => true,
                'subject' => 'Verifique seu e-mail',
                'preview_text' => 'Confirme seu endereço de e-mail para liberar o acesso completo.',
                'eyebrow' => 'Segurança da conta',
                'heading' => 'Confirme seu endereço de e-mail',
                'intro' => 'Olá {{ user_name }},<br><br>Use o botão abaixo para confirmar seu endereço de e-mail e liberar o acesso completo à sua conta em <strong>{{ app_name }}</strong>.',
                'details' => [],
                'cta_label' => 'Verificar e-mail',
                'cta_url' => '{{ action_url }}',
                'accent' => '#2563eb',
            ],
            [
                'key' => 'auth.password-reset',
                'name' => 'Redefinição de senha',
                'description' => 'Enviado quando o usuário solicita a redefinição de senha.',
                'category' => 'auth',
                'is_system' => true,
                'subject' => 'Redefina sua senha',
                'preview_text' => 'Recebemos uma solicitação para redefinir sua senha.',
                'eyebrow' => 'Segurança da conta',
                'heading' => 'Redefinição de senha solicitada',
                'intro' => 'Olá {{ user_name }},<br><br>Recebemos uma solicitação para redefinir sua senha em <strong>{{ app_name }}</strong>. Se não foi você, ignore esta mensagem.',
                'details' => [],
                'cta_label' => 'Redefinir senha',
                'cta_url' => '{{ action_url }}',
                'accent' => '#2563eb',
            ],
            [
                'key' => 'auth.welcome',
                'name' => 'Boas-vindas',
                'description' => 'Enviado quando uma nova conta é criada.',
                'category' => 'auth',
                'is_system' => true,
                'subject' => 'Bem-vindo(a) ao {{ app_name }}',
                'preview_text' => 'Sua conta foi criada com sucesso.',
                'eyebrow' => 'Boas-vindas',
                'heading' => 'Sua conta está pronta',
                'intro' => 'Olá {{ user_name }},<br><br>Seja bem-vindo(a) ao <strong>{{ app_name }}</strong>! Sua conta já está ativa e pronta para uso.',
                'details' => [],
                'cta_label' => 'Acessar plataforma',
                'cta_url' => '{{ action_url }}',
                'accent' => '#0f766e',
            ],
            [
                'key' => 'team.invitation',
                'name' => 'Convite para equipe',
                'description' => 'Enviado quando um membro é convidado para participar de um workspace ou empresa.',
                'category' => 'system',
                'is_system' => true,
                'subject' => 'Você recebeu um convite',
                'preview_text' => 'Você foi convidado para participar da equipe.',
                'eyebrow' => 'Equipe',
                'heading' => 'Você recebeu um convite',
                'intro' => 'Olá,<br><br><strong>{{ inviter_name }}</strong> convidou você para participar de <strong>{{ company_name }}</strong> em {{ app_name }}.',
                'details' => [],
                'cta_label' => 'Aceitar convite',
                'cta_url' => '{{ action_url }}',
                'accent' => '#0f766e',
            ],
        ];
    }

    /**
     * Compile all configured default definitions (built-in + config override).
     *
     * @return list<array<string, mixed>>
     */
    public function definitions(bool $includeSystem = true, bool $useBaseFiles = true): array
    {
        $configured = config('filament-email-template.default_templates', []);
        $configs = array_merge(
            $this->builtInConfigs(),
            is_array($configured) ? array_values($configured) : [],
        );

        $compiler = $this->compiler ?? app(UnlayerDesignCompiler::class);
        $definitions = [];

        foreach ($configs as $cfg) {
            if (! is_array($cfg) || empty($cfg['key'])) {
                continue;
            }

            $key = (string) $cfg['key'];
            $isSystem = (bool) ($cfg['is_system'] ?? static::isSystemEvent($key));

            if ($isSystem && ! $includeSystem) {
                continue;
            }

            $design = $useBaseFiles ? static::loadBaseTemplateFile($key) : null;

            if ($design === null) {
                if (is_array($cfg['design'] ?? null)) {
                    $design = $cfg['design'];
                } else {
                    /** @var array<string, string> $details */
                    $details = is_array($cfg['details'] ?? null) ? $cfg['details'] : [];

                    $design = UnlayerDesignCompiler::createStandardDesign(
                        eyebrow: (string) ($cfg['eyebrow'] ?? config('filament-email-template.brand.name', 'Sistema')),
                        heading: (string) ($cfg['heading'] ?? $cfg['subject'] ?? $cfg['name'] ?? $key),
                        intro: (string) ($cfg['intro'] ?? $cfg['description'] ?? ''),
                        details: $details,
                        ctaLabel: isset($cfg['cta_label']) ? (string) $cfg['cta_label'] : null,
                        ctaUrl: isset($cfg['cta_url']) ? (string) $cfg['cta_url'] : null,
                        accentColor: isset($cfg['accent']) ? (string) $cfg['accent'] : null,
                    );
                }
            }

            $html = is_string($cfg['html'] ?? null) && $cfg['html'] !== ''
                ? $cfg['html']
                : $compiler->compile($design, (string) ($cfg['subject'] ?? $cfg['name'] ?? $key));

            $definitions[] = [
                'key' => $key,
                'name' => (string) ($cfg['name'] ?? Str::headline(str_replace('.', ' ', $key))),
                'description' => (string) ($cfg['description'] ?? ''),
                'category' => (string) ($cfg['category'] ?? 'system'),
                'is_system' => $isSystem,
                'subject' => (string) ($cfg['subject'] ?? $cfg['name'] ?? $key),
                'preview_text' => (string) ($cfg['preview_text'] ?? ''),
                'design' => $design,
                'html' => $html,
                'metadata' => is_array($cfg['metadata'] ?? null) ? $cfg['metadata'] : [],
            ];
        }

        return $definitions;
    }

    /**
     * Synchronize default templates into the database.
     *
     * @return array{created: int, updated: int}
     */
    public function syncDefaults(
        bool $force = false,
        string $scope = 'system',
        mixed $tenantId = null,
        ?string $appType = null,
        mixed $appId = null,
    ): array {
        /** @var class-string<EmailTemplate> $modelClass */
        $modelClass = (string) config('filament-email-template.model', EmailTemplate::class);
        $useScopeColumns = (bool) config('filament-email-template.use_scope_columns', true);
        $created = 0;
        $updated = 0;

        foreach ($this->definitions(includeSystem: $scope === 'system') as $definition) {
            $slugPrefix = $scope === 'system' ? 'system-' : 'app-';
            $lookup = $useScopeColumns
                ? [
                    'event_key' => $definition['key'],
                    'scope' => $scope,
                    'tenant_id' => $tenantId !== null ? (string) $tenantId : null,
                    'app_type' => $appType,
                    'app_id' => $appId !== null ? (string) $appId : null,
                ]
                : [
                    'event_key' => $definition['key'],
                ];

            /** @var EmailTemplate $template */
            $template = $modelClass::query()->firstOrNew($lookup);
            $exists = $template->exists;

            if (! $exists) {
                $payload = [
                    'slug' => $slugPrefix . Str::slug(str_replace('.', '-', $definition['key'])),
                    'type' => 'template',
                    'category' => $definition['category'],
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'subject' => $definition['subject'],
                    'preview_text' => $definition['preview_text'],
                    'status' => 'published',
                    'is_active' => true,
                    'is_system' => $scope === 'system' && $definition['is_system'],
                    'is_default' => true,
                    'design' => $definition['design'],
                    'html' => $definition['html'],
                ];

                if ($useScopeColumns) {
                    $payload['metadata'] = $definition['metadata'];
                }

                $template->fill($payload);
                $template->save();
                $created++;
            } elseif ($force || ! $template->hasDesign() || blank($template->html)) {
                $payload = [
                    'name' => $definition['name'],
                    'description' => $definition['description'],
                    'category' => $definition['category'],
                    'subject' => $definition['subject'],
                    'preview_text' => $definition['preview_text'],
                    'design' => $definition['design'],
                    'html' => $definition['html'],
                ];

                if ($useScopeColumns) {
                    $payload['metadata'] = $definition['metadata'];
                }

                $template->fill($payload);
                $template->save();
                $updated++;
            }
        }

        return ['created' => $created, 'updated' => $updated];
    }

    public function setDefault(EmailTemplate $template): void
    {
        if (blank($template->event_key)) {
            return;
        }

        $modelClass = $template::class;
        $useScopeColumns = (bool) config('filament-email-template.use_scope_columns', true);

        DB::transaction(function () use ($modelClass, $template, $useScopeColumns): void {
            $query = $modelClass::query()
                ->where('event_key', $template->event_key)
                ->where('id', '!=', $template->getKey());

            if ($useScopeColumns) {
                $query
                    ->where('scope', $template->scope)
                    ->where('tenant_id', $template->tenant_id)
                    ->where('app_type', $template->app_type)
                    ->where('app_id', $template->app_id);
            }

            $query->update(['is_default' => false]);

            $template->forceFill(['is_default' => true])->save();
        });
    }
}
