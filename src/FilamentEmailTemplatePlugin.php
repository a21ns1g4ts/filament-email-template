<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate;

use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Pages\EmailTemplateStudioPage;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use BackedEnum;
use Filament\Contracts\Plugin;
use Filament\Panel;
use UnitEnum;

class FilamentEmailTemplatePlugin implements Plugin
{
    protected bool $shouldRegisterResource = true;

    protected bool $shouldRegisterStudio = true;

    protected string | UnitEnum | null $navigationGroup = null;

    protected string | BackedEnum | null $navigationIcon = null;

    protected ?string $navigationLabel = null;

    protected ?int $navigationSort = null;

    protected bool $navigationBadge = true;

    protected bool $systemOnly = false;

    protected bool $protectSystemTemplates = false;

    protected ?string $unlayerProjectId = null;

    public function getId(): string
    {
        return 'filament-email-template';
    }

    public function register(Panel $panel): void
    {
        if ($this->shouldRegisterResource) {
            /** @var class-string $resource */
            $resource = (string) config('filament-email-template.resource', EmailTemplateResource::class);

            $panel->resources([$resource]);
        }

        if ($this->shouldRegisterStudio) {
            /** @var class-string $studioPage */
            $studioPage = (string) config('filament-email-template.studio_page', EmailTemplateStudioPage::class);

            $panel->pages([$studioPage]);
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

    public function shouldProtectSystemTemplates(): bool
    {
        return $this->protectSystemTemplates;
    }

    public function isProtectedSystemTemplate(EmailTemplate $record): bool
    {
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
