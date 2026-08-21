<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class Awards extends Component
{
    public string $title = 'Awards & Recognitions';

    public string $content = '';

    public function mount(): void
    {
        $page = PageContent::where('section_key', 'awards')->first();
        $this->title = $page?->title ?? 'Awards & Recognitions';
        $this->content = $page?->body ?? '<p>Awards coming soon.</p>';
    }

    public function render()
    {
        return view('livewire.website.awards')->layout('components.layouts.app');
    }
}
