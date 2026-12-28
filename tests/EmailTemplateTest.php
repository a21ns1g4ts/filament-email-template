<?php

declare(strict_types=1);

use A21ns1g4ts\FilamentEmailTemplate\Clusters\EmailTemplatesCluster;
use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;
use A21ns1g4ts\FilamentEmailTemplate\Models\EmailTemplate;
use A21ns1g4ts\FilamentEmailTemplate\Pages\EmailTemplateStudioPage;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource;
use A21ns1g4ts\FilamentEmailTemplate\Resources\EmailTemplateResource\Pages\ListEmailTemplates;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateCatalog;
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateRenderer;
use A21ns1g4ts\FilamentEmailTemplate\Services\HtmlBeautifierService;
use A21ns1g4ts\FilamentEmailTemplate\Services\UnlayerDesignCompiler;
use Filament\Facades\Filament;
use Filament\Panel;

it('builds a native block-based Unlayer design and compiles it to responsive HTML', function (): void {
    $design = UnlayerDesignCompiler::createStandardDesign(
        eyebrow: 'Segurança',
        heading: 'Redefina sua senha',
        intro: 'Olá {{ user_name }}, clique abaixo.',
        details: ['Validade' => '60 minutos'],
        ctaLabel: 'Redefinir senha',
        ctaUrl: '{{ action_url }}',
        accentColor: '#2563eb',
    );

    $rows = $design['body']['rows'] ?? [];
    $headerContents = $rows[0]['columns'][0]['contents'] ?? [];
    $bodyContents = $rows[1]['columns'][0]['contents'] ?? [];

    expect($rows)->toHaveCount(3)
        ->and($headerContents[0]['type'])->toBe('text')
        ->and($headerContents[1]['type'])->toBe('heading')
        ->and($bodyContents[0]['type'])->toBe('text')
        ->and($bodyContents[1]['id'])->toBe('content_details_table')
        ->and($bodyContents[2]['type'])->toBe('button');

    $html = app(UnlayerDesignCompiler::class)->compile($design, 'Redefina sua senha');

    expect($html)
        ->toContain('<!DOCTYPE html')
        ->toContain('Redefina sua senha')
        ->toContain('Validade')
        ->toContain('60 minutos')
        ->toContain('href="{{ action_url }}"');
});

it('syncs built-in block-based auth and team default templates without overwriting edited ones', function (): void {
    $this->artisan('email-templates:sync')->assertSuccessful();

    $verify = EmailTemplate::query()->where('event_key', 'auth.email-verification')->first();
    $reset = EmailTemplate::query()->where('event_key', 'auth.password-reset')->first();
    $welcome = EmailTemplate::query()->where('event_key', 'auth.welcome')->first();
    $invite = EmailTemplate::query()->where('event_key', 'team.invitation')->first();

    expect($verify)->not->toBeNull()
        ->and($verify->hasDesign())->toBeTrue()
        ->and($verify->html)->toContain('Verificar e-mail')
        ->and($reset?->html)->toContain('Redefinir senha')
        ->and($welcome?->html)->toContain('Acessar plataforma')
        ->and($invite?->html)->toContain('Aceitar convite');

    $verify->update(['subject' => 'Assunto customizado']);

    $this->artisan('email-templates:sync')->assertSuccessful();
    expect($verify->fresh()->subject)->toBe('Assunto customizado');

    $this->artisan('email-templates:sync --force')->assertSuccessful();
    expect($verify->fresh()->subject)->toBe('Verifique seu e-mail');
});

it('renders placeholders and conditionals and prefers scoped overrides over system defaults', function (): void {
    EmailTemplate::query()->create([
        'name' => 'Global',
        'slug' => 'global-test',
        'event_key' => 'order.paid',
        'subject' => 'Pedido {{ order.code }}',
        'html' => '<p>Global: {{ order.code }}{{#if note}} - {{ note }}{{/if}}{{#unless discount}} sem desconto{{/unless}}</p>',
        'scope' => 'system',
        'is_active' => true,
        'status' => 'published',
    ]);

    EmailTemplate::query()->create([
        'name' => 'App Override',
        'slug' => 'app-test',
        'event_key' => 'order.paid',
        'subject' => 'Loja {{ order.code }}',
        'html' => '<p>App: {{ order.code }}</p>',
        'scope' => 'app',
        'app_id' => '42',
        'is_active' => true,
        'status' => 'published',
    ]);

    $renderer = app(EmailTemplateRenderer::class);

    $globalResult = $renderer->renderForEvent('order.paid', [
        'order' => ['code' => '#100'],
        'note' => 'VIP',
    ]);

    $appResult = $renderer->renderForEvent('order.paid', [
        'order' => ['code' => '#100'],
    ], appId: '42');

    expect($globalResult['subject'])->toBe('Pedido #100')
        ->and($globalResult['html'])->toBe('<p>Global: #100 - VIP sem desconto</p>')
        ->and($appResult['subject'])->toBe('Loja #100')
        ->and($appResult['html'])->toBe('<p>App: #100</p>');
});

