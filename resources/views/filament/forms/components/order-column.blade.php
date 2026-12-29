<?php

declare(strict_types=1);
?>
<x-filament-forms::field-wrapper
    :id="$getId()"
    :label="$getLabel()"
    :label-sr-only="$isLabelHidden()"
    :helper-text="$getHelperText()"
    :hint="$getHint()"
    :hint-icon="$getHintIcon()"
    :required="$isRequired()"
    :state-path="$getStatePath()"
>
    <div class="flex items-center gap-x-2" wire:key="order-column-{{ $getStatePath() }}">
        <x-filament::icon-button
            icon="heroicon-m-chevron-up"
            color="gray"
            size="sm"
            wire:click="$set('{{ $getStatePath() }}', {{ (int) ($getState() ?? 0) }} - 1)"
            :label="__('ui::components.order_column.move_up.label')"
        />

        <x-filament::badge color="gray">
            {{ $getState() }}
        </x-filament::badge>

        <x-filament::icon-button
            icon="heroicon-m-chevron-down"
            color="gray"
            size="sm"
            wire:click="$set('{{ $getStatePath() }}', {{ (int) ($getState() ?? 0) }} + 1)"
            :label="__('ui::components.order_column.move_down.label')"
        />
    </div>
</x-filament-forms::field-wrapper>
