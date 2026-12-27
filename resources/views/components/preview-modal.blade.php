<div class="space-y-3">
    <div class="rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-600 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300">
        <span class="font-semibold text-gray-900 dark:text-white">Assunto:</span>
        {{ $subject }}
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-700">
        <iframe
            sandbox=""
            srcdoc="{{ $html }}"
            class="h-[520px] w-full border-0"
            title="Email Preview"
        ></iframe>
    </div>
</div>
