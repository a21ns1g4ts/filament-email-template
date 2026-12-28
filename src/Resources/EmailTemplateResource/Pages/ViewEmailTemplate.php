<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages;

use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Mail\TemplatedEmailMail;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;

/**
 * @property EmailTemplate $record
 */
class ViewEmailTemplate extends ViewRecord
{
    protected static string $resource = EmailTemplateResource::class;

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('sendTest')
                ->label('Enviar Teste')
                ->icon('heroicon-o-paper-airplane')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Disparar E-mail de Teste')
                ->modalDescription('Um e-mail com variáveis de demonstração será enviado para a caixa informada.')
                ->schema([
                    TextInput::make('test_email')
                        ->label('E-mail de Destino')
                        ->email()
                        ->default(function (): ?string {
                            $email = data_get(Auth::user(), 'email');

                            return is_string($email) ? $email : null;
                        })
                        ->required(),
                ])
                ->action(function (EmailTemplate $record, array $data): void {
                    $target = trim((string) ($data['test_email'] ?? ''));
                    if ($target === '') {
                        return;
                    }

                    $sampleVars = FilamentEmailTemplatePlugin::get()->getSampleVariables();

                    try {
                        Mail::to($target)->send(new TemplatedEmailMail($record, $sampleVars));
                        $record->updateQuietly(['last_tested_at' => now()]);

                        Notification::make()
                            ->title('E-mail de teste enviado!')
                            ->body("Mensagem enviada com sucesso para {$target}.")
                            ->success()
                            ->send();
                    } catch (\Throwable $e) {
                        Notification::make()
                            ->title('Falha no envio de teste')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('designer')
                ->label('Designer Visual (Unlayer)')
                ->icon('heroicon-o-paint-brush')
                ->color('primary')
                ->url(fn (EmailTemplate $record): string => EmailTemplateResource::getUrl('designer', ['record' => $record]))
                ->hidden(fn (EmailTemplate $record): bool => FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record)),

            EditAction::make()
                ->hidden(fn (EmailTemplate $record): bool => FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record)),
        ];
    }
}
