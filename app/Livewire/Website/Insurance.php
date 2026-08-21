<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class Insurance extends Component
{
    public string $title = 'Insurance Partners';

    public string $content = '';

    public function mount(): void
    {
        $page = PageContent::where('section_key', 'insurance')->first();
        $this->title = $page?->title ?? 'Insurance Partners';
        $this->content = $page?->body ?? '<p>Insurance information coming soon.</p>';
    }

    public function render()
    {
        return view('livewire.website.insurance')->layout('components.layouts.app');
    }
}
