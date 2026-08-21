<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Edit extends Component
{
    public Service $record;

    public ServiceForm $form;

    public function mount(): void
    {
        $this->form->setService($this->record);
    }

    public function save()
    {
        $this->form->update();

        session()->flash('status', 'Service updated.');

        return $this->redirectRoute('admin.services.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.services.form')->title('Edit Service');
    }
}
