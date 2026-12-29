<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit;

use Illuminate\View\Compilers\BladeCompiler;
use Illuminate\View\Compilers\ComponentTagCompiler;
use Modules\UI\Tests\TestCase;
use PHPUnit\Framework\Assert;

uses(TestCase::class);

/*
 * I componenti anonimi senza prefisso di UI devono vincere sugli omonimi degli altri moduli:
 * il layouts/app di Chart oscurava quello di UI (pagine legali e reset password senza header ne'
 * meta), #1315 story 6215. `icon` non e' in elenco: <x-icon> e' il componente di classe di
 * Blade Icons, che vince su qualunque anonimo, quindi l'omonimo di Geo non oscura nulla.
 */

function uiResolvedComponentFile(string $name): string
{
    $blade = app(BladeCompiler::class);
    $view = (new ComponentTagCompiler($blade->getClassComponentAliases(), $blade->getClassComponentNamespaces(), $blade))
        ->componentClass($name);

    return str_replace(base_path().'/', '', app('view')->getFinder()->find($view));
}

it('risolve i componenti condivisi sul file di UI', function (string $name, string $file): void {
    Assert::assertSame('Modules/UI/resources/views/components/'.$file, uiResolvedComponentFile($name));
})->with([
    ['layouts.app', 'layouts/app.blade.php'],
    ['layouts.main', 'layouts/main.blade.php'],
    ['layouts.marketing', 'layouts/marketing.blade.php'],
    ['ui.logo', 'ui/logo.blade.php'],
]);

it('mette il percorso dei componenti di UI per primo', function (): void {
    $paths = app(BladeCompiler::class)->getAnonymousComponentPaths();
    $first = $paths[0] ?? null;
    Assert::assertIsArray($first);
    Assert::assertIsString($first['path'] ?? null);

    Assert::assertStringEndsWith('Modules/UI/resources/views/components', str_replace('\\', '/', $first['path']));
});
