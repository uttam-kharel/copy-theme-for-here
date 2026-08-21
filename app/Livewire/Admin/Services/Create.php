<?php

namespace App\Livewire\Admin\Services;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Create extends Component
{
    public ServiceForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash('status', 'Service created.');

        return $this->redirectRoute('admin.services.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.services.form')->title('Create Service');
    }
}
