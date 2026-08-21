<?php

namespace App\Livewire\Website;

use App\Models\PageContent;
use Livewire\Component;

class Events extends Component
{
    public array $upcoming = [];

    public array $past = [];

    public string $view = 'upcoming';

    public function mount(): void
    {
        $all = PageContent::where('section_key', 'event')->orderBy('sort_order')->get();
        $now = now();

        $this->upcoming = $all->filter(fn ($e) => ($e->content_value['date'] ?? '') >= $now->format('Y-m-d'))
            ->map(fn ($e) => [
                'id' => $e->id,
                'title' => $e->title,
                'date' => $e->content_value['date'] ?? '',
                'time' => $e->content_value['time'] ?? '',
                'location' => $e->content_value['location'] ?? '',
                'description' => $e->body ?? '',
                'image' => $e->image_path,
            ])->toArray();

        $this->past = $all->filter(fn ($e) => ($e->content_value['date'] ?? '') < $now->format('Y-m-d'))
            ->map(fn ($e) => [
                'id' => $e->id,
                'title' => $e->title,
                'date' => $e->content_value['date'] ?? '',
                'time' => $e->content_value['time'] ?? '',
                'location' => $e->content_value['location'] ?? '',
                'description' => $e->body ?? '',
                'image' => $e->image_path,
            ])->toArray();
    }

    public function render()
    {
        return view('livewire.website.events')->layout('components.layouts.app');
    }
}
