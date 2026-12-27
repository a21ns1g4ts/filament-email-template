<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate\Widgets;

use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EmailTemplateStatsWidget extends BaseWidget
{
    protected string $view = 'filament-email-template::widgets.stats-widget';

    protected function getStats(): array
    {
        /** @var class-string<EmailTemplate> $modelClass */
        $modelClass = (string) config('filament-email-template.model', EmailTemplate::class);
        $baseQuery = $modelClass::query()->toBase();

        if (FilamentEmailTemplatePlugin::get()->isSystemOnly()) {
            $baseQuery->where('scope', 'system');
        }

        $total = (clone $baseQuery)->count();
        $defaults = (clone $baseQuery)->where('is_default', true)->count();
        $system = (clone $baseQuery)->where('is_system', true)->count();
        $sentCount = (int) (clone $baseQuery)->sum('sent_count');

        return [
            Stat::make('Total de Templates', (string) $total)
                ->description('Modelos cadastrados')
                ->icon('heroicon-o-envelope')
                ->color('gray'),

            Stat::make('Modelos Padrão', (string) $defaults)
                ->description('Ativos como padrão por evento')
                ->icon('heroicon-o-sparkles')
                ->color('success'),

            Stat::make('Templates do Sistema', (string) $system)
                ->description('Protegidos contra exclusão')
                ->icon('heroicon-o-lock-closed')
                ->color('warning'),

            Stat::make('E-mails Enviados', number_format($sentCount, 0, ',', '.'))
                ->description('Total disparado pelas automações')
                ->icon('heroicon-o-paper-airplane')
                ->color('info'),
        ];
    }
}
