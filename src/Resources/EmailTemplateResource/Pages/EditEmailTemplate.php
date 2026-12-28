<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages;

use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Enums\Width;

/**
 * @property EmailTemplate $record
 */
class EditEmailTemplate extends EditRecord
{
    protected static string $resource = EmailTemplateResource::class;

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    public function mount(int | string $record): void
    {
        parent::mount($record);

        if (FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($this->record)) {
            Notification::make()
                ->title('Template de Sistema Protegido')
                ->body('Modelos de sistema são gerenciados centralmente e não podem ser editados neste painel.')
                ->warning()
                ->persistent()
                ->send();

            $this->redirect(EmailTemplateResource::getUrl('view', ['record' => $this->record]));
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('designer')
                ->label('Abrir Designer Visual')
                ->icon('heroicon-o-paint-brush')
                ->color('primary')
                ->url(fn (): string => EmailTemplateResource::getUrl('designer', ['record' => $this->record]))
                ->hidden(fn (): bool => FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($this->record)),

            DeleteAction::make()
                ->hidden(fn (): bool => FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($this->record)),
        ];
    }
}
