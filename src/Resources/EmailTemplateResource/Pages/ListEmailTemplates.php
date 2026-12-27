<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages;

use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use A21ns1g4ts\FilamentEmailTemplate\Widgets\EmailTemplateStatsWidget;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListEmailTemplates extends ListRecords
{
    protected static string $resource = EmailTemplateResource::class;

    protected function getHeaderWidgets(): array
    {
        return [
            EmailTemplateStatsWidget::class,
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('syncDefaults')
                ->label('Sincronizar padrões')
                ->icon('heroicon-o-arrow-path')
                ->color('gray')
                ->action(function (): void {
                    $result = app(EmailTemplateCatalog::class)->syncDefaults();

                    Notification::make()
                        ->title('Templates sincronizados')
                        ->body("Criados: {$result['created']}. Atualizados: {$result['updated']}.")
                        ->success()
                        ->send();
                }),

            CreateAction::make(),
        ];
    }
}
