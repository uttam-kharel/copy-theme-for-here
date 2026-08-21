<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class VirtualTour extends Component
{
    public string $title = 'Virtual Tour';

    public string $content = '';

    public string $video_url = '';

    public function mount(): void
    {
        $page = PageContent::where('section_key', 'virtual_tour')->first();
        $this->title = $page?->title ?? 'Virtual Tour';
        $this->content = $page?->body ?? '<p>Virtual tour content coming soon.</p>';
        $this->video_url = $page?->content_value['video_url'] ?? '';
    }

    public function render()
    {
        return view('livewire.website.virtual-tour')->layout('components.layouts.app');
    }
}