it('minifies html while preserving outlook conditional comments', function (): void {
    $raw = "<!--[if mso]><table><tr><td>MSO</td></tr></table><![endif]-->\n  <div>\n    <p>Hello</p>\n  </div>";
    $minified = app(HtmlBeautifierService::class)->minify($raw);

    expect($minified)
        ->toContain('<!--[if mso]>')
        ->toContain('<div><p>Hello</p></div>');
});

it('saves and loads base JSON design files via catalog', function (): void {
    $tmpDir = sys_get_temp_dir() . '/fet-test-' . uniqid();
    config()->set('filament-email-template.base_templates_path', $tmpDir);

    $design = UnlayerDesignCompiler::createStandardDesign(
        eyebrow: 'Test',
        heading: 'Saved Design',
        intro: 'Body',
    );

    $saved = EmailTemplateCatalog::saveBaseTemplateFile('custom.event', $design);
    $loaded = EmailTemplateCatalog::loadBaseTemplateFile('custom.event');

    expect(file_exists($saved['path']))->toBeTrue()
        ->and($loaded['body']['rows'][0]['columns'][0]['contents'][1]['values']['text'])->toBe('Saved Design');

    @unlink($saved['path']);
    @rmdir($tmpDir);
});

it('registers resource through plugin without leaking to other panels', function (): void {
    $panelWithPlugin = Panel::make()->id('sysadmin')->plugin(FilamentEmailTemplatePlugin::make());
    $panelWithoutPlugin = Panel::make()->id('other');

    expect($panelWithPlugin->getResources())->toContain(EmailTemplateResource::class)
        ->and($panelWithoutPlugin->getResources())->not->toContain(EmailTemplateResource::class);
});

it('protects system templates when protectSystemTemplates is enabled', function (): void {
    $systemTemplate = new EmailTemplate(['is_system' => true, 'event_key' => 'auth.password-reset']);
    $customTemplate = new EmailTemplate(['is_system' => false, 'event_key' => 'custom.welcome']);

    $plugin = FilamentEmailTemplatePlugin::make()->protectSystemTemplates(true);

    expect($plugin->isProtectedSystemTemplate($systemTemplate))->toBeTrue()
        ->and($plugin->isProtectedSystemTemplate($customTemplate))->toBeFalse();

    $plugin->protectSystemTemplates(false);
    expect($plugin->isProtectedSystemTemplate($systemTemplate))->toBeFalse();
});

it('bundles unlayer pt-BR translations in the package', function (): void {
    $path = __DIR__ . '/../resources/lang/unlayer/pt-BR.json';

    expect(file_exists($path))->toBeTrue()
        ->and(json_decode((string) file_get_contents($path), true))->toBeArray();
});

it('registers only the unified resource by default and allows opting into standalone studio and cluster', function (): void {
    $panelDefault = Panel::make()->id('default-unified')->plugin(FilamentEmailTemplatePlugin::make());
    $panelWithCluster = Panel::make()->id('with-cluster')->plugin(
        FilamentEmailTemplatePlugin::make()
            ->useCluster(true)
            ->registerStudio(true)
    );
    $panelWithoutPlugin = Panel::make()->id('no-plugin');

    expect($panelDefault->getResources())->toContain(EmailTemplateResource::class)
        ->and($panelDefault->getPages())->not->toContain(EmailTemplateStudioPage::class)
        ->and($panelDefault->getPages())->not->toContain(EmailTemplatesCluster::class)
        ->and($panelWithCluster->getPages())->toContain(EmailTemplatesCluster::class)
        ->and($panelWithCluster->getPages())->toContain(EmailTemplateStudioPage::class)
        ->and($panelWithCluster->getClusteredComponents(EmailTemplatesCluster::class))->toContain(EmailTemplateStudioPage::class)
        ->and($panelWithCluster->getClusteredComponents(EmailTemplatesCluster::class))->toContain(EmailTemplateResource::class)
        ->and($panelWithoutPlugin->getPages())->not->toContain(EmailTemplateStudioPage::class)
        ->and($panelWithoutPlugin->getPages())->not->toContain(EmailTemplatesCluster::class);
});

