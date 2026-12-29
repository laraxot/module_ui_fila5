<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit;

use Illuminate\Support\Facades\Config;
use Modules\UI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Con la registrazione pubblica spenta la pagina /{lang}/auth/register risponde 404
 * (EnsureRegistrationEnabled). Gli header mostravano comunque «Registrati»: link morto
 * sulla home pubblica in italiano e in inglese (#1315, audit 26/12).
 */

it('non mostra «Registrati» nell\'header se la registrazione pubblica e\' spenta', function (): void {
    Config::set('auth.registration_enabled', false);

    $html = (string) $this->blade('<x-ui.app.header />');

    Assert::assertStringContainsString('/auth/login', $html);
    Assert::assertStringNotContainsString('/auth/register', $html);
});

it('mostra «Registrati» nell\'header se la registrazione pubblica e\' accesa', function (): void {
    Config::set('auth.registration_enabled', true);

    $html = (string) $this->blade('<x-ui.app.header />');

    Assert::assertStringContainsString('/auth/register', $html);
});
