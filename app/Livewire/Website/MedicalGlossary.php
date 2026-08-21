<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class MedicalGlossary extends Component
{
    public string $search = '';

    public array $terms = [];

    public function mount(): void
    {
        $this->terms = PageContent::where('section_key', 'glossary')
            ->orderBy('title')
            ->get()
            ->map(fn ($t) => [
                'term' => $t->title,
                'definition' => $t->body ?? '',
                'slug' => $t->slug ?? '',
            ])
            ->toArray();
    }

    public function render()
    {
        return view('livewire.website.medical-glossary')->layout('components.layouts.app');
    }
}
