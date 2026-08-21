<?php

namespace App\Livewire\Website;

use App\Models\Department;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Departments extends Component
{
    public function render()
    {
        return view('livewire.website.departments', [
            'departments' => Department::query()
                ->visible()
                ->ordered()
                ->withCount(['doctors' => fn ($query) => $query->visible(), 'services' => fn ($query) => $query->visible()])
                ->get(),
        ])->title('Departments');
    }
}
