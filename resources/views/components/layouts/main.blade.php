<?php

declare(strict_types=1);
?>
{{--
  Contratto Filament 5.x — Configuring your layout:
  https://filamentphp.com/docs/5.x/introduction/installation#configuring-your-layout

  In PTVX non esiste Modules/Cms (head/foot cms::*). Questo layout UI e' lo
  SSoT document-shell: @filamentStyles in <head>, @filamentScripts a fine <body>.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{-- Dark mode early: evita flicker --}}
        <script nonce="{{ \Illuminate\Support\Facades\Vite::cspNonce() }}">
            if (typeof(Storage) !== "undefined") {
                if(localStorage.getItem('dark_mode') && localStorage.getItem('dark_mode') == 'true'){
                    document.documentElement.classList.add('dark');
                }
            }
        </script>

        <style>[x-cloak] { display: none !important; }</style>

        {{-- OBBLIGATORIO in <head>. Solo i pacchetti che servono al front office
             (come Themes/Zero main, #1296/#1298): @filamentStyles senza elenco
             caricava anche gli asset custom dei pannelli admin (pagine-dichiarate,
             back-office-utilities, header-actions-wrap, record-anchor-highlight)
             su ogni pagina pubblica, render-blocking per l'LCP (round6: 714 KB,
             LCP cookiebar 1,86-2,09 s in locale). Niente tables: nessuna tabella
             Filament nel layout pubblico. --}}
        @php
            // Vetrine guest senza widget Filament (home, legali): actions/forms/schemas
            // sono peso morto render-blocking, come nel layout Zero (#1296, corsia D
            // story 6266). Auth e pagine con widget tengono la lista piena.
            $isShowcaseGuest = auth()->guest() && preg_match('#^(?:[a-z]{2}/?)?(?:privacy|terms|cookie-policy|about|contact)?$#', request()->path()) === 1;
            $filamentPackages = $isShowcaseGuest
                ? ['filament/filament', 'filament/support', 'filament/notifications', 'gdpr']
                : ['filament/filament', 'filament/support', 'filament/actions', 'filament/forms', 'filament/schemas', 'filament/notifications', 'gdpr'];
        @endphp
        @filamentStyles($filamentPackages)
        {{-- Solo il CSS: Livewire inietta da solo i propri script, Alpine compreso. Un ingresso
             js in piu' riemetterebbe app.css (preload+stylesheet), che importa (round7 #1296). --}}
        @vite(['resources/css/app.css'])

        {{-- SEO: description, robots, canonical, hreflang e Open Graph come il tema Zero (#1315, story 6215) --}}
        @php
            $head = app(\Modules\UI\Actions\Head\GetDocumentHeadDataAction::class)->execute(
                isset($title) ? (string) $title : null,
                isset($description) ? (string) $description : null,
                isset($canonical) ? (string) $canonical : null,
            );
        @endphp
        <title>{{ $head['title'] }}</title>
        @if ($head['description'] !== null)
            <meta name="description" content="{{ $head['description'] }}">
        @endif
        <meta name="robots" content="{{ $head['robots'] }}">
        <link rel="canonical" href="{{ $head['canonical'] }}">
        @foreach ($head['hreflang'] as $hreflang => $alternateUrl)
            <link rel="alternate" hreflang="{{ $hreflang }}" href="{{ $alternateUrl }}">
        @endforeach
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="{{ $head['site_name'] }}">
        <meta property="og:title" content="{{ $head['title'] }}">
        @if ($head['description'] !== null)
            <meta property="og:description" content="{{ $head['description'] }}">
        @endif
        <meta property="og:url" content="{{ $head['canonical'] }}">
        <meta property="og:locale" content="{{ $head['og_locale'] }}">
    </head>
    <body class="min-h-screen antialiased bg-white dark:bg-gradient-to-b dark:from-gray-950 dark:to-gray-900">
        {{-- Skip link (WCAG 2.4.1, corsia D story 6266): il layout Zero lo aveva,
             questo guscio UI che serve davvero le vetrine no. --}}
        <a href="#main-content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:rounded-md focus:bg-primary-700 focus:px-4 focus:py-3 focus:text-white">
            {{ __('pub_theme::layout.skip_link.main_content.label') }}
        </a>
        <main id="main-content" tabindex="-1">
            {{ $slot }}
        </main>

        {{-- Flash Filament: sempre, mai avvolto in auth --}}
        @livewire('notifications')

        {{-- OBBLIGATORIO a fine <body> --}}
        @filamentScripts($filamentPackages)
        @livewire(\Modules\UI\Filament\Widgets\ToastWidget::class)
    </body>
</html>
