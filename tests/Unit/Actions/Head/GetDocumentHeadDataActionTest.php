<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit\Actions\Head;

use Illuminate\Http\Request;
use Modules\UI\Actions\Head\GetDocumentHeadDataAction;
use Modules\UI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * Il layout di UI emetteva solo <title> (#1315, story 6215). Ora prepara gli stessi
 * meta del tema Zero: robots, canonical, hreflang e Open Graph.
 */

/**
 * @return array{title: string, description: string|null, robots: string, indexable: bool, canonical: string, site_name: string, og_locale: string, hreflang: array<string, string>}
 */
function uiDocumentHeadFor(string $path): array
{
    app()->instance('request', Request::create('http://quaeris.test'.$path));

    return app(GetDocumentHeadDataAction::class)->execute();
}

it('su una pagina pubblica dichiara indicizzazione, canonical e lingue alternative', function (): void {
    $head = uiDocumentHeadFor('/it');

    Assert::assertTrue($head['indexable']);
    Assert::assertStringStartsWith('index', $head['robots']);
    Assert::assertSame('http://quaeris.test/it', $head['canonical']);
    Assert::assertArrayHasKey('x-default', $head['hreflang']);
    Assert::assertMatchesRegularExpression('/^[a-z]{2}_[A-Z]{2}$/', $head['og_locale']);
    Assert::assertNotSame('', $head['site_name']);
});

it('sulle pagine riservate chiede noindex e non dichiara lingue alternative', function (): void {
    $head = uiDocumentHeadFor('/it/auth/login');

    Assert::assertFalse($head['indexable']);
    Assert::assertStringStartsWith('noindex', $head['robots']);
    Assert::assertSame([], $head['hreflang']);
});

it('preferisce titolo, descrizione e canonical passati dalla pagina', function (): void {
    app()->instance('request', Request::create('http://quaeris.test/it'));

    $head = app(GetDocumentHeadDataAction::class)->execute('Pagina', '  Testo della pagina ', 'http://quaeris.test/it/x');

    Assert::assertSame('Pagina', $head['title']);
    Assert::assertSame('Testo della pagina', $head['description']);
    Assert::assertSame('http://quaeris.test/it/x', $head['canonical']);
});

it('ignora una descrizione vuota passata dalla pagina', function (): void {
    app()->instance('request', Request::create('http://quaeris.test/it'));

    $withBlank = app(GetDocumentHeadDataAction::class)->execute(null, '   ');
    $withoutAny = app(GetDocumentHeadDataAction::class)->execute();

    Assert::assertSame($withoutAny['description'], $withBlank['description']);
    Assert::assertNotSame('', $withBlank['description']);
});
