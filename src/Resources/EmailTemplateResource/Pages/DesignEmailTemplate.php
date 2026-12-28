<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages;

use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Mail\TemplatedEmailMail;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use A21ns1g4ts\FilamentEmailTemplate\Services\UnlayerDesignCompiler;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Support\Enums\Width;
use Illuminate\Support\Facades\Mail;

/**
 * @property EmailTemplate $record
 */
class DesignEmailTemplate extends Page
{
    use InteractsWithRecord;

    protected static string $resource = EmailTemplateResource::class;

    protected string $view = 'filament-email-template::pages.unlayer-designer';

    public function mount(int | string $record): void
    {
        /** @var EmailTemplate $resolved */
        $resolved = $this->resolveRecord($record);
        $this->record = $resolved;

        if (FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($resolved)) {
            Notification::make()
                ->title('Template de Sistema Protegido')
                ->body('Modelos de sistema são gerenciados centralmente e não podem ser editados neste painel.')
                ->warning()
                ->persistent()
                ->send();

            $this->redirect(EmailTemplateResource::getUrl('view', ['record' => $this->record]));
        }
    }

    public function getUnlayerTranslationsJson(): string
    {
        $appPath = base_path('lang/unlayer/pt-BR.json');
        if (file_exists($appPath)) {
            return (string) file_get_contents($appPath);
        }

        $packagePath = dirname(__DIR__, 4) . '/resources/lang/unlayer/pt-BR.json';
        if (file_exists($packagePath)) {
            return (string) file_get_contents($packagePath);
        }

        return '{}';
    }

    public function getTitle(): string
    {
        return "Designer Visual: {$this->record->name}";
    }

    public function getMaxContentWidth(): Width
    {
        return Width::Full;
    }

    public function getUnlayerProjectId(): string
    {
        return FilamentEmailTemplatePlugin::get()->getUnlayerProjectId();
    }

    /**
     * @param  array<string, mixed>  $design
     */
    public function saveTemplate(array $design, string $html): void
    {
        $this->record->update([
            'design' => $design,
            'html' => $html,
        ]);

        Notification::make()
            ->title('Template salvo com sucesso!')
            ->body('O design em blocos e o HTML compilado foram salvos.')
            ->success()
            ->send();
    }

    public function getInitialDesignJson(): string
    {
        $design = null;

        if ($this->record->hasDesign()) {
            $design = $this->record->design;
        } elseif (filled($this->record->event_key)) {
            $design = EmailTemplateCatalog::loadBaseTemplateFile((string) $this->record->event_key);
        }

        if ($design === null && filled($this->record->html)) {
            $design = UnlayerDesignCompiler::designFromHtml((string) $this->record->html);
        }

        if ($design === null || $design === []) {
            return 'null';
        }

        return (string) json_encode($design, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    /**
     * @return array<string, array{name: string, value: string}>
     */
    public function getMergeTags(): array
    {
        /** @var array<string, string> $tags */
        $tags = (array) config('filament-email-template.merge_tags', []);
        $result = [];

        foreach ($tags as $key => $label) {
            $result[$key] = [
                'name' => $label,
                'value' => "{{ {$key} }}",
            ];
        }

        return $result;
    }

    public function saveToBaseFile(): void
    {
        if (blank($this->record->event_key)) {
            Notification::make()
                ->title('Chave do evento não definida')
                ->warning()
                ->send();

            return;
        }

        if (! $this->record->hasDesign()) {
            Notification::make()
                ->title('Design vazio')
                ->body('Salve as alterações no editor antes de exportar para o arquivo base.')
                ->warning()
                ->send();

            return;
        }

        $saved = EmailTemplateCatalog::saveBaseTemplateFile(
            (string) $this->record->event_key,
            $this->record->design ?? [],
        );

        Notification::make()
            ->title('Arquivo base atualizado!')
            ->body("Salvo em {$saved['filename']} ({$saved['bytes']} bytes).")
            ->success()
            ->send();
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('backToEdit')
                ->label('Editar metadados')
                ->icon('heroicon-o-pencil-square')
                ->color('gray')
                ->url(fn (): string => EmailTemplateResource::getUrl('edit', ['record' => $this->record])),

            Action::make('saveBaseFile')
                ->label('Salvar JSON base')
                ->icon('heroicon-o-document-arrow-down')
                ->color('gray')
                ->visible(fn (): bool => filled($this->record->event_key))
                ->action('saveToBaseFile'),

            Action::make('sendTest')
                ->label('Enviar teste')
                ->icon('heroicon-o-paper-airplane')
                ->color('info')
                ->form([
                    TextInput::make('email')
                        ->label('Destinatário')
                        ->email()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    Mail::to((string) $data['email'])->send(new TemplatedEmailMail($this->record, FilamentEmailTemplatePlugin::get()->getSampleVariables()));
                    $this->record->forceFill(['last_tested_at' => now()])->save();

                    Notification::make()
                        ->title('E-mail de teste enviado!')
                        ->success()
                        ->send();
                }),
        ];
    }
}
