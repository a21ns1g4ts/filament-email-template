# Filament Email Template

[![Latest Version on Packagist](https://img.shields.io/packagist/v/a21ns1g4ts/filament-email-template.svg?style=flat-square)](https://packagist.org/packages/a21ns1g4ts/filament-email-template)
[![Total Downloads](https://img.shields.io/packagist/dt/a21ns1g4ts/filament-email-template.svg?style=flat-square)](https://packagist.org/packages/a21ns1g4ts/filament-email-template)
[![GitHub Tests Action Status](https://img.shields.io/github/actions/workflow/status/a21ns1g4ts/filament-email-template/tests.yml?branch=main&label=tests&style=flat-square)](https://github.com/a21ns1g4ts/filament-email-template/actions?query=workflow%3Atests+branch%3Amain)
[![GitHub Code Style Action Status](https://img.shields.io/github/actions/workflow/status/a21ns1g4ts/filament-email-template/fix-code-style.yml?branch=main&label=code%20style&style=flat-square)](https://github.com/a21ns1g4ts/filament-email-template/actions?query=workflow%3A"Fix+PHP+code+styling"+branch%3Amain)
[![PHPStan](https://img.shields.io/github/actions/workflow/status/a21ns1g4ts/filament-email-template/phpstan.yml?branch=main&label=phpstan&style=flat-square)](https://github.com/a21ns1g4ts/filament-email-template/actions?query=workflow%3Aphpstan+branch%3Amain)
[![Codecov](https://img.shields.io/codecov/c/github/a21ns1g4ts/filament-email-template/main.svg?style=flat-square)](https://codecov.io/gh/a21ns1g4ts/filament-email-template)
[![License](https://img.shields.io/packagist/l/a21ns1g4ts/filament-email-template.svg?style=flat-square)](LICENSE.md)

Block-based visual email template manager for **Filament 5** powered by **Unlayer**, combining:
- Native Unlayer block designs (`row_header`, `row_body`, `row_footer`, `heading`, `text`, `button`, `divider`, `image`) compiled to responsive HTML via `UnlayerDesignCompiler`.
- Full visual designer page (`DesignEmailTemplate`) with fullscreen mode, test email sending, and base JSON file persistence.
- Code editor tab with dynamic variable tags bar, HTML prettify/minify, and block recompilation.
- Multi-scope resolution (`system` defaults vs `app` / `tenant` overrides) so the same package works cleanly in both `/sysadmin` and tenant/app panels.

## Installation

```bash
composer require a21ns1g4ts/filament-email-template:^5.0
php artisan vendor:publish --tag="filament-email-template-config"
php artisan vendor:publish --tag="filament-email-template-migrations"
php artisan migrate
php artisan email-templates:sync
```

## Usage

Register the plugin in your Filament panel provider:

```php
use A21ns1g4ts\FilamentEmailTemplate\FilamentEmailTemplatePlugin;

$panel->plugin(
    FilamentEmailTemplatePlugin::make()
        ->navigationGroup('Comunicação')
        ->navigationLabel('Templates de e-mail')
        ->navigationIcon('heroicon-o-envelope-open')
        ->navigationSort(20)
        ->navigationBadge(true)
        ->systemOnly(true) // optional: show only system-scoped templates
);
```

## Rendering Templates

```php
use A21ns1g4ts\FilamentEmailTemplate\Services\EmailTemplateRenderer;

$rendered = app(EmailTemplateRenderer::class)->renderForEvent(
    eventKey: 'auth.password-reset',
    variables: [
        'user_name' => 'Dani',
        'action_url' => 'https://example.com/reset',
    ],
    appId: $appId, // optional: prefers app-scoped override over system default
);
```

## License

MIT
