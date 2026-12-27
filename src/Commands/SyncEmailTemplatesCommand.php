<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Commands;

use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use Illuminate\Console\Command;

class SyncEmailTemplatesCommand extends Command
{
    protected $signature = 'email-templates:sync {--force : Overwrite existing template subject, design and HTML}';

    protected $description = 'Sync default block-based email templates into the database.';

    public function handle(EmailTemplateCatalog $catalog): int
    {
        $result = $catalog->syncDefaults(force: (bool) $this->option('force'));

        $this->components->info(
            "Templates sincronizados. Criados: {$result['created']}. Atualizados: {$result['updated']}."
        );

        return self::SUCCESS;
    }
}
