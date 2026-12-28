<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Clusters;

use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use BackedEnum;
use Filament\Clusters\Cluster;
use Filament\Pages\Enums\SubNavigationPosition;
use UnitEnum;

class EmailTemplatesCluster extends Cluster
{
    protected static bool $isDiscovered = false;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    protected static ?string $slug = 'email-templates';

    public static function getNavigationIcon(): string | BackedEnum | null
    {
        return FilamentEmailTemplatePlugin::get()->getNavigationIcon();
    }

    public static function getNavigationGroup(): string | UnitEnum | null
    {
        return FilamentEmailTemplatePlugin::get()->getNavigationGroup();
    }

    public static function getNavigationLabel(): string
    {
        return (string) config('filament-email-template.studio.cluster_label', 'E-mails');
    }

    public static function getClusterBreadcrumb(): ?string
    {
        return (string) config('filament-email-template.studio.cluster_breadcrumb', 'E-mails');
    }

    public function getTitle(): string
    {
        return (string) config('filament-email-template.studio.cluster_title', 'Templates de E-mail');
    }

    public static function getNavigationSort(): ?int
    {
        return FilamentEmailTemplatePlugin::get()->getNavigationSort();
    }
}
