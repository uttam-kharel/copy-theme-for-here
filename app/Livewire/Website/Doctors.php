<?php

namespace App\Livewire\Website;

use App\Models\Department;
use App\Models\Doctor;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Doctors extends Component
{
    public ?int $department = null;

    public function render()
    {
        $doctors = Doctor::query()
            ->visible()
            ->ordered()
            ->with('department')
            ->when($this->department, fn ($query) => $query->where('department_id', $this->department))
            ->get();

        return view('livewire.website.doctors', [
            'doctors' => $doctors,
            'departments' => Department::query()->visible()->ordered()->get(),
        ])->title('Our Doctors');
    }
}
