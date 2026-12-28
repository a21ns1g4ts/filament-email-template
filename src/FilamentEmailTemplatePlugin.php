<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate;

use A21ns1g4ts\FilamentEmailTemplate\Clusters\EmailTemplatesCluster;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Pages\EmailTemplateStudioPage;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use BackedEnum;
use Closure;
use Filament\Contracts\Plugin;
use Filament\Panel;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class FilamentEmailTemplatePlugin implements Plugin
{
    /** @var class-string<EmailTemplate>|null */
    protected ?string $model = null;

    protected ?bool $useScopeColumns = null;

    protected bool $scopedToTenant = false;

    protected bool $shouldRegisterResource = true;

    protected bool $shouldRegisterStudio = false;

    protected ?bool $shouldUseCluster = null;

    protected ?string $defaultViewMode = null;

    /** @var class-string|null */
    protected ?string $cluster = null;

    protected string | UnitEnum | null $navigationGroup = null;

    protected string | BackedEnum | null $navigationIcon = null;

    protected ?string $navigationLabel = null;

    protected ?int $navigationSort = null;

    protected bool $navigationBadge = true;

    protected bool $systemOnly = false;

    protected bool $protectSystemTemplates = false;

    /** @var (Closure(EmailTemplate): bool)|null */
    protected ?Closure $protectUsing = null;

    /** @var (Closure(): array<string, mixed>)|null */
    protected ?Closure $sampleVariablesUsing = null;

    /** @var (Closure(bool): (array{created: int, updated: int}|null|void))|null */
    protected ?Closure $syncDefaultsUsing = null;

    /** @var (Closure(Builder<EmailTemplate>): Builder<EmailTemplate>)|null */
    protected ?Closure $modifyQueryUsing = null;

    /** @var (Closure(): bool)|null */
    protected ?Closure $canAccessUsing = null;

    protected ?string $unlayerProjectId = null;

    /** @var class-string|null */
    protected static ?string $registeringCluster = null;

    /**
     * @return class-string|null
     */
    public static function getRegisteringCluster(): ?string
    {
        return static::$registeringCluster;
    }

    public function getId(): string
    {
        return 'filament-email-template';
    }

    public function register(Panel $panel): void
    {
        $cluster = $this->getCluster();

        static::$registeringCluster = $cluster;

        try {
            if ($cluster !== null && $this->cluster === null) {
                $panel->pages([$cluster]);
            }

            if ($this->shouldRegisterStudio) {
                /** @var class-string $studioPage */
                $studioPage = (string) config('filament-email-template.studio_page', EmailTemplateStudioPage::class);

                $panel->pages([$studioPage]);
            }

            if ($this->shouldRegisterResource) {
                /** @var class-string $resource */
                $resource = (string) config('filament-email-template.resource', EmailTemplateResource::class);

                $panel->resources([$resource]);
            }
        } finally {
            static::$registeringCluster = null;
        }
    }

    public function boot(Panel $panel): void
    {
        //
    }

    public static function make(): static
    {
        return app(static::class);
    }

    public static function get(): static
    {
        /** @var static $plugin */
        $plugin = filament(app(static::class)->getId());

        return $plugin;
    }

    /**
     * @param  class-string<EmailTemplate>|null  $model
     */
    public function model(?string $model): static
    {
        $this->model = $model;

        return $this;
    }

    /**
     * @return class-string<EmailTemplate>
     */
    public function getModel(): string
    {
        if ($this->model !== null) {
            return $this->model;
        }

        /** @var class-string<EmailTemplate> $model */
        $model = (string) config('filament-email-template.model', EmailTemplate::class);

        return $model;
    }

    public function useScopeColumns(bool $condition = true): static
    {
        $this->useScopeColumns = $condition;

        return $this;
    }

    public function usesScopeColumns(): bool
    {
        return $this->useScopeColumns ?? (bool) config('filament-email-template.use_scope_columns', true);
    }

    public function scopedToTenant(bool $condition = true): static
    {
        $this->scopedToTenant = $condition;

        return $this;
    }

    public function isScopedToTenant(): bool
    {
        return $this->scopedToTenant;
    }

    /**
     * @param  (Closure(): array<string, mixed>)|null  $callback
     */
    public function sampleVariablesUsing(?Closure $callback): static
    {
        $this->sampleVariablesUsing = $callback;

        return $this;
    }

    /**
     * @return array<string, mixed>
     */
    public function getSampleVariables(): array
    {
        if ($this->sampleVariablesUsing instanceof Closure) {
            return (array) ($this->sampleVariablesUsing)();
        }

        /** @var array<string, mixed> $vars */
        $vars = (array) config('filament-email-template.sample_variables', []);

        return $vars;
    }

    /**
     * @param  (Closure(bool): (array{created: int, updated: int}|null|void))|null  $callback
     */
    public function syncDefaultsUsing(?Closure $callback): static
    {
        $this->syncDefaultsUsing = $callback;

        return $this;
    }

    /**
     * @return array{created: int, updated: int}
     */
    public function syncDefaults(bool $force = false): array
    {
        if ($this->syncDefaultsUsing instanceof Closure) {
            $result = ($this->syncDefaultsUsing)($force);

            return [
                'created' => is_array($result) ? (int) $result['created'] : 0,
                'updated' => is_array($result) ? (int) $result['updated'] : 0,
            ];
        }

        return app(EmailTemplateCatalog::class)->syncDefaults($force);
    }

    /**
     * @param  (Closure(Builder<EmailTemplate>): Builder<EmailTemplate>)|null  $callback
     */
    public function modifyQueryUsing(?Closure $callback): static
    {
        $this->modifyQueryUsing = $callback;

        return $this;
    }

    /**
     * @param  Builder<EmailTemplate>  $query
     * @return Builder<EmailTemplate>
     */
    public function applyQueryModifier(Builder $query): Builder
    {
        if ($this->modifyQueryUsing instanceof Closure) {
            return ($this->modifyQueryUsing)($query);
        }

        return $query;
    }

    /**
     * @param  (Closure(): bool)|null  $callback
     */
    public function canAccessUsing(?Closure $callback): static
    {
        $this->canAccessUsing = $callback;

        return $this;
    }

    public function canAccess(): bool
    {
        if ($this->canAccessUsing instanceof Closure) {
            return (bool) ($this->canAccessUsing)();
        }

        return true;
    }

    public function registerResource(bool $condition = true): static
    {
        $this->shouldRegisterResource = $condition;

        return $this;
    }

    public function registerStudio(bool $condition = true): static
    {
        $this->shouldRegisterStudio = $condition;

        return $this;
    }

    public function useCluster(bool $condition = true): static
    {
        $this->shouldUseCluster = $condition;

        return $this;
    }

    public function shouldUseCluster(): bool
    {
        return $this->shouldUseCluster ?? (bool) config('filament-email-template.use_cluster', false);
    }

    public function defaultViewMode(string $mode): static
    {
        $this->defaultViewMode = in_array($mode, ['grid', 'list', 'table'], true) ? $mode : 'grid';

        return $this;
    }

    public function getDefaultViewMode(): string
    {
        $mode = $this->defaultViewMode ?? (string) config('filament-email-template.default_view_mode', 'grid');

        return in_array($mode, ['grid', 'list', 'table'], true) ? $mode : 'grid';
    }

    /**
     * @param  class-string|null  $cluster
     */
    public function cluster(?string $cluster): static
    {
        $this->cluster = $cluster;

        return $this;
    }

    /**
     * @return class-string|null
     */
    public function getCluster(): ?string
    {
        if (! $this->shouldUseCluster()) {
            return null;
        }

        if ($this->cluster !== null) {
            return $this->cluster;
        }

        /** @var class-string $cluster */
        $cluster = (string) config('filament-email-template.cluster', EmailTemplatesCluster::class);

        return $cluster;
    }

    public function navigationGroup(string | UnitEnum | null $group): static
    {
        $this->navigationGroup = $group;

        return $this;
    }

    public function getNavigationGroup(): string | UnitEnum | null
    {
        return $this->navigationGroup ?? config('filament-email-template.navigation.group', 'Comunicação');
    }

    public function navigationIcon(string | BackedEnum | null $icon): static
    {
        $this->navigationIcon = $icon;

        return $this;
    }

    public function getNavigationIcon(): string | BackedEnum | null
    {
        return $this->navigationIcon ?? config('filament-email-template.navigation.icon', 'heroicon-o-envelope-open');
    }

    public function navigationLabel(?string $label): static
    {
        $this->navigationLabel = $label;

        return $this;
    }

    public function getNavigationLabel(): string
    {
        return $this->navigationLabel ?? (string) config('filament-email-template.navigation.label', 'Templates de e-mail');
    }

    public function navigationSort(?int $sort): static
    {
        $this->navigationSort = $sort;

        return $this;
    }

    public function getNavigationSort(): ?int
    {
        return $this->navigationSort ?? config('filament-email-template.navigation.sort', 20);
    }

    public function navigationBadge(bool $enabled = true): static
    {
        $this->navigationBadge = $enabled;

        return $this;
    }

    public function hasNavigationBadge(): bool
    {
        return $this->navigationBadge && (bool) config('filament-email-template.navigation.badge', true);
    }

    public function systemOnly(bool $condition = true): static
    {
        $this->systemOnly = $condition;

        return $this;
    }

    public function isSystemOnly(): bool
    {
        return $this->systemOnly;
    }

    public function protectSystemTemplates(bool $condition = true): static
    {
        $this->protectSystemTemplates = $condition;

        return $this;
    }

    /**
     * @param  (Closure(EmailTemplate): bool)|null  $callback
     */
    public function protectUsing(?Closure $callback): static
    {
        $this->protectUsing = $callback;

        return $this;
    }

    public function shouldProtectSystemTemplates(): bool
    {
        return $this->protectSystemTemplates;
    }

    public function isProtectedSystemTemplate(EmailTemplate $record): bool
    {
        if ($this->protectUsing instanceof Closure) {
            return (bool) ($this->protectUsing)($record);
        }

        if (! $this->protectSystemTemplates) {
            return false;
        }

        return $record->is_system || EmailTemplateCatalog::isSystemEvent($record->event_key);
    }

    public function unlayerProjectId(?string $projectId): static
    {
        $this->unlayerProjectId = $projectId;

        return $this;
    }

    public function getUnlayerProjectId(): string
    {
        return $this->unlayerProjectId ?? (string) config('filament-email-template.unlayer_project_id', '');
    }
}
