<?php

namespace App\Livewire\Admin\Departments;

use App\Livewire\Admin\Concerns\InteractsWithRecords;
use App\Models\Department;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use InteractsWithRecords;

    protected function recordModel(): string
    {
        return Department::class;
    }

    protected function recordIndexRoute(): string
    {
        return 'admin.departments.index';
    }

    public function render()
    {
        return view('livewire.admin.departments.index', [
            'records' => Department::query()->ordered()->withCount('doctors')->get(),
        ])->title('Departments');
    }
}
