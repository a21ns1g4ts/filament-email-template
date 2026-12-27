<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Pages;

use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateRenderer;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Enums\Width;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Attributes\Url;
use UnitEnum;

class EmailTemplateStudioPage extends Page
{
    protected static bool $isDiscovered = false;

    protected static string | BackedEnum | null $navigationIcon = 'heroicon-o-sparkles';

    protected static ?string $navigationLabel = 'Template Studio';

    protected static ?string $title = 'Studio de Templates de E-mail';

    protected static ?string $slug = 'email-templates-studio';

    protected string $view = 'filament-email-template::pages.template-studio';

    /**
     * @api
     */
    #[Url(as: 'search', history: true)]
    public string $search = '';

    /**
     * @api
     */
    #[Url(as: 'event', history: true)]
    public string $selectedEvent = 'all';

    /**
     * @api
     */
    #[Url(as: 'status', history: true)]
    public string $selectedStatus = 'all';

    /**
     * @api
     */
    #[Url(as: 'view', history: true)]
    public string $viewMode = 'grid';

    /**
     * @api
     */
    public ?int $previewTemplateId = null;

    /**
     * @api
     */
    public string $viewDevice = 'desktop';

    /**
     * @api
     */
    public string $previewTab = 'preview';

    public static function getNavigationGroup(): string | UnitEnum | null
    {
        return FilamentEmailTemplatePlugin::get()->getNavigationGroup();
    }

    public static function getNavigationSort(): ?int
    {
        $sort = FilamentEmailTemplatePlugin::get()->getNavigationSort();

        return $sort !== null ? $sort - 1 : 0;
    }

    /**
     * @api
     */
    public function mount(): void
    {
        app(EmailTemplateCatalog::class)->syncDefaults();
    }

    /**
     * @return Builder<EmailTemplate>
     */
    protected function baseQuery(): Builder
    {
        /** @var class-string<EmailTemplate> $modelClass */
        $modelClass = (string) config('filament-email-template.model', EmailTemplate::class);

        /** @var Builder<EmailTemplate> $query */
        $query = $modelClass::query();

        if (FilamentEmailTemplatePlugin::get()->isSystemOnly()) {
            $query->where('scope', 'system');
        }

        return $query;
    }

    /**
     * @api
     *
     * @return array{total: int, ativos: int, padrao: int, sistema: int, envios: int}
     */
    public function getMetricsProperty(): array
    {
        $query = $this->baseQuery();
        $envios = (clone $query)->getQuery()->sum('sent_count');

        return [
            'total' => $query->getQuery()->count(),
            'ativos' => (clone $query)->where('is_active', true)->getQuery()->count(),
            'padrao' => (clone $query)->where('is_default', true)->getQuery()->count(),
            'sistema' => (clone $query)->where('is_system', true)->getQuery()->count(),
            'envios' => (int) $envios,
        ];
    }

    /**
     * @api
     *
     * @return array<string, string>
     */
    public function getEventOptionsProperty(): array
    {
        /** @var array<string, array{label?: string, description?: string, icon?: string, color?: string}> $eventLabels */
        $eventLabels = (array) config('filament-email-template.event_labels', []);

        $options = [];
        foreach ($eventLabels as $key => $meta) {
            if ($key === 'geral') {
                continue;
            }

            $options[$key] = (string) ($meta['label'] ?? Str::title(str_replace(['_', '.'], ' ', $key)));
        }

        $existingKeys = $this->baseQuery()
            ->whereNotNull('event_key')
            ->where('event_key', '!=', '')
            ->distinct()
            ->orderBy('event_key')
            ->pluck('event_key');

        foreach ($existingKeys as $key) {
            $eventKey = (string) $key;
            if (! isset($options[$eventKey])) {
                $options[$eventKey] = Str::title(str_replace(['_', '.'], ' ', $eventKey));
            }
        }

        return $options;
    }

    /**
     * @api
     *
     * @return Collection<int|string, array{key: string, label: string, description: string, icon: string, color: string, templates: \Illuminate\Database\Eloquent\Collection<int, EmailTemplate>, has_default: bool}>
     */
    public function getSectionsProperty(): Collection
    {
        $query = $this->baseQuery()
            ->when(filled($this->search), function (Builder $q): void {
                $term = '%' . Str::lower($this->search) . '%';
                $q->where(function (Builder $sub) use ($term): void {
                    $sub->whereRaw('LOWER(name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(subject) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(slug) LIKE ?', [$term]);
                });
            })
            ->when($this->selectedEvent !== 'all', function (Builder $q): void {
                $q->where('event_key', $this->selectedEvent);
            })
            ->when($this->selectedStatus === 'padrao', fn (Builder $q): Builder => $q->where('is_default', true))
            ->when($this->selectedStatus === 'ativo', fn (Builder $q): Builder => $q->where('is_active', true))
            ->when($this->selectedStatus === 'inativo', fn (Builder $q): Builder => $q->where('is_active', false));

        $query->orderByDesc('is_default')->orderBy('name');

        $templates = $query->get();

        /** @var array<string, array{label?: string, description?: string, icon?: string, color?: string}> $eventLabels */
        $eventLabels = (array) config('filament-email-template.event_labels', []);

        return $templates
            ->groupBy(fn (EmailTemplate $t): string => filled($t->event_key) ? (string) $t->event_key : 'geral')
            ->map(function ($items, $key) use ($eventLabels): array {
                $eventKey = (string) $key;
                $meta = $eventLabels[$eventKey] ?? [];

                /** @var array{key: string, label: string, description: string, icon: string, color: string, templates: \Illuminate\Database\Eloquent\Collection<int, EmailTemplate>, has_default: bool} $section */
                $section = [
                    'key' => $eventKey,
                    'label' => (string) ($meta['label'] ?? Str::title(str_replace(['_', '.'], ' ', $eventKey))),
                    'description' => (string) ($meta['description'] ?? 'Notificações associadas a este evento.'),
                    'icon' => (string) ($meta['icon'] ?? 'heroicon-o-envelope'),
                    'color' => (string) ($meta['color'] ?? 'info'),
                    'templates' => $items,
                    'has_default' => $items->contains('is_default', true),
                ];

                return $section;
            });
    }

