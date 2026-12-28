<div class="space-y-1.5 py-2.5">
    <div class="flex flex-wrap items-center gap-2">
        <span class="text-base font-semibold text-gray-900 dark:text-white">
            {{ $record->name }}
        </span>

        @if ($record->is_system)
            <span
                class="inline-flex items-center gap-1 rounded-full border border-amber-200/80 bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 dark:border-amber-800 dark:bg-amber-950/40 dark:text-amber-400"
            >
                <x-filament::icon
                    icon="heroicon-m-lock-closed"
                    class="h-3 w-3"
                />
                Sistema
            </span>
        @endif

        @if ($record->is_default)
            <span
                class="inline-flex items-center gap-1 rounded-full border border-emerald-200/80 bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 dark:border-emerald-800 dark:bg-emerald-950/40 dark:text-emerald-400"
            >
                <x-filament::icon
                    icon="heroicon-m-sparkles"
                    class="h-3 w-3"
                />
                Padrão
            </span>
        @endif

        @if (! $record->is_active)
            <span
                class="inline-flex items-center rounded-full border border-gray-200 bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-500 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400"
            >
                Inativo
            </span>
        @endif
    </div>

    @if ($record->subject || $record->description)
        <p class="line-clamp-1 text-xs text-gray-600 dark:text-gray-400">
            <span class="font-medium text-gray-700 dark:text-gray-300">Assunto:</span>
            {{ $record->subject ?: $record->description }}
        </p>
    @endif

    @php
        $eventLabels = (array) config('filament-email-template.event_labels', []);
        $colorClasses = [
            'primary' => 'bg-primary-50 text-primary-700 dark:bg-primary-950/40 dark:text-primary-400',
            'success' => 'bg-emerald-50 text-emerald-700 dark:bg-emerald-950/40 dark:text-emerald-400',
            'danger' => 'bg-rose-50 text-rose-700 dark:bg-rose-950/40 dark:text-rose-400',
            'info' => 'bg-indigo-50 text-indigo-700 dark:bg-indigo-950/40 dark:text-indigo-400',
            'teal' => 'bg-teal-50 text-teal-700 dark:bg-teal-950/40 dark:text-teal-400',
            'warning' => 'bg-purple-50 text-purple-700 dark:bg-purple-950/40 dark:text-purple-400',
            'gray' => 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-300',
        ];
        $eventMeta = $eventLabels[$record->event_key ?? ''] ?? null;
        $evLabel = is_array($eventMeta)
            ? (string) ($eventMeta['label'] ?? ($record->event_key ?: 'Geral'))
            : ($record->event_key ?: 'Geral');
        $evColor = is_array($eventMeta) ? (string) ($eventMeta['color'] ?? 'gray') : 'gray';
        $evClass = $colorClasses[$evColor] ?? $colorClasses['gray'];
    @endphp

    <div
        class="flex flex-wrap items-center gap-2.5 pt-0.5 text-xs text-gray-500 dark:text-gray-400"
    >
        <span
            class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-md font-medium text-xs {{ $evClass }}"
        >
            <x-filament::icon
                icon="heroicon-m-bolt"
                class="h-3 w-3"
            />
            {{ $evLabel }}
        </span>

        <span>&bull;</span>
        <span class="inline-flex items-center gap-1">
            <x-filament::icon
                icon="heroicon-m-envelope"
                class="h-3.5 w-3.5 text-gray-400"
            />
            {{ number_format($record->sent_count, 0, ',', '.') }} envios
        </span>

        <span>&bull;</span>
        <span class="inline-flex items-center gap-1">
            <x-filament::icon
                icon="heroicon-m-clock"
                class="h-3.5 w-3.5 text-gray-400"
            />
            Atualizado {{ $record->updated_at?->diffForHumans() ?? 'recentemente' }}
        </span>

        @if ($record->last_tested_at)
            <span>&bull;</span>
            <span
                class="inline-flex items-center gap-1 font-medium text-emerald-600 dark:text-emerald-400"
            >
                <x-filament::icon
                    icon="heroicon-m-check-circle"
                    class="h-3.5 w-3.5"
                />
                Testado {{ $record->last_tested_at->diffForHumans() }}
            </span>
        @endif
    </div>
</div>
