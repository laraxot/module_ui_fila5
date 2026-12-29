<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/**
 * Corsia D 2026-12-27 (story 6266): il guscio UI serve le vetrine Zero.
 * Senza token primary nel CSS root la CTA home era bianca su bianco
 * (pa11y WCAG2AA contrasto 1:1); senza skip link la tastiera partiva
 * dal banner cookie; sulle vetrine guest actions/forms/schemas Filament
 * erano peso render-blocking senza widget che li usi.
 */
test('root css declares primary tokens used by zero theme views', function (): void {
    $css = (string) file_get_contents(dirname(__DIR__, 5).'/resources/css/app.css');
    expect($css)->toContain('@theme')
        ->toContain('--color-primary-700: rgb(29 78 216)')
        ->toContain('--color-primary-800: rgb(30 64 175)');
});

test('ui main layout has skip link, main landmark target and slim showcase packages', function (): void {
    $layout = (string) file_get_contents(dirname(__DIR__, 3).'/resources/views/components/layouts/main.blade.php');
    expect($layout)->toContain('href="#main-content"')
        ->toContain('<main id="main-content" tabindex="-1">')
        ->toContain('isShowcaseGuest')
        ->toContain("'filament/notifications', 'gdpr'");
});
