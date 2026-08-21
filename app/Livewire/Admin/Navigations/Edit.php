<?php

namespace App\Livewire\Admin\Navigations;

use App\Models\Navigation;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Edit extends Component
{
    public Navigation $record;

    public NavigationForm $form;

    public function mount(): void
    {
        $this->form->setNavigation($this->record);
    }

    public function save()
    {
        $this->form->update();

        session()->flash('status', 'Navigation item updated.');

        return $this->redirectRoute('admin.navigations.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.navigations.form')->title('Edit Navigation Item');
    }
}
