<?php

namespace App\Livewire\Admin\Navigations;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Create extends Component
{
    public NavigationForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash('status', 'Navigation item created.');

        return $this->redirectRoute('admin.navigations.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.navigations.form')->title('Create Navigation Item');
    }
}
