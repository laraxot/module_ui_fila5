<?php

declare(strict_types=1);

use function Safe\file_get_contents;

/*
 * Budget asset guest / LCP (corsia CSP+LCP 2026-12-27, story 6296; base
 * corsia D: home lab 9 richieste, 677 KB trasferiti, LCP throttled ~4,7 s
 * per payload livewire/filament/app.css). La guardia pinna il perimetro
 * slim delle vetrine guest: actions/forms/schemas/tables Filament non
 * rientrano sulle pagine senza widget. Misura reale: bin/e2e-csp-lcp-2026-12-27.mjs
 * (mediana LCP throttled x3, budget KB/richieste), lab dichiarato.
 */
test('showcase guest filament packages stay slim for lcp budget', function (): void {
    $layout = (string) file_get_contents(dirname(__DIR__, 3).'/resources/views/components/layouts/main.blade.php');

    expect($layout)->toContain('$filamentPackages = $isShowcaseGuest')
        ->toContain("? ['filament/filament', 'filament/support', 'filament/notifications', 'gdpr']");

    // Il ramo showcase (prima occorrenza della lista) non porta i pacchetti pesanti.
    $showcase = explode(':', explode('$filamentPackages = $isShowcaseGuest', $layout)[1])[0];
    expect($showcase)->not->toContain('filament/actions')
        ->not->toContain('filament/forms')
        ->not->toContain('filament/schemas')
        ->not->toContain('filament/tables');
});
