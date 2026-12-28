<x-filament-panels::page>
    @php
        $supportsTable = $this instanceof \Filament\Tables\Contracts\HasTable;
        $metrics = $this->metrics;
        $sections = $viewMode === 'table' && $supportsTable ? collect() : $this->sections;
        $eventOptions = $viewMode === 'table' && $supportsTable ? [] : $this->eventOptions;
        $activePreview = $this->getActivePreviewTemplate();
        $plugin = \A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin::get();
        $resourceClass = (string) config('filament-email-template.resource', \A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource::class);
    @endphp

    <div
        x-data="{
            copyToClipboard(text, message = 'Copiado para a área de transferência!') {
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(text).then(() => {
                        new FilamentNotification().title(message).success().send();
                    });
                } else {
                    const el = document.createElement('textarea');
                    el.value = text;
                    document.body.appendChild(el);
                    el.select();
                    document.execCommand('copy');
                    document.body.removeChild(el);
                    new FilamentNotification().title(message).success().send();
                }
            },
        }"
        class="flex flex-col gap-6"
    >
        {{-- ======================================================== --}}
        {{-- 1. HERO BANNER COM MÉTRICAS & INDICADORES DO STUDIO      --}}
        {{-- ======================================================== --}}
        <div
            class="rounded-xl border border-gray-200 bg-gradient-to-r from-gray-50 to-white p-5 shadow-xs dark:border-gray-800 dark:from-gray-900 dark:to-gray-950"
        >
            <div class="flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                {{-- Informações do Studio & Badges --}}
                <div class="flex-1 space-y-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <span
                            class="flex items-center gap-1.5 text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400"
                        >
                            <x-filament::icon
                                icon="heroicon-o-sparkles"
                                class="text-primary-500 h-4 w-4"
                            />
                            {{ config('filament-email-template.studio.title', 'Studio de Templates de E-mail') }}
                        </span>

                        <x-filament::badge
                            color="success"
                            size="sm"
                        >
                            {{ config('filament-email-template.studio.engine_badge', 'Motor: Responsivo HTML') }}
                        </x-filament::badge>

                        <x-filament::badge
                            color="gray"
                            size="sm"
                        >
                            {{ config('filament-email-template.studio.status_badge', 'Automações Ativas') }}
                        </x-filament::badge>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                            {{ config('filament-email-template.studio.heading', 'Central de Modelos de E-mail & Notificações') }}
                        </h2>
                        <p class="mt-0.5 max-w-3xl text-xs leading-relaxed text-gray-600 dark:text-gray-400">
                            {{ config('filament-email-template.studio.description', 'Personalize e gerencie todas as comunicações transacionais disparadas pela aplicação. Cada evento conta com um modelo padrão ativo, com suporte a visualização interativa Desktop e Mobile, e disparo de testes.') }}
                        </p>
                    </div>
                </div>

                {{-- Mini KPIs (4 colunas) --}}
                <div class="grid shrink-0 grid-cols-2 gap-3 sm:grid-cols-4">
                    {{-- Total Modelos --}}
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-3.5 shadow-xs dark:border-gray-800 dark:bg-gray-900"
                    >
                        <span
                            class="text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400"
                            >Total</span
                        >
                        <div class="mt-1 flex items-baseline gap-2">
                            <span
                                class="text-2xl font-black text-gray-900 dark:text-gray-100"
                                >{{ $metrics['total'] }}</span
                            >
                            <span
                                class="text-success-600 dark:text-success-400 text-xs font-semibold"
                                >{{ $metrics['ativos'] }} ativos</span
                            >
                        </div>
                    </div>

                    {{-- Modelos Padrão --}}
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-3.5 shadow-xs dark:border-gray-800 dark:bg-gray-900"
                    >
                        <span
                            class="text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400"
                            >Padrão</span
                        >
                        <div class="mt-1 flex items-baseline gap-1">
                            <span
                                class="text-primary-600 dark:text-primary-400 text-2xl font-black"
                                >{{ $metrics['padrao'] }}</span
                            >
                            <span class="text-xs text-gray-400">definidos</span>
                        </div>
                    </div>

                    {{-- Sistema --}}
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-3.5 shadow-xs dark:border-gray-800 dark:bg-gray-900"
                    >
                        <span
                            class="text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400"
                            >Sistema</span
                        >
                        <div class="mt-1 flex items-baseline gap-1">
                            <span
                                class="text-2xl font-black text-amber-600 dark:text-amber-400"
                                >{{ $metrics['sistema'] }}</span
                            >
                            <span class="text-xs text-gray-400">protegidos</span>
                        </div>
                    </div>

                    {{-- Disparos --}}
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-3.5 shadow-xs dark:border-gray-800 dark:bg-gray-900"
                    >
                        <span
                            class="text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400"
                            >Envios</span
                        >
                        <div class="mt-1 flex items-baseline gap-1">
                            <span
                                class="text-info-600 dark:text-info-400 text-2xl font-black"
                                >{{ number_format($metrics['envios'], 0, ',', '.') }}</span
                            >
                            <span class="text-xs text-gray-400">disparos</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- 2. COMMAND CENTER: BARRA DE BUSCA, FILTROS & MODO        --}}
        {{-- ======================================================== --}}
        <div
            class="space-y-3 rounded-xl border border-gray-200 bg-white p-4 shadow-xs dark:border-gray-800 dark:bg-gray-900"
        >
            <div class="flex flex-col justify-between gap-3 lg:flex-row lg:items-center">
                @if ($viewMode === 'table' && $supportsTable)
                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                        <x-filament::icon
                            icon="heroicon-o-table-cells"
                            class="text-primary-500 h-4 w-4 shrink-0"
                        />
                        <span>
                            Visualização em tabela avançada &mdash; utilize a busca, filtros e ações em lote diretamente na tabela abaixo.
                        </span>
                    </div>
                @else
                    {{-- Campo de Busca com debounce --}}
                    <div class="relative max-w-md flex-1">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400"
                        >
                            <x-filament::icon
                                icon="heroicon-o-magnifying-glass"
                                class="h-4 w-4"
                            />
                        </div>
                        <input
                            type="text"
                            wire:model.live.debounce.300ms="studioSearch"
                            placeholder="Buscar por nome, assunto ou chave..."
                            class="focus:ring-primary-500 focus:border-primary-500 w-full rounded-lg border border-gray-200 bg-gray-50/50 py-2 pr-8 pl-9 text-xs text-gray-900 placeholder-gray-400 transition-all focus:ring-1 focus:outline-hidden dark:border-gray-700 dark:bg-gray-800 dark:text-gray-100"
                        />
                        @if (filled($studioSearch))
                            <button
                                type="button"
                                wire:click="$set('studioSearch', '')"
                                class="absolute inset-y-0 right-0 flex items-center pr-2.5 text-gray-400 hover:text-gray-600 dark:hover:text-gray-200"
                            >
                                <x-filament::icon
                                    icon="heroicon-o-x-mark"
                                    class="h-4 w-4"
                                />
                            </button>
                        @endif
                    </div>
                @endif

                {{-- Filtros (Evento, Status, Alternador de Visualização) --}}
                <div class="flex flex-wrap items-center gap-2">
                    @if (! ($viewMode === 'table' && $supportsTable))
                        {{-- Evento --}}
                        <select
                            wire:model.live="selectedEvent"
                            class="focus:ring-primary-500 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs font-medium text-gray-700 focus:ring-1 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                        >
                            <option value="all">Todos os Eventos</option>
                            @foreach ($eventOptions as $eventKey => $eventLabel)
                                <option value="{{ $eventKey }}">{{ $eventLabel }}</option>
                            @endforeach
                        </select>

                        {{-- Status --}}
                        <select
                            wire:model.live="selectedStatus"
                            class="focus:ring-primary-500 rounded-lg border border-gray-200 bg-white px-2.5 py-1.5 text-xs text-gray-700 focus:ring-1 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                        >
                            <option value="all">Todos os Status</option>
                            <option value="padrao">Apenas Padrão Vigente</option>
                            <option value="ativo">Apenas Ativos</option>
                            <option value="inativo">Apenas Inativos</option>
                        </select>
                    @endif

                    {{-- Alternador Grid / Lista / Tabela --}}
                    <div
                        class="inline-flex rounded-lg border border-gray-200 bg-gray-50 p-0.5 dark:border-gray-700 dark:bg-gray-800"
                    >
                        <button
                            type="button"
                            wire:click="$set('viewMode', 'grid')"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-md px-2 py-1 text-xs font-medium transition-colors {{ $viewMode === 'grid' ? 'bg-white dark:bg-gray-700 text-primary-600 shadow-2xs' : 'text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}"
                            title="Studio em Grid"
                        >
                            <x-filament::icon
                                icon="heroicon-o-squares-2x2"
                                class="h-4 w-4"
                            />
                            <span class="hidden sm:inline">Grid</span>
                        </button>
                        <button
                            type="button"
                            wire:click="$set('viewMode', 'list')"
                            class="inline-flex cursor-pointer items-center gap-1 rounded-md px-2 py-1 text-xs font-medium transition-colors {{ $viewMode === 'list' ? 'bg-white dark:bg-gray-700 text-primary-600 shadow-2xs' : 'text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}"
                            title="Studio em Lista"
                        >
                            <x-filament::icon
                                icon="heroicon-o-list-bullet"
                                class="h-4 w-4"
                            />
                            <span class="hidden sm:inline">Lista</span>
                        </button>
                        @if ($supportsTable)
                            <button
                                type="button"
                                wire:click="$set('viewMode', 'table')"
                                class="inline-flex cursor-pointer items-center gap-1 rounded-md px-2 py-1 text-xs font-medium transition-colors {{ $viewMode === 'table' ? 'bg-white dark:bg-gray-700 text-primary-600 shadow-2xs' : 'text-gray-400 hover:text-gray-700 dark:hover:text-gray-200' }}"
                                title="Visualização em Tabela"
                            >
                                <x-filament::icon
                                    icon="heroicon-o-table-cells"
                                    class="h-4 w-4"
                                />
                                <span class="hidden sm:inline">Tabela</span>
                            </button>
                        @endif
                    </div>

                    {{-- Limpar Filtros --}}
                    @if (! ($viewMode === 'table' && $supportsTable) && ($selectedEvent !== 'all' || $selectedStatus !== 'all' || filled($studioSearch)))
                        <button
                            type="button"
                            wire:click="$set('studioSearch', ''); $set('selectedEvent', 'all'); $set('selectedStatus', 'all');"
                            class="text-danger-600 dark:text-danger-400 inline-flex cursor-pointer items-center gap-1 px-2 py-1 text-xs hover:underline"
                        >
                            <x-filament::icon
                                icon="heroicon-o-arrow-path"
                                class="h-3.5 w-3.5"
                            />
                            Limpar
                        </button>
                    @endif
                </div>
            </div>
        </div>

        {{-- ======================================================== --}}
        {{-- 3. CONTEÚDO: TABELA FILAMENT OU SEÇÕES DO STUDIO         --}}
        {{-- ======================================================== --}}
        @if ($viewMode === 'table' && $supportsTable)
            <div>
                {{ $this->table }}
            </div>
        @else
        <div class="space-y-6">
            @forelse ($sections as $section)
                <div
                    class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xs dark:border-gray-800 dark:bg-gray-900"
                >
                    {{-- Cabeçalho da Seção --}}
                    <div
                        class="flex flex-col justify-between gap-3 border-b border-gray-200 bg-gray-50/70 p-4 sm:flex-row sm:items-center dark:border-gray-800 dark:bg-gray-800/50"
                    >
                        <div class="flex items-center gap-3">
                            <div
                                class="bg-primary-100 dark:bg-primary-950/60 text-primary-600 dark:text-primary-400 flex h-8 w-8 shrink-0 items-center justify-center rounded-lg"
                            >
                                <x-filament::icon
                                    :icon="$section['icon']"
                                    class="h-4 w-4"
                                />
                            </div>
                            <div>
                                <h3
                                    class="flex items-center gap-2 text-sm font-bold text-gray-900 dark:text-gray-100"
                                >
                                    {{ $section['label'] }}
                                    <span class="text-xs font-medium text-gray-400"
                                        >({{ count($section['templates']) }})</span
                                    >
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $section['description'] }}
                                </p>
                            </div>
                        </div>

                        <div>
                            @if ($section['has_default'])
                                <x-filament::badge
                                    color="success"
                                    size="sm"
                                >
                                    Padrão Definido
                                </x-filament::badge>
                            @else
                                <x-filament::badge
                                    color="warning"
                                    size="sm"
                                >
                                    Sem Padrão Ativo
                                </x-filament::badge>
                            @endif
                        </div>
                    </div>

                    {{-- Cards em Grid --}}
                    @if ($viewMode === 'grid')
                        <div class="grid grid-cols-1 gap-4 p-4 md:grid-cols-2 xl:grid-cols-3">
                            @foreach ($section['templates'] as $template)
                                <div
                                    class="hover:border-primary-400 dark:hover:border-primary-600 group flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-4 transition-all duration-200 hover:shadow-xs dark:border-gray-800 dark:bg-gray-900"
                                >
                                    <div class="space-y-3">
                                        {{-- Topo do Card: Nome e Badges --}}
                                        <div class="flex items-start justify-between gap-2">
                                            <div class="min-w-0 flex-1">
                                                <div class="flex flex-wrap items-center gap-1.5">
                                                    <h4
                                                        class="truncate text-sm font-bold text-gray-900 dark:text-white"
                                                    >
                                                        {{ $template->name }}
                                                    </h4>
                                                </div>

                                                <p class="mt-1 line-clamp-1 font-mono text-xs text-gray-500 dark:text-gray-400">
                                                    #{{ $template->slug }}
                                                </p>
                                            </div>

                                            <div class="flex shrink-0 flex-col items-end gap-1">
                                                @if ($template->is_default)
                                                    <span
                                                        class="inline-flex items-center gap-0.5 rounded-full border border-emerald-200/80 bg-emerald-50 px-2 py-0.5 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400"
                                                    >
                                                        <x-filament::icon
                                                            icon="heroicon-m-sparkles"
                                                            class="h-3 w-3"
                                                        />
                                                        Padrão
                                                    </span>
                                                @endif

                                                @if ($template->is_system)
                                                    <span
                                                        class="inline-flex items-center gap-0.5 rounded-full border border-amber-200/80 bg-amber-50 px-2 py-0.5 text-[10px] font-semibold text-amber-700 dark:bg-amber-950/40 dark:text-amber-400"
                                                    >
                                                        <x-filament::icon
                                                            icon="heroicon-m-lock-closed"
                                                            class="h-3 w-3"
                                                        />
                                                        Sistema
                                                    </span>
                                                @endif
                                            </div>
                                        </div>

                                        {{-- Assunto --}}
                                        <div
                                            class="space-y-1 rounded-lg border border-gray-100 bg-gray-50 p-2.5 text-xs text-gray-600 dark:border-gray-800 dark:bg-gray-800/60 dark:text-gray-300"
                                        >
                                            <div
                                                class="flex items-center gap-1 text-[11px] font-semibold tracking-wider text-gray-400 uppercase"
                                            >
                                                <x-filament::icon
                                                    icon="heroicon-m-envelope"
                                                    class="h-3 w-3"
                                                />
                                                Assunto
                                            </div>
                                            <p class="line-clamp-2 text-xs font-medium">
                                                {{ $template->subject ?: $template->description ?: 'Sem assunto configurado' }}
                                            </p>
                                        </div>

                                        {{-- Metadados --}}
                                        <div
                                            class="flex flex-wrap items-center gap-3 pt-1 text-[11px] text-gray-400"
                                        >
                                            <span class="flex items-center gap-1">
                                                <x-filament::icon
                                                    icon="heroicon-m-paper-airplane"
                                                    class="h-3 w-3"
                                                />
                                                {{ $template->sent_count }} envios
                                            </span>
                                            <span>&bull;</span>
                                            <span>
                                                Atualizado {{ $template->updated_at?->diffForHumans() ?? 'recentemente' }}
                                            </span>
                                        </div>
                                    </div>

                                    {{-- Botões de Ação do Card --}}
                                    @php
                                        $isProtected = $plugin->isProtectedSystemTemplate($template);
                                    @endphp
                                    <div
                                        class="mt-4 flex items-center justify-between gap-2 border-t border-gray-100 pt-4 dark:border-gray-800"
                                    >
                                        <div class="flex items-center gap-1.5">
                                            @if (! $isProtected)
                                                {{-- Botão Designer Visual --}}
                                                <a
                                                    href="{{ $resourceClass::getUrl('designer', ['record' => $template->id]) }}"
                                                    class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100 dark:bg-emerald-950/40 dark:text-emerald-300"
                                                    title="Editar no Designer Visual Drag & Drop (Unlayer)"
                                                >
                                                    <x-filament::icon
                                                        icon="heroicon-m-paint-brush"
                                                        class="h-3.5 w-3.5"
                                                    />
                                                    Designer
                                                </a>
                                            @endif

                                            {{-- Botão Prévia --}}
                                            <button
                                                type="button"
                                                wire:click="openPreview({{ $template->id }})"
                                                class="bg-primary-50 dark:bg-primary-950/40 text-primary-700 dark:text-primary-300 hover:bg-primary-100 inline-flex cursor-pointer items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-semibold transition"
                                            >
                                                <x-filament::icon
                                                    icon="heroicon-m-eye"
                                                    class="h-3.5 w-3.5"
                                                />
                                                Prévia
                                            </button>

                                            @if (! $isProtected)
                                                {{-- Botão Editar --}}
                                                <a
                                                    href="{{ $resourceClass::getUrl('edit', ['record' => $template->id]) }}"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                                                >
                                                    <x-filament::icon
                                                        icon="heroicon-m-pencil-square"
                                                        class="h-3.5 w-3.5"
                                                    />
                                                    Editar
                                                </a>
                                            @else
                                                {{-- Botão Visualizar --}}
                                                <a
                                                    href="{{ $resourceClass::getUrl('view', ['record' => $template->id]) }}"
                                                    class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-2.5 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                                                    title="Visualizar Detalhes"
                                                >
                                                    <x-filament::icon
                                                        icon="heroicon-m-information-circle"
                                                        class="h-3.5 w-3.5"
                                                    />
                                                    Visualizar
                                                </a>

                                                <span
                                                    class="inline-flex items-center gap-1 rounded-md border border-amber-200/60 bg-amber-50 px-2 py-1 text-[11px] font-medium text-amber-700 dark:border-amber-900/50 dark:bg-amber-950/40 dark:text-amber-400"
                                                    title="Gerenciado pelo Sysadmin no banco central"
                                                >
                                                    <x-filament::icon
                                                        icon="heroicon-m-lock-closed"
                                                        class="h-3 w-3"
                                                    />
                                                    Sistema
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Ações Rápidas --}}
                                        <div class="flex items-center gap-1">
                                            @if (! $template->is_default && $template->event_key && ! $isProtected)
                                                <button
                                                    type="button"
                                                    wire:click="setDefault({{ $template->id }})"
                                                    title="Tornar este template padrão para o evento"
                                                    class="cursor-pointer rounded-lg p-1.5 text-gray-400 transition hover:bg-emerald-50 hover:text-emerald-600 dark:hover:bg-emerald-950/40"
                                                >
                                                    <x-filament::icon
                                                        icon="heroicon-m-sparkles"
                                                        class="h-4 w-4"
                                                    />
                                                </button>
                                            @endif

                                            <button
                                                type="button"
                                                wire:click="cloneTemplate({{ $template->id }})"
                                                title="Duplicar template"
                                                class="cursor-pointer rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-700 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                                            >
                                                <x-filament::icon
                                                    icon="heroicon-m-document-duplicate"
                                                    class="h-4 w-4"
                                                />
                                            </button>

                                            <button
                                                type="button"
                                                wire:click="toggleAtivo({{ $template->id }})"
                                                title="{{ $template->is_active ? 'Pausar template' : 'Ativar template' }}"
                                                class="hover:text-primary-600 hover:bg-primary-50 dark:hover:bg-primary-950/40 cursor-pointer rounded-lg p-1.5 text-gray-400 transition"
                                            >
                                                <x-filament::icon
                                                    :icon="$template->is_active ? 'heroicon-m-check-circle' : 'heroicon-m-minus-circle'"
                                                    class="w-4 h-4 {{ $template->is_active ? 'text-emerald-600' : 'text-gray-400' }}"
                                                />
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        {{-- Visualização em Lista --}}
                        <div class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($section['templates'] as $template)
                                <div
                                    class="flex flex-col justify-between gap-3 p-4 transition hover:bg-gray-50/50 sm:flex-row sm:items-center dark:hover:bg-gray-800/30"
                                >
                                    <div class="min-w-0 flex-1 space-y-1">
                                        <div class="flex items-center gap-2">
                                            <span
                                                class="text-sm font-bold text-gray-900 dark:text-white"
                                            >
                                                {{ $template->name }}
                                            </span>

                                            @if ($template->is_default)
                                                <span
                                                    class="py-0.2 inline-flex items-center gap-0.5 rounded-full border border-emerald-200/80 bg-emerald-50 px-2 text-[10px] font-semibold text-emerald-700"
                                                >
                                                    Padrão
                                                </span>
                                            @endif

                                            @if ($template->is_system)
                                                <span
                                                    class="py-0.2 inline-flex items-center gap-0.5 rounded-full border border-amber-200/80 bg-amber-50 px-2 text-[10px] font-semibold text-amber-700"
                                                >
                                                    Sistema
                                                </span>
                                            @endif
                                        </div>

                                        <p class="truncate text-xs text-gray-500">
                                            <span class="font-medium text-gray-600">Assunto:</span>
                                            {{ $template->subject ?: $template->description ?: '-' }}
                                        </p>
                                    </div>

                                    @php
                                        $isProtected = $plugin->isProtectedSystemTemplate($template);
                                    @endphp
                                    <div class="flex shrink-0 items-center gap-2">
                                        @if (! $isProtected)
                                            <a
                                                href="{{ $resourceClass::getUrl('designer', ['record' => $template->id]) }}"
                                                class="inline-flex items-center gap-1 rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 transition hover:bg-emerald-100"
                                                title="Editar no Designer Visual (Unlayer)"
                                            >
                                                <x-filament::icon
                                                    icon="heroicon-m-paint-brush"
                                                    class="h-3.5 w-3.5"
                                                />
                                                Designer
                                            </a>
                                        @endif

                                        <button
                                            type="button"
                                            wire:click="openPreview({{ $template->id }})"
                                            class="bg-primary-50 text-primary-700 hover:bg-primary-100 inline-flex cursor-pointer items-center gap-1 rounded-lg px-3 py-1.5 text-xs font-semibold transition"
                                        >
                                            <x-filament::icon
                                                icon="heroicon-m-eye"
                                                class="h-3.5 w-3.5"
                                            />
                                            Prévia
                                        </button>

                                        @if (! $isProtected)
                                            <a
                                                href="{{ $resourceClass::getUrl('edit', ['record' => $template->id]) }}"
                                                class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300"
                                            >
                                                <x-filament::icon
                                                    icon="heroicon-m-pencil-square"
                                                    class="h-3.5 w-3.5"
                                                />
                                                Editar
                                            </a>
                                        @else
                                            <a
                                                href="{{ $resourceClass::getUrl('view', ['record' => $template->id]) }}"
                                                class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-300"
                                                title="Visualizar Detalhes"
                                            >
                                                <x-filament::icon
                                                    icon="heroicon-m-information-circle"
                                                    class="h-3.5 w-3.5"
                                                />
                                                Visualizar
                                            </a>
                                            <span
                                                class="inline-flex items-center gap-1 rounded-md border border-amber-200/60 bg-amber-50 px-2 py-1 text-[11px] font-medium text-amber-700 dark:border-amber-900/50 dark:bg-amber-950/40 dark:text-amber-400"
                                                title="Gerenciado pelo Sysadmin no banco central"
                                            >
                                                <x-filament::icon
                                                    icon="heroicon-m-lock-closed"
                                                    class="h-3 w-3"
                                                />
                                                Sistema
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @endif
                </div>
            @empty
                <div
                    class="space-y-3 rounded-xl border border-gray-200 bg-white p-12 text-center dark:border-gray-800 dark:bg-gray-900"
                >
                    <x-filament::icon
                        icon="heroicon-o-envelope"
                        class="mx-auto h-12 w-12 text-gray-300"
                    />
                    <h3 class="text-base font-bold text-gray-700 dark:text-gray-300">
                        Nenhum template encontrado
                    </h3>
                    <p class="mx-auto max-w-sm text-xs text-gray-500">
                        Tente ajustar seus termos de busca ou filtros de status.
                    </p>
                </div>
            @endforelse
        </div>
        @endif

        {{-- ======================================================== --}}
        {{-- 4. MODAL DE PRÉ-VISUALIZAÇÃO AO VIVO EM TELA CHEIA       --}}
        {{-- ======================================================== --}}
        @if ($activePreview)
            <div
                class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-gray-900/60 p-4 backdrop-blur-xs"
                x-transition
            >
                <div
                    class="flex max-h-[90vh] w-full max-w-4xl flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-2xl dark:border-gray-800 dark:bg-gray-900"
                    @click.away="$wire.closePreview()"
                >
                    {{-- Header da Modal --}}
                    <div
                        class="flex items-center justify-between gap-4 border-b border-gray-100 bg-gray-50/50 p-4 sm:p-5 dark:border-gray-800 dark:bg-gray-800/40"
                    >
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center gap-2">
                                <h3
                                    class="truncate text-base font-bold text-gray-900 dark:text-white"
                                >
                                    {{ $activePreview->name }}
                                </h3>
                                <span class="font-mono text-xs text-gray-400">
                                    #{{ $activePreview->slug }}
                                </span>
                            </div>
                            <p class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400">
                                <span class="font-semibold text-gray-700 dark:text-gray-300"
                                    >Assunto:</span
                                >
                                {{ $this->renderedPreviewSubject }}
                            </p>
                        </div>

                        {{-- Alternador Desktop / Mobile --}}
                        <div
                            class="inline-flex shrink-0 items-center rounded-lg bg-gray-200 p-1 dark:bg-gray-700"
                        >
                            <button
                                type="button"
                                wire:click="$set('viewDevice', 'desktop')"
                                class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer {{ $viewDevice === 'desktop' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-2xs' : 'text-gray-500 hover:text-gray-900' }}"
                            >
                                <x-filament::icon
                                    icon="heroicon-o-computer-desktop"
                                    class="h-3.5 w-3.5"
                                />
                                Desktop
                            </button>
                            <button
                                type="button"
                                wire:click="$set('viewDevice', 'mobile')"
                                class="flex items-center gap-1.5 px-3 py-1.5 rounded-md text-xs font-semibold transition cursor-pointer {{ $viewDevice === 'mobile' ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-white shadow-2xs' : 'text-gray-500 hover:text-gray-900' }}"
                            >
                                <x-filament::icon
                                    icon="heroicon-o-device-phone-mobile"
                                    class="h-3.5 w-3.5"
                                />
                                Mobile
                            </button>
                        </div>

                        {{-- Botão Fechar --}}
                        <button
                            type="button"
                            wire:click="closePreview"
                            class="cursor-pointer rounded-lg p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-800 dark:hover:text-gray-200"
                        >
                            <x-filament::icon
                                icon="heroicon-o-x-mark"
                                class="h-5 w-5"
                            />
                        </button>
                    </div>

                    {{-- Corpo da Modal com o Iframe Responsivo --}}
                    @php
                        $previewHtml = preg_replace('/padding:\s*24px\s+0;?/i', 'padding: 0;', $this->renderedPreviewHtml);
                        $previewHtml = preg_replace('/padding:\s*32px\s+16px;?/i', 'padding: 0;', $previewHtml ?? $this->renderedPreviewHtml);
                        $studioResize = '<style>html, body { height: auto !important; margin: 0 !important; padding: 0 !important; overflow-y: hidden !important; }</style>';
                        $previewHtml = str_contains($previewHtml, '</body>')
                            ? str_replace('</body>', $studioResize . '</body>', $previewHtml)
                            : $previewHtml . $studioResize;
                    @endphp
                    <div
                        x-data="{
                            frameHeight: 650,
                            updateHeight(el) {
                                try {
                                    const doc =
                                        el.contentDocument ||
                                        (el.contentWindow && el.contentWindow.document);
                                    if (doc && (doc.body || doc.documentElement)) {
                                        const h = Math.max(
                                            doc.body ? doc.body.scrollHeight : 0,
                                            doc.documentElement
                                                ? doc.documentElement.scrollHeight
                                                : 0,
                                        );
                                        if (h > 100) {
                                            this.frameHeight = Math.ceil(h) + 16;
                                        }
                                    }
                                } catch (e) {}
                            },
                        }"
                        class="flex flex-1 justify-center overflow-y-auto bg-gray-100 p-4 sm:p-6 dark:bg-gray-950"
                    >
                        <div
                            style="{{ $viewDevice === 'desktop' ? 'width: 100%; max-width: 600px; margin: 0 auto;' : 'width: 375px; max-width: 375px; margin: 0 auto;' }}"
                            class="self-start overflow-hidden rounded-xl border border-gray-300 bg-white shadow-lg transition-all duration-300 dark:border-gray-700"
                        >
                            <iframe
                                :srcdoc="@js($previewHtml)"
                                src="data:text/html;charset=utf-8;base64,{{ base64_encode($previewHtml) }}"
                                @load="
                                    updateHeight($el);
                                    setTimeout(() => updateHeight($el), 100);
                                    setTimeout(() => updateHeight($el), 400);
                                "
                                :style="'width: 100%; height: ' +
                                frameHeight +
                                'px; min-height: 400px; border: 0; display: block; overflow: hidden;'"
                                scrolling="no"
                            ></iframe>
                        </div>
                    </div>

                    {{-- Rodapé da Modal --}}
                    <div
                        class="flex items-center justify-between border-t border-gray-100 bg-white p-4 dark:border-gray-800 dark:bg-gray-900"
                    >
                        <span class="font-mono text-xs text-gray-400">
                            Renderização com dados de demonstração
                        </span>

                        <div class="flex items-center gap-2">
                            @if (! $plugin->isProtectedSystemTemplate($activePreview))
                                <a
                                    href="{{ $resourceClass::getUrl('edit', ['record' => $activePreview->id]) }}"
                                    class="bg-primary-600 hover:bg-primary-700 inline-flex items-center gap-1 rounded-lg px-4 py-2 text-xs font-semibold text-white transition"
                                >
                                    <x-filament::icon
                                        icon="heroicon-m-pencil-square"
                                        class="h-4 w-4"
                                    />
                                    Editar este Modelo
                                </a>
                            @endif

                            <button
                                type="button"
                                wire:click="closePreview"
                                class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300"
                            >
                                Fechar
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
