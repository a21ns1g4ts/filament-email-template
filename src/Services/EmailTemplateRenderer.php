<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Services;

use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use Closure;
use Illuminate\Support\Arr;
use Stringable;

class EmailTemplateRenderer
{
    /** @var (Closure(array<string, mixed>): array<string, mixed>)|null */
    protected static ?Closure $variableEnricher = null;

    /**
     * Register a global callback to enrich variables for every rendered email.
     *
     * @param  (Closure(array<string, mixed>): array<string, mixed>)|null  $callback
     */
    public static function enrichVariablesUsing(?Closure $callback): void
    {
        static::$variableEnricher = $callback;
    }

    /**
     * @param  array<string, mixed>  $variables
     */
    public function render(EmailTemplate $template, array $variables = []): string
    {
        $html = $template->html;

        if (($html === null || $html === '') && $template->hasDesign()) {
            $html = app(UnlayerDesignCompiler::class)->compile($template->design ?? [], $template->subject ?? $template->name);
        }

        return $this->renderString((string) $html, $variables);
    }

    /**
     * Resolve and render a template by event key, preferring scoped overrides over system defaults.
     *
     * @param  array<string, mixed>  $variables
     * @return array{subject: string, html: string, template: EmailTemplate}|null
     */
    public function renderForEvent(
        string $eventKey,
        array $variables = [],
        mixed $tenantId = null,
        ?string $appType = null,
        mixed $appId = null,
    ): ?array {
        $template = $this->resolveTemplate($eventKey, $tenantId, $appType, $appId);

        if (! $template instanceof EmailTemplate) {
            return null;
        }

        $html = $this->render($template, $variables);
        if (trim($html) === '') {
            return null;
        }

        return [
            'subject' => $this->renderString((string) ($template->subject ?? $template->name), $variables),
            'html' => $html,
            'template' => $template,
        ];
    }

    public function resolveTemplate(
        string $eventKey,
        mixed $tenantId = null,
        ?string $appType = null,
        mixed $appId = null,
    ): ?EmailTemplate {
        /** @var class-string<EmailTemplate> $modelClass */
        $modelClass = (string) config('filament-email-template.model', EmailTemplate::class);

        $candidates = $modelClass::query()
            ->where('event_key', $eventKey)
            ->where('is_active', true)
            ->where('status', 'published')
            ->get();

        if (! config('filament-email-template.use_scope_columns', true)) {
            /** @var EmailTemplate|null $match */
            $match = $candidates->sortByDesc('is_default')->first();

            return $match;
        }

        $tenantStr = $tenantId !== null ? (string) $tenantId : null;
        $appIdStr = $appId !== null ? (string) $appId : null;

        /** @var EmailTemplate|null $match */
        $match = $candidates
            ->filter(function (EmailTemplate $template) use ($tenantStr, $appType, $appIdStr): bool {
                if ($template->scope === 'system') {
                    return true;
                }

                if ($template->app_id !== null && $appIdStr !== null) {
                    return $template->app_id === $appIdStr;
                }

                if ($template->tenant_id !== null && $tenantStr !== null) {
                    return $template->tenant_id === $tenantStr;
                }

                if ($template->app_type !== null && $appType !== null) {
                    return $template->app_type === $appType;
                }

                return false;
            })
            ->sortByDesc(function (EmailTemplate $template) use ($tenantStr, $appType, $appIdStr): int {
                if ($template->scope === 'app' && $appIdStr !== null && $template->app_id === $appIdStr) {
                    return 400;
                }

                if ($tenantStr !== null && $template->tenant_id === $tenantStr) {
                    return 300;
                }

                if ($appType !== null && $template->app_type === $appType) {
                    return 200;
                }

                return $template->is_default ? 110 : 100;
            })
            ->first();

        return $match;
    }

    /**
     * @param  array<string, mixed>  $variables
     */
    public function renderString(string $content, array $variables = []): string
    {
        return $this->replaceVariables($content, $this->enrichVariables($variables));
    }

    /**
     * @param  array<string, mixed>  $variables
     * @return array<string, mixed>
     */
    public function enrichVariables(array $variables = []): array
    {
        $defaults = [
            'app_name' => (string) config('filament-email-template.brand.name', config('app.name', 'Application')),
            'current_date' => now()->format('d/m/Y'),
        ];

        $merged = array_merge($defaults, $variables);

        if (static::$variableEnricher instanceof Closure) {
            return (static::$variableEnricher)($merged);
        }

        return $merged;
    }

    /**
     * @param  array<string, mixed>  $variables
     */
    public function replaceVariables(string $html, array $variables): string
    {
        $flatVariables = Arr::dot($variables);

        // 1. Conditional blocks: {{#if path}} ... {{/if}}
        $html = preg_replace_callback('/{{#if\s+([A-Za-z0-9_.-]+)}}(.*?){{\/if}}/s', function (array $matches) use ($variables, $flatVariables): string {
            $path = $matches[1];
            $value = $flatVariables[$path] ?? data_get($variables, $path);

            return filled($value) ? $matches[2] : '';
        }, $html) ?? $html;

        // 2. Negative conditional blocks: {{#unless path}} ... {{/unless}}
        $html = preg_replace_callback('/{{#unless\s+([A-Za-z0-9_.-]+)}}(.*?){{\/unless}}/s', function (array $matches) use ($variables, $flatVariables): string {
            $path = $matches[1];
            $value = $flatVariables[$path] ?? data_get($variables, $path);

            return blank($value) ? $matches[2] : '';
        }, $html) ?? $html;

        // 3. Standard placeholder tags: {{ path }}
        return preg_replace_callback('/{{\s*([A-Za-z0-9_.-]+)\s*}}/', function (array $matches) use ($variables, $flatVariables): string {
            $path = $matches[1];
            $value = $flatVariables[$path] ?? data_get($variables, $path);

            if (is_scalar($value) || $value instanceof Stringable) {
                return (string) $value;
            }

            return $matches[0];
        }, $html) ?? $html;
    }
}
