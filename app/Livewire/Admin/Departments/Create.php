<?php

namespace App\Livewire\Admin\Departments;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Create extends Component
{
    public DepartmentForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash('status', 'Department created.');

        return $this->redirectRoute('admin.departments.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.departments.form')->title('Create Department');
    }
}