    /**
     * @api
     */
    public function openPreview(int $id): void
    {
        $this->previewTemplateId = $id;
        $this->previewTab = 'preview';
        $this->viewDevice = 'desktop';
    }

    /**
     * @api
     */
    public function closePreview(): void
    {
        $this->previewTemplateId = null;
    }

    /**
     * @api
     */
    public function getActivePreviewTemplate(): ?EmailTemplate
    {
        if ($this->previewTemplateId === null || $this->previewTemplateId === 0) {
            return null;
        }

        return $this->baseQuery()->find($this->previewTemplateId);
    }

    /**
     * @api
     */
    public function getRenderedPreviewHtmlProperty(): string
    {
        $template = $this->getActivePreviewTemplate();
        if (! $template instanceof EmailTemplate) {
            return '';
        }

        /** @var array<string, mixed> $sampleVars */
        $sampleVars = (array) config('filament-email-template.sample_variables', []);
        $renderedBody = app(EmailTemplateRenderer::class)->render($template, $sampleVars);

        return view('filament-email-template::mail.templated-email', ['renderedHtml' => $renderedBody])->render();
    }

    /**
     * @api
     */
    public function getRenderedPreviewSubjectProperty(): string
    {
        $template = $this->getActivePreviewTemplate();
        if (! $template instanceof EmailTemplate) {
            return '';
        }

        /** @var array<string, mixed> $sampleVars */
        $sampleVars = (array) config('filament-email-template.sample_variables', []);

        return app(EmailTemplateRenderer::class)->renderString(
            filled($template->subject) ? (string) $template->subject : $template->name,
            $sampleVars,
        );
    }

    /**
     * @api
     */
    public function toggleAtivo(int $id): void
    {
        /** @var EmailTemplate $template */
        $template = $this->baseQuery()->findOrFail($id);

        if ($template->is_default && $template->is_active) {
            Notification::make()
                ->title('Ação restrita')
                ->body('O template padrão vigente não pode ser inativado. Defina outro template como padrão antes.')
                ->warning()
                ->send();

            return;
        }

        $template->update(['is_active' => ! $template->is_active]);

        Notification::make()
            ->title($template->is_active ? 'Template ativado!' : 'Template pausado!')
            ->success()
            ->send();
    }

    /**
     * @api
     */
    public function setDefault(int $id): void
    {
        /** @var EmailTemplate $template */
        $template = $this->baseQuery()->findOrFail($id);
        if (blank($template->event_key)) {
            return;
        }

        DB::transaction(function () use ($template): void {
            app(EmailTemplateCatalog::class)->setDefault($template);
            $template->forceFill(['is_active' => true])->save();
        });

        Notification::make()
            ->title('Template Padrão Definido')
            ->body("[{$template->name}] agora é o modelo padrão para [{$template->event_key}].")
            ->success()
            ->send();
    }

    /**
     * @api
     */
    public function cloneTemplate(int $id): void
    {
        /** @var EmailTemplate $template */
        $template = $this->baseQuery()->findOrFail($id);

        $clone = $template->replicate([
            'slug',
            'sent_count',
            'last_tested_at',
            'created_at',
            'updated_at',
        ]);
        $clone->name = "{$template->name} (Cópia)";
        $clone->slug = Str::slug($template->slug . '-copia-' . Str::lower(Str::random(4)));
        $clone->is_system = false;
        $clone->is_default = false;
        $clone->sent_count = 0;
        $clone->last_tested_at = null;
        $clone->save();

        Notification::make()
            ->title('Template Duplicado!')
            ->body("Novo modelo [{$clone->name}] disponível para edição.")
            ->success()
            ->send();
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
                    app(EmailTemplateCatalog::class)->syncDefaults(true);

                    Notification::make()
                        ->title('Catálogo Sincronizado')
                        ->body('Modelos padrão do sistema sincronizados.')
                        ->success()
                        ->send();
                }),
        ];
    }
}
