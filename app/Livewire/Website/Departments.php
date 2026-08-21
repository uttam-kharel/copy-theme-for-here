<?php

namespace App\Livewire\Website;

use App\Models\Department;
use App\Models\PageSection;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Departments extends Component
{
    public function render()
    {
        $section = PageSection::query()->where('key', 'departments')->first();

        return view('livewire.website.departments', [
            'section' => $section,
            'departments' => Department::query()
                ->visible()
                ->ordered()
                ->withCount(['doctors' => fn ($query) => $query->visible(), 'services' => fn ($query) => $query->visible()])
                ->get(),
        ])->title($section?->heading ?? 'Departments');
    }
}
