<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class Terms extends Component
{
    public string $title = 'Terms & Conditions';

    public string $content = '';

    public function mount(): void
    {
        $page = PageContent::where('section_key', 'terms_conditions')->first();
        $this->title = $page?->title ?? 'Terms & Conditions';
        $this->content = $page?->body ?? '<p>Terms and conditions content coming soon.</p>';
    }

    public function render()
    {
        return view('livewire.website.terms')->layout('components.layouts.app');
    }
}
