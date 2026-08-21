<?php

namespace App\Livewire\Admin\Packages;

use App\Models\HealthPackage;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Edit extends Component
{
    public PackageForm $form;

    public ?HealthPackage $record = null;

    public function mount(int $record): void
    {
        $this->record = HealthPackage::findOrFail($record);
        $this->form->setPackage($this->record);
    }

    public function save()
    {
        $this->form->update();

        session()->flash('status', 'Package updated.');

        return $this->redirectRoute('admin.packages.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.packages.form')->title('Edit Package');
    }
}
