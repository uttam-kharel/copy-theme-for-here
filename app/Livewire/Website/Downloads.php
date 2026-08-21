<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class Downloads extends Component
{
    public array $files = [];

    public string $filter = 'all';

    public function mount(): void
    {
        $this->files = PageContent::where('section_key', 'download')
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($f) => [
                'id' => $f->id,
                'title' => $f->title,
                'description' => $f->body ?? '',
                'url' => $f->content_value['url'] ?? '',
                'category' => $f->content_value['category'] ?? 'General',
                'file_type' => $f->content_value['file_type'] ?? 'PDF',
                'file_size' => $f->content_value['file_size'] ?? '',
            ])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.website.downloads')->layout('components.layouts.app');
    }
}
