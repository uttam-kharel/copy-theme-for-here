<?php

namespace App\Livewire\Admin\Careers;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Create extends Component
{
    public CareerForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash('status', 'Job listing created.');

        return $this->redirectRoute('admin.careers.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.careers.form')->title('New Job Listing');
    }
}
