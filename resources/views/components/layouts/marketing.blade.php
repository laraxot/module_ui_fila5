<?php

declare(strict_types=1);
?>
{{-- titolo, descrizione e canonical della pagina arrivano all'<head> di main (#1315, story 6215) --}}
<x-layouts.main :title="$title ?? null" :description="$description ?? null" :canonical="$canonical ?? null">
    
    <x-ui.marketing.header />
    
    {{ $slot }}

</x-layouts.main>
