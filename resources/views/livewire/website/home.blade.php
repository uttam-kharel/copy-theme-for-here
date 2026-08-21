<div>
    @foreach ($sections as $key => $section)
        @includeIf('livewire.website.partials.sections.' . $key)
    @endforeach
</div>
