@props(['name', 'maxWidth' => '34rem'])

<div x-data="{ open: false }"
    x-on:open-modal-{{ $name }}.window="open = true"
    x-on:close-modal-{{ $name }}.window="open = false"
    x-on:keydown.escape.window="open = false"
    x-cloak>
    <div x-show="open" class="modal-backdrop" x-transition.opacity>
        <div class="modal-panel" style="max-width: {{ $maxWidth }}" x-show="open" x-transition.scale.origin.center
            @click.outside="$dispatch('close-modal-{{ $name }}')">
            {{ $slot }}
        </div>
    </div>
</div>
