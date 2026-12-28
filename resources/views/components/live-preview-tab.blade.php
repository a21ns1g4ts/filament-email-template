<div
    x-data="{
        viewMode: 'desktop',
        frameHeight: 620,
        handleResize(event) {
            if (event.data && event.data.type === 'preview-resize' && typeof event.data.height === 'number') {
                const targetHeight = Math.max(380, Math.min(2200, Math.ceil(event.data.height)));
                if (Math.abs(this.frameHeight - targetHeight) > 15) {
                    this.frameHeight = targetHeight;
                }
            }
        },
    }"
    @message.window="handleResize($event)"
    class="space-y-4 py-2"
>
    <div class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-700 dark:bg-gray-800/80">
        <div>
            <span class="text-sm font-semibold text-gray-800 dark:text-gray-200">Prévia do Layout</span>
            <p class="text-xs text-gray-500 dark:text-gray-400">Renderização com dados demonstrativos em tempo de edição</p>
        </div>

        <div class="inline-flex items-center rounded-lg bg-gray-200 p-1 dark:bg-gray-700">
            <button
                type="button"
                @click="viewMode = 'desktop'"
                :class="viewMode === 'desktop'
                    ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-xs'
                    : 'text-gray-600 dark:text-gray-400 hover:text-gray-900'"
                class="flex cursor-pointer items-center gap-1.5 rounded-md px-3 py-1 text-xs font-semibold transition"
            >
                <x-filament::icon icon="heroicon-o-computer-desktop" class="h-3.5 w-3.5" />
                Desktop (600px)
            </button>

            <button
                type="button"
                @click="viewMode = 'mobile'"
                :class="viewMode === 'mobile'
                    ? 'bg-white dark:bg-gray-900 text-gray-900 dark:text-gray-100 shadow-xs'
                    : 'text-gray-600 dark:text-gray-400 hover:text-gray-900'"
                class="flex cursor-pointer items-center gap-1.5 rounded-md px-3 py-1 text-xs font-semibold transition"
            >
                <x-filament::icon icon="heroicon-o-device-phone-mobile" class="h-3.5 w-3.5" />
                Mobile (375px)
            </button>
        </div>
    </div>

    @php
        $record = $getRecord();
        $renderer = app(\A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateRenderer::class);
        $sampleVars = \A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin::get()->getSampleVariables();
        $rawHtml = (isset($get) && is_callable($get) && filled($get('html')))
            ? (string) $get('html')
            : (string) ($record?->html ?? '');
        $renderedHtml = $renderer->renderString($rawHtml, $sampleVars);
        $resizeScript = <<<'HTML'
        <style>
            html, body { height: auto !important; min-height: 0 !important; margin: 0 !important; padding: 0 !important; overflow-x: hidden !important; }
        </style>
        <script>
            (function() {
                var lastSentHeight = 0;
                function sendHeight() {
                    var body = document.body;
                    if (!body) return;
                    var h = Math.max(Math.ceil(body.scrollHeight), 260);
                    if (Math.abs(h - lastSentHeight) > 10) {
                        lastSentHeight = h;
                        try { window.parent.postMessage({ type: 'preview-resize', height: h }, '*'); } catch (e) {}
                    }
                }
                window.addEventListener('load', function() { setTimeout(sendHeight, 50); setTimeout(sendHeight, 300); });
                if (document.readyState === 'complete') { sendHeight(); } else { document.addEventListener('DOMContentLoaded', sendHeight); }
            })();
        </script>
        HTML;
        $iframeDoc = str_contains($renderedHtml, '</body>')
            ? str_replace('</body>', $resizeScript.'</body>', $renderedHtml)
            : $renderedHtml.$resizeScript;
    @endphp

    <div class="flex justify-center overflow-x-auto rounded-xl border border-gray-200 bg-gray-100/70 p-4 dark:border-gray-700 dark:bg-gray-900/50">
        <div
            :style="viewMode === 'desktop' ? 'width: 100%; max-width: 640px;' : 'width: 375px;'"
            class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm transition-all duration-200 dark:border-gray-700"
        >
            <iframe
                sandbox="allow-scripts"
                srcdoc="{{ $iframeDoc }}"
                :style="'height: ' + frameHeight + 'px;'"
                class="w-full border-0"
                title="Live Email Preview"
            ></iframe>
        </div>
    </div>
</div>
