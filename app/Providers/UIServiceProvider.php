<?php

declare(strict_types=1);

namespace Modules\UI\Providers;

use Illuminate\View\Compilers\BladeCompiler;
use Modules\Xot\Actions\Module\GetModulePathByGeneratorAction;
use Modules\Xot\Providers\XotBaseServiceProvider;

/**
 * Service Provider per il modulo UI.
 *
 * Nota: la registrazione dei Blade components modulari avviene tramite GetModulePathByGeneratorAction
 * per garantire la corretta risoluzione dei path secondo la struttura dei moduli.
 *
 * Nessun binding Geo/Map/Location: dominio geografico non appartiene a UI
 * (vedi docs/geo-boundary.md): vive nel modulo Geo, che può dipendere da UI e non il contrario.
 *
 * @phpstan-type ModuleConfig array{name: string, alias: string, description: string, keywords: array<int, string>, priority: int, providers: array<int, class-string>}
 */
class UIServiceProvider extends XotBaseServiceProvider
{
    public string $name = 'UI';

    protected string $module_dir = __DIR__;

    protected string $module_ns = __NAMESPACE__;

    #[\Override]
    public function register(): void
    {
        parent::register();

        /*
         * Ogni modulo registra le sue viste in components/ come componenti anonimi senza prefisso, al boot e
         * in ordine alfabetico: per un nome presente in piu' moduli vince il primo. Cosi' il layouts/app di
         * Chart (lo scheletro d'esempio di Filament) oscurava quello di UI, e privacy, cookie policy e reset
         * password uscivano senza header, titolo, descrizione e canonical (#1315, story 6215). UI e' il design system: il suo percorso si registra qui, prima di ogni boot.
         * Niente cancellazioni negli altri moduli: sono superfici condivise (ADR Quaeris 0249).
         */
        $this->callAfterResolving('blade.compiler', static function (BladeCompiler $blade): void {
            $path = \dirname(__DIR__, 2).'/resources/views/components';
            if (is_dir($path)) {
                $blade->anonymousComponentPath($path);
            }
        });
    }

    public function getComponentViewPath(): string
    {
        return app(GetModulePathByGeneratorAction::class)->execute($this->name, 'component-view');
    }
}
