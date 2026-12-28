<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Resources;

use A21ns1g4ts\FilamentEmailTemplate\Clusters\EmailTemplatesCluster;
use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Mail\TemplatedEmailMail;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateRenderer;
use A21ns1g4ts\FilamentEmailTemplate\Services\HtmlBeautifierService;
use A21ns1g4ts\FilamentEmailTemplate\Services\UnlayerDesignCompiler;
use A21ns1g4ts\FilamentEmailTemplate\Widgets\EmailTemplateStatsWidget;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Facades\Filament;
use Filament\Forms\Components\CodeEditor;
use Filament\Forms\Components\CodeEditor\Enums\Language;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ViewField;
use Filament\Infolists\Components\TextEntry;
use Filament\Notifications\Notification;
use Filament\Pages\Enums\SubNavigationPosition;
use Filament\Panel;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Schema;
use Filament\Support\Enums\FontWeight;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use UnitEnum;

class EmailTemplateResource extends Resource
{
    protected static bool $isDiscovered = false;

    protected static ?SubNavigationPosition $subNavigationPosition = SubNavigationPosition::Start;

    protected static ?string $modelLabel = 'template de e-mail';

    protected static ?string $pluralModelLabel = 'templates de e-mail';

    protected static ?string $breadcrumb = 'Modelos';

    protected static ?string $slug = 'email-templates';

    public static function getSlug(?Panel $panel = null): string
    {
        if (static::getCluster() !== null) {
            return 'modelos';
        }

        return static::$slug ?? 'email-templates';
    }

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

    public static function getModel(): string
    {
        $panel = Filament::getCurrentPanel();
        if ($panel !== null && $panel->hasPlugin('filament-email-template')) {
            /** @var FilamentEmailTemplatePlugin $plugin */
            $plugin = $panel->getPlugin('filament-email-template');

            return $plugin->getModel();
        }

        /** @var class-string<EmailTemplate> $model */
        $model = (string) config('filament-email-template.model', EmailTemplate::class);

        return $model;
    }

    public static function isScopedToTenant(): bool
    {
        $panel = Filament::getCurrentPanel();
        if ($panel !== null && $panel->hasPlugin('filament-email-template')) {
            /** @var FilamentEmailTemplatePlugin $plugin */
            $plugin = $panel->getPlugin('filament-email-template');

            return $plugin->isScopedToTenant();
        }

        return false;
    }

    public static function canAccess(): bool
    {
        $panel = Filament::getCurrentPanel();
        if ($panel !== null && $panel->hasPlugin('filament-email-template')) {
            /** @var FilamentEmailTemplatePlugin $plugin */
            $plugin = $panel->getPlugin('filament-email-template');

            if (! $plugin->canAccess()) {
                return false;
            }
        }

        return parent::canAccess();
    }

    public static function getNavigationGroup(): string | UnitEnum | null
    {
        if (static::getCluster() !== null) {
            return null;
        }

        return FilamentEmailTemplatePlugin::get()->getNavigationGroup();
    }

    public static function getNavigationIcon(): string | BackedEnum | null
    {
        if (static::getCluster() !== null) {
            return 'heroicon-o-envelope';
        }

        return FilamentEmailTemplatePlugin::get()->getNavigationIcon();
    }

    public static function getNavigationLabel(): string
    {
        if (static::getCluster() !== null) {
            return (string) config('filament-email-template.studio.resource_label', 'Modelos de E-mail');
        }

        return FilamentEmailTemplatePlugin::get()->getNavigationLabel();
    }

    public static function getNavigationSort(): ?int
    {
        if (static::getCluster() !== null) {
            return 1;
        }

        return FilamentEmailTemplatePlugin::get()->getNavigationSort();
    }

    public static function getNavigationBadge(): ?string
    {
        if (! FilamentEmailTemplatePlugin::get()->hasNavigationBadge()) {
            return null;
        }

        return (string) static::getEloquentQuery()->count();
    }

