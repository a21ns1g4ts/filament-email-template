<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Pages;

use A21ns1g4ts\FilamentEmailTemplate\Clusters\EmailTemplatesCluster;
use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Pages\Concerns\InteractsWithEmailTemplateStudio;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Filament\Notifications\Notification;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use UnitEnum;

class EmailTemplateStudioPage extends Page
{
    use InteractsWithEmailTemplateStudio;

    protected static bool $isDiscovered = false;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $slug = 'studio';

    protected string $view = 'filament-email-template::pages.template-studio';

    public static function getCluster(): ?string
    {
        if (($registering = FilamentEmailTemplatePlugin::getRegisteringCluster()) !== null) {
            return $registering;
        }

        $panel = Filament::getCurrentPanel();
        if ($panel !== null && $panel->hasPlugin('filament-email-template')) {
            /** @var FilamentEmailTemplatePlugin $plugin */
            $plugin = $panel->getPlugin('filament-email-template');

            return $plugin->getCluster();
        }

        if (! config('filament-email-template.use_cluster', false)) {
            return null;
        }

        /** @var class-string $cluster */
        $cluster = (string) config('filament-email-template.cluster', EmailTemplatesCluster::class);

        return $cluster;
    }

    public static function getNavigationLabel(): string
    {
        return (string) config('filament-email-template.studio.navigation_label', 'Template Studio');
    }

    public function getTitle(): string
    {
        return (string) config('filament-email-template.studio.title', 'Studio de Templates de E-mail');
    }

    public static function getNavigationGroup(): string | UnitEnum | null
    {
        if (static::getCluster() !== null) {
            return null;
        }

        return FilamentEmailTemplatePlugin::get()->getNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        if (static::getCluster() !== null) {
            return 0;
        }

        $sort = FilamentEmailTemplatePlugin::get()->getNavigationSort();

        return $sort !== null ? $sort - 1 : 0;
    }

    public function getSubNavigation(): array
    {
        $cluster = static::getCluster();
        if ($cluster === null) {
            return parent::getSubNavigation();
        }

        return $this->generateNavigationItems($cluster::getClusteredComponents());
    }

    /**
     * @api
     */
    public function mount(): void
    {
        FilamentEmailTemplatePlugin::get()->syncDefaults();
    }

    /**
     * @api
     */
    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('createTemplate')
                ->label('Novo Template')
                ->icon('heroicon-o-plus')
                ->color('primary')
                ->url(EmailTemplateResource::getUrl('create')),

            Action::make('syncDefaults')
                ->label('Sincronizar Padrões')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (): void {
                    FilamentEmailTemplatePlugin::get()->syncDefaults(true);

                    Notification::make()
                        ->title('Catálogo Sincronizado')
                        ->body('Modelos padrão do sistema sincronizados.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
