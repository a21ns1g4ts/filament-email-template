@php
    $groups = (array) config('filament-email-template.variable_groups', []);

    if ($groups === []) {
        $mergeTags = (array) config('filament-email-template.merge_tags', []);
        if ($mergeTags !== []) {
            $groups = [
                [
                    'title' => 'Variáveis disponíveis',
                    'icon' => 'heroicon-m-code-bracket',
                    'color' => 'primary',
                    'variables' => $mergeTags,
                ],
            ];
        }
    }
@endphp

<div class="space-y-4 py-2">
    <div class="border-b border-gray-200 pb-2 dark:border-gray-700">
        <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100">
            Dicionário de Variáveis Disponíveis
        </h3>
        <p class="text-xs text-gray-500 dark:text-gray-400">
            Utilize qualquer uma das tags abaixo no assunto, preheader ou corpo do template. Elas serão substituídas automaticamente no envio.
        </p>
    </div>

    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
        @foreach ($groups as $group)
            @php
                $title = (string) ($group['title'] ?? 'Variáveis');
                $icon = (string) ($group['icon'] ?? 'heroicon-m-code-bracket');
                $variables = (array) ($group['variables'] ?? []);
            @endphp

            <div class="space-y-3 rounded-xl border border-gray-200 bg-white p-4 dark:border-gray-700 dark:bg-gray-800">
                <div class="text-primary-600 dark:text-primary-400 flex items-center gap-2 text-sm font-semibold">
                    <x-filament::icon :icon="$icon" class="h-4 w-4" />
                    <span>{{ $title }}</span>
                </div>

                <ul class="space-y-2 divide-y divide-gray-100 font-mono text-xs dark:divide-gray-700">
                    @foreach ($variables as $tag => $description)
                        <li class="flex items-center justify-between gap-3 pt-2">
                            <span class="text-primary-700 dark:text-primary-300 shrink-0 font-bold">&#123;&#123; {{ $tag }} &#125;&#125;</span>
                            <span class="font-sans text-right text-gray-500 dark:text-gray-400">{{ $description }}</span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </div>
</div>
