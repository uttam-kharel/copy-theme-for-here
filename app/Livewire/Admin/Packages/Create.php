<?php

namespace App\Livewire\Admin\Packages;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Create extends Component
{
    public PackageForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash('status', 'Package created.');

        return $this->redirectRoute('admin.packages.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.packages.form')->title('New Package');
    }
}
