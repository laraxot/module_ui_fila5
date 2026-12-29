<?php

declare(strict_types=1);

namespace Modules\UI\Tests\Unit;

use Modules\UI\Tests\TestCase;
use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\preg_match_all;

uses(TestCase::class);

/*
 * I layout di UI (components/layouts/main) caricano il build Vite della radice
 * (`laravel/vite.config.js`). Due difetti lo rendevano inutilizzabile (#1315):
 * il manifest finiva in laravel/public mentre public_path() e' public_html, e
 * Tailwind 4 scansionava tutti i 23.000 file del monorepo esaurendo la memoria.
 */

it('scrive il build della radice nella cartella pubblica che l\'applicazione legge', function (): void {
    $config = file_get_contents(base_path('vite.config.js'));

    Assert::assertSame('public_html', basename(public_path()));
    Assert::assertMatchesRegularExpression("/publicDirectory:\\s*'\\.\\.\\/public_html'/", $config);
});

it('limita la scansione di Tailwind alle viste e alle classi PHP', function (): void {
    $css = file_get_contents(resource_path('css/app.css'));

    Assert::assertStringContainsString("@import 'tailwindcss' source(none);", $css);
    Assert::assertStringContainsString("@source '../../Modules/*/resources/views/**/*.blade.php';", $css);

    preg_match_all("/@source '([^']+)';/", $css, $matches);
    foreach ($matches[1] as $pattern) {
        // un glob che termina in una cartella con `*` in mezzo non trova nulla: serve il nome dei file
        Assert::assertMatchesRegularExpression('/\*\.[a-z.]+$/', $pattern, $pattern);
    }
});
