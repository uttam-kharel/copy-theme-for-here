<?php

namespace App\Livewire\Admin\Careers;

use App\Models\Career;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Edit extends Component
{
    public CareerForm $form;

    public ?Career $record = null;

    public function mount(int $record): void
    {
        $this->record = Career::findOrFail($record);
        $this->form->setCareer($this->record);
    }

    public function save()
    {
        $this->form->update();

        session()->flash('status', 'Job listing updated.');

        return $this->redirectRoute('admin.careers.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.careers.form')->title('Edit Job Listing');
    }
}
