<?php

namespace App\Livewire\Admin\Doctors;

use App\Livewire\Admin\Concerns\InteractsWithRecords;
use App\Models\Doctor;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use InteractsWithRecords;

    protected function recordModel(): string
    {
        return Doctor::class;
    }

    protected function recordIndexRoute(): string
    {
        return 'admin.doctors.index';
    }

    public function render()
    {
        return view('livewire.admin.doctors.index', [
            'records' => Doctor::query()->ordered()->with('department')->get(),
        ])->title('Doctors');
    }
}
