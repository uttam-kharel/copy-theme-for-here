<?php

namespace App\Livewire\Website;

use App\Models\Doctor;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class DoctorShow extends Component
{
    public Doctor $doctor;

    public function mount(Doctor $doctor): void
    {
        abort_unless($doctor->is_visible, 404);

        $this->doctor = $doctor->load('department');
    }

    public function render()
    {
        $related = $this->doctor->department
            ? $this->doctor->department->doctors()
                ->visible()
                ->ordered()
                ->where('id', '!=', $this->doctor->id)
                ->take(3)
                ->get()
            : collect();

        return view('livewire.website.doctor-show', [
            'doctor' => $this->doctor,
            'related' => $related,
        ])->title($this->doctor->name);
    }
}
