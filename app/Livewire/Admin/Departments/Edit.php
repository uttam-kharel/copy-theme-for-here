<?php

namespace App\Livewire\Admin\Departments;

use App\Models\Department;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Edit extends Component
{
    public Department $record;

    public DepartmentForm $form;

    public function mount(): void
    {
        $this->form->setDepartment($this->record);
    }

    public function save()
    {
        $this->form->update();

        session()->flash('status', 'Department updated.');

        return $this->redirectRoute('admin.departments.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.departments.form')->title('Edit Department');
    }
}
