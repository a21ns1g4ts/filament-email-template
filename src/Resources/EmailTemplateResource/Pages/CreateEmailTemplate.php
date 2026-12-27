<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages;

use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use A21ns1g4ts\FilamentEmailTemplate\Services\UnlayerDesignCompiler;
use Filament\Resources\Pages\CreateRecord;

class CreateEmailTemplate extends CreateRecord
{
    protected static string $resource = EmailTemplateResource::class;

    /**
     * @param  array<string, mixed>  $data
     * @return array<string, mixed>
     */
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        if (empty($data['design'])) {
            $design = UnlayerDesignCompiler::createStandardDesign(
                eyebrow: (string) config('filament-email-template.brand.name', 'Sistema'),
                heading: (string) ($data['subject'] ?? $data['name'] ?? 'Novo Template'),
                intro: 'Olá {{ user_name }},<br><br>Escreva aqui o conteúdo do seu e-mail.',
                details: [],
                ctaLabel: 'Acessar',
                ctaUrl: '{{ action_url }}',
            );

            $data['design'] = $design;

            if (blank($data['html'] ?? null)) {
                $data['html'] = app(UnlayerDesignCompiler::class)->compile($design, (string) ($data['subject'] ?? ''));
            }
        }

        return $data;
    }
}
