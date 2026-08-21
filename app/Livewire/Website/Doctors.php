<?php

namespace App\Livewire\Website;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\PageSection;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.website')]
class Doctors extends Component
{
    use WithPagination;

    public ?int $department = null;

    public function updatingDepartment(): void
    {
        $this->resetPage();
    }

    public function render()
    {
        $doctors = Doctor::query()
            ->visible()
            ->ordered()
            ->with('department')
            ->when($this->department, fn ($query) => $query->where('department_id', $this->department))
            ->paginate(12);

        $section = PageSection::query()->where('key', 'doctors')->first();

        return view('livewire.website.doctors', [
            'section' => $section,
            'doctors' => $doctors,
            'departments' => Department::query()->visible()->ordered()->get(),
        ])->title($section?->heading ?? 'Our Doctors');
    }
}
