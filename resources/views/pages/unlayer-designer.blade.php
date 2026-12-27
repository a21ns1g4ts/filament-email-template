<x-filament-panels::page>
    <script src="https://editor.unlayer.com/embed.js"></script>

    <style>
        #unlayer-editor-wrapper {
            width: 100%;
            height: calc(100vh - 14rem);
            min-height: 700px;
            position: relative;
            background: #ffffff;
        }

        #unlayer-editor,
        #unlayer-editor iframe {
            width: 100% !important;
            height: 100% !important;
            min-height: 700px !important;
            border: none !important;
            display: block !important;
        }

        .unlayer-fullscreen {
            position: fixed !important;
            inset: 0 !important;
            z-index: 50 !important;
            background: #ffffff;
            padding: 0.75rem;
            display: flex;
            flex-direction: column;
        }

        .dark .unlayer-fullscreen {
            background: #030712;
        }

        .unlayer-fullscreen #unlayer-editor-wrapper {
            flex: 1 1 auto;
            height: 100% !important;
            min-height: 0 !important;
        }

        .unlayer-fullscreen #unlayer-editor,
        .unlayer-fullscreen #unlayer-editor iframe {
            height: 100% !important;
            min-height: 0 !important;
        }
    </style>

    <script id="unlayer-initial-design" type="application/json">{!! $this->getInitialDesignJson() !!}</script>
    <script id="unlayer-merge-tags" type="application/json">{!! json_encode($this->getMergeTags(), JSON_UNESCAPED_UNICODE) !!}</script>
    <script id="unlayer-translations" type="application/json">{!! $this->getUnlayerTranslationsJson() !!}</script>

    <div
        x-data="{
            isSaving: false,
            isFullscreen: false,
            showVariables: false,
            copiedVar: null,
            editorReady: false,
            copyVar(tag) {
                const formatted = '{{ ' + tag + ' }}';
                if (navigator.clipboard && window.isSecureContext) {
                    navigator.clipboard.writeText(formatted);
                } else {
                    const el = document.createElement('textarea');
                    el.value = formatted;
                    document.body.appendChild(el);
                    el.select();
                    document.execCommand('copy');
                    document.body.removeChild(el);
                }
                this.copiedVar = tag;
                setTimeout(() => {
                    if (this.copiedVar === tag) {
                        this.copiedVar = null;
                    }
                }, 1800);
            },
            initUnlayer() {
                const checkReady = () => {
                    if (typeof window.unlayer === 'undefined') {
                        setTimeout(checkReady, 80);
                        return;
                    }

                    let savedDesign = null;
                    try {
                        const raw = document.getElementById('unlayer-initial-design')?.textContent;
                        if (raw && raw.trim() !== 'null') {
                            savedDesign = JSON.parse(raw);
                        }
                    } catch (e) {
                        console.error('Failed to parse Unlayer initial design:', e);
                    }

                    let mergeTags = {};
                    try {
                        const rawTags = document.getElementById('unlayer-merge-tags')?.textContent;
                        if (rawTags) {
                            mergeTags = JSON.parse(rawTags);
                        }
                    } catch (e) {
                        console.error('Failed to parse Unlayer merge tags:', e);
                    }

                    let ptBrTranslations = {};
                    try {
                        const rawTrans = document.getElementById('unlayer-translations')?.textContent;
                        if (rawTrans && rawTrans.trim() !== '{}') {
                            ptBrTranslations = JSON.parse(rawTrans);
                        }
                    } catch (e) {
                        console.error('Failed to parse Unlayer translations:', e);
                    }

                    const config = {
                        id: 'unlayer-editor',
                        displayMode: 'email',
                        locale: 'pt-BR',
                        translations: {
                            'pt-BR': ptBrTranslations,
                        },
                        mergeTags,
                        appearance: {
                            theme: document.documentElement.classList.contains('dark') ? 'modern_dark' : 'modern_light',
                        },
                    };

                    const projectId = @js($this->getUnlayerProjectId());
                    if (projectId) {
                        config.projectId = Number(projectId) || projectId;
                    }

                    window.unlayer.init(config);
                    window.unlayer.addEventListener('editor:ready', () => {
                        this.editorReady = true;
                        if (savedDesign) {
                            window.unlayer.loadDesign(savedDesign);
                        }
                    });
                };

                checkReady();
            },
            save() {
                if (!this.editorReady || this.isSaving) {
                    return;
                }

                this.isSaving = true;
                window.unlayer.exportHtml((data) => {
                    $wire.saveTemplate(data.design, data.html)
                        .finally(() => {
                            this.isSaving = false;
                        });
                });
            },
        }"
        x-init="initUnlayer()"
        :class="{ 'unlayer-fullscreen': isFullscreen }"
        class="space-y-3"
    >
        <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl border border-gray-200 bg-white px-4 py-2.5 dark:border-gray-700 dark:bg-gray-900">
            <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                <x-filament::icon icon="heroicon-o-squares-2x2" class="text-primary-600 dark:text-primary-400 h-4 w-4" />
                <span>Editor visual em blocos (Unlayer · pt-BR)</span>
            </div>

            <div class="flex items-center gap-2">
                <x-filament::button
                    color="gray"
                    size="sm"
                    icon="heroicon-o-code-bracket"
                    x-on:click="showVariables = !showVariables"
                >
                    Variáveis
                </x-filament::button>

                <x-filament::button
                    color="gray"
                    size="sm"
                    icon="heroicon-o-arrows-pointing-out"
                    x-on:click="isFullscreen = !isFullscreen"
                >
                    <span x-text="isFullscreen ? 'Sair da tela cheia' : 'Tela cheia'"></span>
                </x-filament::button>

                <x-filament::button
                    size="sm"
                    icon="heroicon-o-check"
                    x-on:click="save()"
                    x-bind:disabled="!editorReady || isSaving"
                >
                    <span x-text="isSaving ? 'Salvando...' : 'Salvar template'"></span>
                </x-filament::button>
            </div>
        </div>

        <div
            x-show="showVariables"
            x-transition
            class="rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-800/70"
        >
            <div class="mb-2 flex items-center justify-between text-xs font-semibold text-gray-700 dark:text-gray-300">
                <span>Variáveis rápidas (clique para copiar)</span>
                <button type="button" @click="showVariables = false" class="cursor-pointer text-gray-400 hover:text-gray-600">Fechar</button>
            </div>
            <div class="flex flex-wrap gap-1.5">
                @foreach ((array) config('filament-email-template.merge_tags', []) as $tag => $label)
                    <button
                        type="button"
                        @click="copyVar('{{ $tag }}')"
                        title="{{ $label }}"
                        :class="copiedVar === '{{ $tag }}'
                            ? 'bg-emerald-50 text-emerald-700 border-emerald-300 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-700'
                            : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-100 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700'"
                        class="inline-flex cursor-pointer items-center gap-1 rounded-lg border px-2 py-1 font-mono text-xs transition"
                    >
                        <span x-show="copiedVar !== '{{ $tag }}'">&#123;&#123; {{ $tag }} &#125;&#125;</span>
                        <span x-show="copiedVar === '{{ $tag }}'" class="font-sans font-medium">Copiado!</span>
                    </button>
                @endforeach
            </div>
        </div>

        <div
            id="unlayer-editor-wrapper"
            wire:ignore
            class="overflow-hidden rounded-xl border border-gray-200 dark:border-gray-700"
        >
            <div id="unlayer-editor"></div>
        </div>
    </div>
</x-filament-panels::page>