    /**
     * @return Builder<EmailTemplate>
     */
    public static function getEloquentQuery(): Builder
    {
        /** @var Builder<EmailTemplate> $query */
        $query = parent::getEloquentQuery();

        $plugin = FilamentEmailTemplatePlugin::get();

        if ($plugin->isSystemOnly()) {
            if ($plugin->usesScopeColumns()) {
                $query->where('scope', 'system');
            } else {
                $query->where(function (Builder $q): void {
                    $q->where('is_system', true);

                    $systemEvents = EmailTemplateCatalog::systemEvents();
                    if ($systemEvents !== []) {
                        $q->orWhereIn('event_key', $systemEvents);
                    }
                });
            }
        }

        return $plugin->applyQueryModifier($query);
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['name', 'slug', 'subject', 'event_key'];
    }

    public static function getWidgets(): array
    {
        return [
            EmailTemplateStatsWidget::class,
        ];
    }

    public static function form(Schema $schema): Schema
    {
        /** @var array<string, string> $categories */
        $categories = (array) config('filament-email-template.categories', []);
        /** @var array<string, string> $statuses */
        $statuses = (array) config('filament-email-template.statuses', []);

        return $schema
            ->components([
                Tabs::make('EmailTemplateTabs')
                    ->columnSpanFull()
                    ->disabled(fn (?EmailTemplate $record): bool => $record instanceof EmailTemplate && FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record))
                    ->tabs([
                        Tabs\Tab::make('Conteúdo')
                            ->icon('heroicon-o-code-bracket')
                            ->schema([
                                Grid::make(['default' => 1, 'md' => 2])
                                    ->schema([
                                        TextInput::make('subject')
                                            ->label('Assunto')
                                            ->required()
                                            ->maxLength(255),

                                        TextInput::make('preview_text')
                                            ->label('Preheader')
                                            ->maxLength(255),
                                    ]),

                                ViewField::make('tags_bar')
                                    ->hiddenLabel()
                                    ->view('filament-email-template::components.variable-tags-bar'),

                                CodeEditor::make('html')
                                    ->label('HTML Compilado')
                                    ->language(Language::Html)
                                    ->wrap()
                                    ->columnSpanFull()
                                    ->formatStateUsing(fn (?string $state): ?string => filled($state) ? app(HtmlBeautifierService::class)->format($state) : $state)
                                    ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? app(HtmlBeautifierService::class)->minify($state) : $state)
                                    ->hintActions([
                                        Action::make('formatHtml')
                                            ->label('Formatar')
                                            ->icon('heroicon-o-sparkles')
                                            ->color('info')
                                            ->action(function (callable $get, callable $set): void {
                                                $raw = $get('html');
                                                if (! is_string($raw) || blank($raw)) {
                                                    return;
                                                }

                                                $set('html', app(HtmlBeautifierService::class)->format($raw));
                                            }),

                                        Action::make('compileBlocks')
                                            ->label('Recompilar blocos')
                                            ->icon('heroicon-o-arrow-path')
                                            ->color('gray')
                                            ->visible(fn (?EmailTemplate $record): bool => $record instanceof EmailTemplate && $record->hasDesign())
                                            ->action(function (callable $set, ?EmailTemplate $record): void {
                                                if (! $record instanceof EmailTemplate || ! $record->hasDesign()) {
                                                    return;
                                                }

                                                $compiled = app(UnlayerDesignCompiler::class)->compile($record->design ?? [], $record->subject ?? $record->name);
                                                $set('html', app(HtmlBeautifierService::class)->format($compiled));

                                                Notification::make()
                                                    ->title('HTML recompilado a partir dos blocos')
                                                    ->success()
                                                    ->send();
                                            }),

                                        Action::make('openDesigner')
                                            ->label('Designer Visual')
                                            ->icon('heroicon-o-paint-brush')
                                            ->color('primary')
                                            ->url(fn (?EmailTemplate $record): ?string => $record instanceof EmailTemplate ? static::getUrl('designer', ['record' => $record]) : null)
                                            ->visible(fn (?EmailTemplate $record): bool => $record instanceof EmailTemplate && ! FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record)),

                                        Action::make('restoreDefault')
                                            ->label('Restaurar Padrão')
                                            ->icon('heroicon-o-arrow-path')
                                            ->color('gray')
                                            ->requiresConfirmation()
                                            ->modalHeading('Restaurar Template Padrão')
                                            ->modalDescription('Deseja substituir o conteúdo atual pelo template padrão em blocos deste evento?')
                                            ->visible(fn (?EmailTemplate $record): bool => $record instanceof EmailTemplate && filled($record->event_key) && ! FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record))
                                            ->action(function (callable $set, ?EmailTemplate $record): void {
                                                if (! $record instanceof EmailTemplate || blank($record->event_key)) {
                                                    return;
                                                }

                                                $definition = collect(app(EmailTemplateCatalog::class)->definitions())
                                                    ->firstWhere('key', $record->event_key);

                                                if (! is_array($definition)) {
                                                    Notification::make()
                                                        ->title('Padrão não encontrado')
                                                        ->warning()
                                                        ->send();

                                                    return;
                                                }

                                                $record->update([
                                                    'subject' => $definition['subject'],
                                                    'preview_text' => $definition['preview_text'],
                                                    'design' => $definition['design'],
                                                    'html' => $definition['html'],
                                                ]);

                                                $set('subject', $definition['subject']);
                                                $set('preview_text', $definition['preview_text']);
                                                $set('html', app(HtmlBeautifierService::class)->format((string) $definition['html']));

                                                Notification::make()
                                                    ->title('Template restaurado!')
                                                    ->success()
                                                    ->send();
                                            }),
                                    ]),
                            ]),

                        Tabs\Tab::make('Prévia ao Vivo')
                            ->icon('heroicon-o-eye')
                            ->schema([
                                ViewField::make('live_preview')
                                    ->hiddenLabel()
                                    ->view('filament-email-template::components.live-preview-tab'),
                            ]),

                        Tabs\Tab::make('Dicionário')
                            ->icon('heroicon-o-book-open')
                            ->schema([
                                ViewField::make('dictionary')
                                    ->hiddenLabel()
                                    ->view('filament-email-template::components.dictionary-tab'),
                            ]),

                        Tabs\Tab::make('Configurações')
                            ->icon('heroicon-o-cog-6-tooth')
                            ->schema([
                                Section::make('Identificação')
                                    ->schema([
                                        Grid::make(['default' => 1, 'md' => 2])
                                            ->schema([
                                                TextInput::make('name')
                                                    ->label('Nome')
                                                    ->required()
                                                    ->maxLength(255)
                                                    ->live(onBlur: true)
                                                    ->afterStateUpdated(function (?string $state, callable $set, ?EmailTemplate $record): void {
                                                        if ($record === null && filled($state)) {
                                                            $set('slug', Str::slug($state));
                                                        }
                                                    }),

                                                TextInput::make('slug')
                                                    ->label('Slug')
                                                    ->required()
                                                    ->maxLength(255),

                                                TextInput::make('event_key')
                                                    ->label('Chave do evento')
                                                    ->maxLength(255)
                                                    ->helperText('Ex: auth.email-verification, auth.password-reset, billing.paid'),

                                                Select::make('category')
                                                    ->label('Categoria')
                                                    ->options($categories)
                                                    ->required()
                                                    ->default('system'),

                                                Select::make('status')
                                                    ->label('Status')
                                                    ->options($statuses)
                                                    ->required()
                                                    ->default('published'),

                                                Select::make('scope')
                                                    ->label('Escopo')
                                                    ->options([
                                                        'system' => 'Sistema (global)',
                                                        'app' => 'App / Tenant',
                                                    ])
                                                    ->default('system')
                                                    ->visible(fn (): bool => FilamentEmailTemplatePlugin::get()->usesScopeColumns())
                                                    ->dehydrated(fn (): bool => FilamentEmailTemplatePlugin::get()->usesScopeColumns()),
                                            ]),

                                        Textarea::make('description')
                                            ->label('Descrição')
                                            ->rows(2)
                                            ->columnSpanFull(),

                                        Grid::make(['default' => 1, 'md' => 3])
                                            ->schema([
                                                Toggle::make('is_active')
                                                    ->label('Ativo')
                                                    ->default(true),

                                                Toggle::make('is_default')
                                                    ->label('Padrão do evento')
                                                    ->default(false),

                                                Toggle::make('is_system')
                                                    ->label('Template de sistema')
                                                    ->default(false),
                                            ]),
                                    ]),
                            ]),
                    ]),
            ]);
    }

    public static function infolist(Schema $schema): Schema
    {
        /** @var array<string, string> $categories */
        $categories = (array) config('filament-email-template.categories', []);
        /** @var array<string, array{label?: string}> $eventLabels */
        $eventLabels = (array) config('filament-email-template.event_labels', []);

        return $schema
            ->columns(1)
            ->components([
                Section::make('Informações Gerais')
                    ->icon('heroicon-o-information-circle')
                    ->columnSpanFull()
                    ->schema([
                        Grid::make(['default' => 1, 'sm' => 2, 'md' => 4])
                            ->schema([
                                TextEntry::make('name')
                                    ->label('Nome do Template')
                                    ->weight(FontWeight::Bold)
                                    ->columnSpan(['default' => 1, 'sm' => 2, 'md' => 2]),

                                TextEntry::make('slug')
                                    ->label('Slug / Chave')
                                    ->copyable()
                                    ->copyMessage('Slug copiado!')
                                    ->extraAttributes(['class' => 'font-mono'])
                                    ->columnSpan(['default' => 1, 'sm' => 2, 'md' => 2]),

                                TextEntry::make('event_key')
                                    ->label('Evento Associado')
                                    ->badge()
                                    ->color('info')
                                    ->icon('heroicon-m-bolt')
                                    ->placeholder('Sem evento vinculado')
                                    ->formatStateUsing(function (?string $state) use ($eventLabels): string {
                                        if ($state === null || $state === '') {
                                            return '-';
                                        }

                                        $label = $eventLabels[$state]['label'] ?? null;

                                        return is_string($label) && $label !== '' ? "{$label} ({$state})" : $state;
                                    }),

                                TextEntry::make('category')
                                    ->label('Categoria')
                                    ->badge()
                                    ->formatStateUsing(fn (?string $state): string => $categories[$state ?? ''] ?? (string) $state),

                                TextEntry::make('subject')
                                    ->label('Assunto')
                                    ->columnSpan(['default' => 1, 'sm' => 2, 'md' => 2]),

                                TextEntry::make('preview_text')
                                    ->label('Preheader')
                                    ->placeholder('Não configurado')
                                    ->columnSpan(['default' => 1, 'sm' => 2, 'md' => 4]),
                            ]),
                    ]),

                Section::make('Visualização do Template')
                    ->icon('heroicon-o-envelope-open')
                    ->collapsible()
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('html_preview')
                            ->hiddenLabel()
                            ->state(fn (EmailTemplate $record): string => $record->html ?? '')
                            ->formatStateUsing(function (?string $state): string {
                                if (blank($state)) {
                                    return '<div class="p-6 text-gray-500 italic text-center">Nenhum conteúdo HTML cadastrado.</div>';
                                }

                                $renderer = app(EmailTemplateRenderer::class);
                                $sampleVars = FilamentEmailTemplatePlugin::get()->getSampleVariables();
                                $rendered = $renderer->renderString($state, $sampleVars);

                                return '<div class="flex justify-center p-6 bg-gray-100 dark:bg-gray-950 rounded-xl border border-gray-200 dark:border-gray-800">'
                                    . '<div class="w-full max-w-[650px] bg-white text-gray-900 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">'
                                    . $rendered
                                    . '</div></div>';
                            })
                            ->html(),
                    ]),

                Section::make('Código HTML do Template')
                    ->icon('heroicon-o-code-bracket')
                    ->collapsible()
                    ->collapsed()
                    ->columnSpanFull()
                    ->schema([
                        TextEntry::make('html')
                            ->hiddenLabel()
                            ->copyable()
                            ->copyMessage('Código HTML copiado!')
                            ->formatStateUsing(fn (?string $state): ?string => filled($state) ? app(HtmlBeautifierService::class)->format($state) : $state)
                            ->extraAttributes([
                                'class' => 'max-h-96 overflow-y-auto whitespace-pre-wrap font-mono text-xs p-4 bg-gray-50 dark:bg-gray-900 rounded-lg border border-gray-200 dark:border-gray-800 text-gray-800 dark:text-gray-200',
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        /** @var array<string, string> $categories */
        $categories = (array) config('filament-email-template.categories', []);
        /** @var array<string, array{label?: string}> $eventLabels */
        $eventLabels = (array) config('filament-email-template.event_labels', []);
        $eventOptions = [];
        foreach ($eventLabels as $key => $meta) {
            if ($key === 'geral') {
                continue;
            }
            $eventOptions[$key] = (string) ($meta['label'] ?? Str::title(str_replace(['_', '.'], ' ', $key)));
        }

        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Template de E-mail')
                    ->view('filament-email-template::components.table-record-card')
                    ->searchable(query: function (Builder $query, string $search): void {
                        $term = '%' . Str::lower($search) . '%';
                        $query->where(function (Builder $q) use ($term): void {
                            $q->whereRaw('LOWER(name) LIKE ?', [$term])
                                ->orWhereRaw('LOWER(subject) LIKE ?', [$term])
                                ->orWhereRaw('LOWER(slug) LIKE ?', [$term]);
                        });
                    })
                    ->sortable(),

                TextColumn::make('sent_count')
                    ->label('Envios')
                    ->numeric()
                    ->sortable()
                    ->alignCenter(),

                TextColumn::make('last_tested_at')
                    ->label('Último Teste')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('Não testado')
                    ->toggleable(),

                TextColumn::make('updated_at')
                    ->label('Atualizado')
                    ->dateTime('d/m/Y H:i')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('event_key')
                    ->label('Evento / Gatilho')
                    ->options($eventOptions),

                SelectFilter::make('category')
                    ->label('Categoria')
                    ->options($categories),

                TernaryFilter::make('is_default')
                    ->label('Padrão')
                    ->placeholder('Todos')
                    ->trueLabel('Apenas Padrão')
                    ->falseLabel('Demais'),

                TernaryFilter::make('is_system')
                    ->label('Sistema')
                    ->placeholder('Todos')
                    ->trueLabel('Modelos do Sistema')
                    ->falseLabel('Customizados'),

                TernaryFilter::make('is_active')
                    ->label('Status')
                    ->placeholder('Todos')
                    ->trueLabel('Ativos')
                    ->falseLabel('Inativos'),
            ])
            ->recordActions([
                Action::make('designer')
                    ->label('Designer')
                    ->icon('heroicon-o-paint-brush')
                    ->color('primary')
                    ->url(fn (EmailTemplate $record): string => static::getUrl('designer', ['record' => $record]))
                    ->hidden(fn (EmailTemplate $record): bool => FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record)),

                ActionGroup::make([
                    ViewAction::make(),
                    EditAction::make()
                        ->hidden(fn (EmailTemplate $record): bool => FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record)),

                    Action::make('preview')
                        ->label('Visualizar')
                        ->icon('heroicon-o-eye')
                        ->modalHeading(fn (EmailTemplate $record): string => "Pré-visualização: {$record->name}")
                        ->modalContent(function (EmailTemplate $record): View {
                            $sampleVars = FilamentEmailTemplatePlugin::get()->getSampleVariables();

                            return view('filament-email-template::components.preview-modal', [
                                'html' => app(EmailTemplateRenderer::class)->render($record, $sampleVars),
                                'subject' => app(EmailTemplateRenderer::class)->renderString((string) ($record->subject ?? $record->name), $sampleVars),
                            ]);
                        })
                        ->modalSubmitAction(false),

                    Action::make('duplicate')
                        ->label('Duplicar')
                        ->icon('heroicon-o-document-duplicate')
                        ->color('gray')
                        ->action(function (EmailTemplate $record): void {
                            $clone = $record->replicate([
                                'is_default',
                                'is_system',
                                'sent_count',
                                'last_tested_at',
                            ]);
                            $clone->name = "{$record->name} (Cópia)";
                            $clone->slug = "{$record->slug}-copia-" . Str::lower(Str::random(4));
                            $clone->is_default = false;
                            $clone->is_system = false;
                            $clone->sent_count = 0;
                            $clone->save();

                            Notification::make()
                                ->title('Template duplicado!')
                                ->success()
                                ->send();
                        }),

                    Action::make('restoreDefault')
                        ->label('Restaurar padrão')
                        ->icon('heroicon-o-arrow-path')
                        ->color('gray')
                        ->requiresConfirmation()
                        ->visible(fn (EmailTemplate $record): bool => filled($record->event_key) && ! FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record))
                        ->action(function (EmailTemplate $record): void {
                            $definition = collect(app(EmailTemplateCatalog::class)->definitions())
                                ->firstWhere('key', $record->event_key);

                            if (! is_array($definition)) {
                                Notification::make()
                                    ->title('Padrão não encontrado')
                                    ->warning()
                                    ->send();

                                return;
                            }

                            $record->update([
                                'subject' => $definition['subject'],
                                'preview_text' => $definition['preview_text'],
                                'design' => $definition['design'],
                                'html' => $definition['html'],
                            ]);

                            Notification::make()
                                ->title('Template restaurado!')
                                ->success()
                                ->send();
                        }),

                    Action::make('sendTest')
                        ->label('Enviar teste')
                        ->icon('heroicon-o-paper-airplane')
                        ->form([
                            TextInput::make('email')
                                ->label('Destinatário')
                                ->email()
                                ->required(),
                        ])
                        ->action(function (EmailTemplate $record, array $data): void {
                            Mail::to((string) $data['email'])->send(new TemplatedEmailMail($record, FilamentEmailTemplatePlugin::get()->getSampleVariables()));
                            $record->forceFill(['last_tested_at' => now()])->save();

                            Notification::make()
                                ->title('E-mail de teste enviado!')
                                ->success()
                                ->send();
                        }),

                    Action::make('setDefault')
                        ->label('Definir como padrão')
                        ->icon('heroicon-o-star')
                        ->visible(fn (EmailTemplate $record): bool => filled($record->event_key) && ! $record->is_default && ! FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record))
                        ->action(function (EmailTemplate $record): void {
                            app(EmailTemplateCatalog::class)->setDefault($record);

                            Notification::make()
                                ->title('Template definido como padrão!')
                                ->success()
                                ->send();
                        }),

                    DeleteAction::make()
                        ->hidden(fn (EmailTemplate $record): bool => FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record)),
                ])
                    ->button()
                    ->color('gray')
                    ->size('sm')
                    ->label('Ações'),
            ])
            ->recordUrl(fn (EmailTemplate $record): string => FilamentEmailTemplatePlugin::get()->isProtectedSystemTemplate($record) ? static::getUrl('view', ['record' => $record]) : static::getUrl('edit', ['record' => $record]))
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Nenhum template cadastrado')
            ->emptyStateDescription('Sincronize os templates padrão em blocos para começar.');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEmailTemplates::route('/'),
            'create' => Pages\CreateEmailTemplate::route('/create'),
            'view' => Pages\ViewEmailTemplate::route('/{record}'),
            'edit' => Pages\EditEmailTemplate::route('/{record}/edit'),
            'designer' => Pages\DesignEmailTemplate::route('/{record}/designer'),
        ];
    }
}
