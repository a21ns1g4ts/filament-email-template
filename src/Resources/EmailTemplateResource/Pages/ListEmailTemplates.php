<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages;

use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Pages\Concerns\InteractsWithEmailTemplateStudio;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;
use Filament\Support\Enums\Width;
use Illuminate\Contracts\Support\Htmlable;

class ListEmailTemplates extends ListRecords
{
    use InteractsWithEmailTemplateStudio;

    protected static string $resource = EmailTemplateResource::class;

    protected string $view = 'filament-email-template::pages.template-studio';

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    public function getTitle(): string | Htmlable
    {
        return (string) config('filament-email-template.studio.title', 'Studio de Templates de E-mail');
    }

    public function mount(): void
    {
        parent::mount();

        if (! request()->query->has('view')) {
            $this->viewMode = FilamentEmailTemplatePlugin::get()->getDefaultViewMode();
        }

        FilamentEmailTemplatePlugin::get()->syncDefaults();
    }

    public function getSubNavigation(): array
    {
        $cluster = EmailTemplateResource::getCluster();
        if ($cluster === null) {
            return parent::getSubNavigation();
        }

        return $this->generateNavigationItems($cluster::getClusteredComponents());
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncDefaults')
                ->label('Sincronizar Modelos Padrão')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (): void {
                    $result = FilamentEmailTemplatePlugin::get()->syncDefaults(true);

                    Notification::make()
                        ->title('Modelos sincronizados')
                        ->body("Criados: {$result['created']}. Atualizados: {$result['updated']}.")
                        ->success()
                        ->send();
                }),

            CreateAction::make()
                ->label('Novo Template'),
        ];
    }
}
