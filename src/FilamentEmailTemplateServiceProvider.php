<?php

declare(strict_types=1);

namespace A21ns1g4ts\FilamentEmailTemplate;

use A21ns1g4ts\FilamentEmailTemplate\Commands\SyncEmailTemplatesCommand;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateRenderer;
use A21ns1g4ts\FilamentEmailTemplate\Services\HtmlBeautifierService;
use A21ns1g4ts\FilamentEmailTemplate\Services\UnlayerDesignCompiler;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentEmailTemplateServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-email-template';

    public static string $viewNamespace = 'filament-email-template';

    public function configurePackage(Package $package): void
    {
        $package->name(static::$name)
            ->hasConfigFile()
            ->hasMigration('create_email_templates_table')
            ->hasViews(static::$viewNamespace)
            ->hasCommands([
                SyncEmailTemplatesCommand::class,
            ])
            ->hasInstallCommand(function (InstallCommand $command): void {
                $command
                    ->publishConfigFile()
                    ->publishMigrations()
                    ->askToRunMigrations()
                    ->askToStarRepoOnGitHub('a21ns1g4ts/filament-email-template');
            });
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(UnlayerDesignCompiler::class);
        $this->app->singleton(HtmlBeautifierService::class);
        $this->app->singleton(EmailTemplateRenderer::class);
        $this->app->singleton(EmailTemplateCatalog::class);
    }
}
