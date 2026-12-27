<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages;

use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEmailTemplate extends EditRecord
{
    protected static string $resource = EmailTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('designer')
                ->label('Abrir Designer Visual')
                ->icon('heroicon-o-paint-brush')
                ->color('primary')
                ->url(fn (): string => EmailTemplateResource::getUrl('designer', ['record' => $this->record])),

            DeleteAction::make(),
        ];
    }
}
