<?php

namespace App\Livewire\Website;

use App\Models\PageSection;
use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Services extends Component
{
    public function render()
    {
        $section = PageSection::query()->where('key', 'services')->first();

        return view('livewire.website.services', [
            'section' => $section,
            'grouped' => Service::query()
                ->visible()
                ->ordered()
                ->with('department')
                ->get()
                ->groupBy(fn ($service) => $service->department?->name ?? 'General & Diagnostic'),
        ])->title($section?->heading ?? 'Services');
    }
}
