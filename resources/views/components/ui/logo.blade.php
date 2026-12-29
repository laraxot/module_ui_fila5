<?php

declare(strict_types=1);
?>
{{--
    Logo del marchio configurato nei metatag del dominio (MetatagData::logo_header),
    lo stesso del pannello e delle email. Prima puntava a un fisso `images/logo.svg`
    che in public_html non esiste: immagine rotta (404) in ogni header pubblico (#1315).
    Le classi passate dal chiamante sostituiscono quelle di serie.
--}}
@php
    $metatag = \Modules\Xot\Datas\MetatagData::make();
    $src = $metatag->getBrandLogo();
    $alt = $metatag->logo_alt !== '' ? $metatag->logo_alt : __('ui::components.fields.logo.alt');
    $attributes = $attributes->class(['h-10 w-auto' => ! $attributes->has('class')]);
@endphp
@if ($src !== '')
    <img src="{{ $src }}" alt="{{ $alt }}" {{ $attributes }}>
@else
    <span {{ $attributes }}>{{ $metatag->getBrandName() }}</span>
@endif