it('unifies studio and table view modes on ListEmailTemplates with metrics, filtering, and actions', function (): void {
    $panel = Panel::make()->id('studio-test')->plugin(
        FilamentEmailTemplatePlugin::make()->defaultViewMode('table')
    );
    Filament::registerPanel($panel);
    Filament::setCurrentPanel($panel);

    $page = new ListEmailTemplates;
    $page->mount();

    expect($page->viewMode)->toBe('table');

    $page->viewMode = 'grid';

    $metrics = $page->getMetricsProperty();
    expect($metrics['total'])->toBe(4)
        ->and($metrics['ativos'])->toBe(4)
        ->and($metrics['padrao'])->toBe(4)
        ->and($metrics['sistema'])->toBe(4);

    $sections = $page->getSectionsProperty();
    expect($sections->has('auth.email-verification'))->toBeTrue()
        ->and($sections['auth.email-verification']['has_default'])->toBeTrue();

    $page->studioSearch = 'redefinição';
    expect($page->getSectionsProperty())->toHaveCount(1)
        ->and($page->getSectionsProperty()->has('auth.password-reset'))->toBeTrue();

    $page->studioSearch = '';
    $verify = EmailTemplate::query()->where('event_key', 'auth.email-verification')->firstOrFail();

    // Blocking toggle on active default
    $page->toggleAtivo($verify->id);
    expect($verify->fresh()->is_active)->toBeTrue();

    // Clone template
    $page->cloneTemplate($verify->id);
    $clone = EmailTemplate::query()->where('name', "{$verify->name} (Cópia)")->firstOrFail();
    expect($clone->is_system)->toBeFalse()
        ->and($clone->is_default)->toBeFalse()
        ->and($clone->sent_count)->toBe(0);

    // Toggle non-default clone
    $page->toggleAtivo($clone->id);
    expect($clone->fresh()->is_active)->toBeFalse();

    // Set default switches default and re-activates
    $page->setDefault($clone->id);
    expect($clone->fresh()->is_default)->toBeTrue()
        ->and($clone->fresh()->is_active)->toBeTrue()
        ->and($verify->fresh()->is_default)->toBeFalse();

    // Preview modal rendering
    $page->openPreview($verify->id);
    expect($page->getActivePreviewTemplate()?->id)->toBe($verify->id)
        ->and($page->getRenderedPreviewSubjectProperty())->toContain('Verifique seu e-mail')
        ->and($page->getRenderedPreviewHtmlProperty())->toContain('<!DOCTYPE');

    $page->closePreview();
    expect($page->getActivePreviewTemplate())->toBeNull();
});

it('supports custom protection rules via protectUsing callback', function (): void {
    $plugin = FilamentEmailTemplatePlugin::make()
        ->protectUsing(fn (EmailTemplate $record): bool => str_starts_with((string) $record->event_key, 'locked.'));

    $locked = new EmailTemplate(['is_system' => false, 'event_key' => 'locked.invoice']);
    $system = new EmailTemplate(['is_system' => true, 'event_key' => 'auth.password-reset']);

    expect($plugin->isProtectedSystemTemplate($locked))->toBeTrue()
        ->and($plugin->isProtectedSystemTemplate($system))->toBeFalse();
});

it('supports per-panel model, dynamic sample variables, custom syncDefaults, and non-scoped tables', function (): void {
    config()->set('filament-email-template.use_scope_columns', false);

    $syncedForce = null;
    $plugin = FilamentEmailTemplatePlugin::make()
        ->model(EmailTemplate::class)
        ->useScopeColumns(false)
        ->sampleVariablesUsing(fn (): array => ['prefeitura' => ['nome' => 'Prefeitura Teste']])
        ->syncDefaultsUsing(function (bool $force) use (&$syncedForce): array {
            $syncedForce = $force;

            return ['created' => 2, 'updated' => 1];
        })
        ->canAccessUsing(fn (): bool => false);

    $panel = Panel::make()->id('custom-hooks')->plugin($plugin);
    Filament::registerPanel($panel);
    Filament::setCurrentPanel($panel);

    $instance = new EmailTemplate(['name' => 'No Scope']);

    expect(array_key_exists('scope', $instance->getAttributes()))->toBeFalse()
        ->and($plugin->usesScopeColumns())->toBeFalse()
        ->and($plugin->getSampleVariables())->toBe(['prefeitura' => ['nome' => 'Prefeitura Teste']])
        ->and($plugin->syncDefaults(true))->toBe(['created' => 2, 'updated' => 1])
        ->and($syncedForce)->toBeTrue()
        ->and(EmailTemplateResource::canAccess())->toBeFalse();
});
