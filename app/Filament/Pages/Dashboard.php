<?php

declare(strict_types=1);

namespace Modules\UI\Filament\Pages;

use Modules\Xot\Filament\Pages\XotBaseDashboard;

/**
 * Dashboard UI: sezioni reali del pannello da XotBaseDashboard
 * (#1315 lotto A). Prima widget di test ripetuti con valori inventati
 * (es. "Unique views 192.1k"): ritirati dalla dashboard, le classi
 * widget restano nel modulo per chi le usa altrove.
 */
class Dashboard extends XotBaseDashboard
{
    // ...
}
