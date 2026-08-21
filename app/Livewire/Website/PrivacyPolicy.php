<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class PrivacyPolicy extends Component
{
    public string $title = 'Privacy Policy';

    public string $content = '';

    public function mount(): void
    {
        $page = PageContent::where('section_key', 'privacy_policy')->first();
        $this->title = $page?->title ?? 'Privacy Policy';
        $this->content = $page?->body ?? '<p>Privacy policy content coming soon.</p>';
    }

    public function render()
    {
        return view('livewire.website.privacy-policy')->layout('components.layouts.app');
    }
}
