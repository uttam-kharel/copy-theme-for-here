<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class InternationalPatients extends Component
{
    public string $title = 'International Patients';

    public string $content = '';

    public function mount(): void
    {
        $page = PageContent::where('section_key', 'international_patients')->first();
        $this->title = $page?->title ?? 'International Patients';
        $this->content = $page?->body ?? '<p>International patient information coming soon.</p>';
    }

    public function render()
    {
        return view('livewire.website.international-patients')->layout('components.layouts.app');
    }
}
