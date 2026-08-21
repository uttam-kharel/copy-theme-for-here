<?php

namespace App\Livewire\Website;

use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Services extends Component
{
    public function render()
    {
        return view('livewire.website.services', [
            'grouped' => Service::query()
                ->visible()
                ->ordered()
                ->with('department')
                ->get()
                ->groupBy(fn ($service) => $service->department?->name ?? 'General & Diagnostic'),
        ])->title('Services');
    }
}
