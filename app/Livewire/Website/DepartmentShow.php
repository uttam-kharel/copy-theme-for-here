<?php

namespace App\Livewire\Website;

use App\Models\Department;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class DepartmentShow extends Component
{
    public Department $department;

    public function mount(Department $department): void
    {
        abort_unless($department->is_visible, 404);

        $this->department = $department;
    }

    public function render()
    {
        return view('livewire.website.department-show', [
            'department' => $this->department,
            'doctors' => $this->department->doctors()
                ->visible()
                ->ordered()
                ->with('department')
                ->get(),
            'services' => $this->department->services()
                ->visible()
                ->ordered()
                ->get(),
        ])->title($this->department->name);
    }
}
