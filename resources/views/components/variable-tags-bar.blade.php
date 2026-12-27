@php
    $tags = (array) config('filament-email-template.merge_tags', []);
@endphp

@if ($tags !== [])
    <div
        x-data="{
            copiedTag: null,
            copyTag(tag) {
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
                this.copiedTag = tag;
                setTimeout(() => {
                    if (this.copiedTag === tag) {
                        this.copiedTag = null;
                    }
                }, 2000);
            },
        }"
        class="my-2 space-y-2.5 rounded-xl border border-gray-200 bg-gray-50/80 p-3.5 dark:border-gray-700/80 dark:bg-gray-800/60"
    >
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300">
                <x-filament::icon icon="heroicon-m-code-bracket" class="text-primary-600 dark:text-primary-400 h-4 w-4" />
                <span>Tags dinâmicas disponíveis (clique para copiar)</span>
            </div>
            <span class="text-[11px] text-gray-400 dark:text-gray-500">Substituído automaticamente no envio</span>
        </div>

        <div class="flex flex-wrap items-center gap-1.5">
            @foreach ($tags as $tag => $label)
                <button
                    type="button"
                    @click="copyTag('{{ $tag }}')"
                    :class="copiedTag === '{{ $tag }}'
                        ? 'bg-emerald-50 text-emerald-700 border-emerald-300 dark:bg-emerald-950/60 dark:text-emerald-300 dark:border-emerald-700 ring-2 ring-emerald-500/20'
                        : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-100 hover:border-gray-300 dark:bg-gray-900 dark:text-gray-300 dark:border-gray-700 dark:hover:bg-gray-800'"
                    title="{{ $label }}"
                    class="inline-flex cursor-pointer items-center gap-1.5 rounded-lg border px-2.5 py-1 font-mono text-xs transition select-none"
                >
                    <span x-show="copiedTag !== '{{ $tag }}'">&#123;&#123; {{ $tag }} &#125;&#125;</span>
                    <span x-show="copiedTag === '{{ $tag }}'" class="flex items-center gap-1 font-sans font-medium text-emerald-700 dark:text-emerald-300">
                        <x-filament::icon icon="heroicon-m-check" class="h-3.5 w-3.5" />
                        Copiado!
                    </span>
                </button>
            @endforeach
        </div>
    </div>
@endif
