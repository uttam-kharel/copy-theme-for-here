<?php

namespace App\Livewire\Admin\Doctors;

use App\Models\Doctor;
use App\Services\MediaUploader;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class Edit extends Component
{
    use WithFileUploads;

    public Doctor $record;

    public DoctorForm $form;

    public function mount(): void
    {
        $this->form->setDoctor($this->record);
    }

    public function save(MediaUploader $uploader)
    {
        $this->form->update($uploader);

        session()->flash('status', 'Doctor updated.');

        return $this->redirectRoute('admin.doctors.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.doctors.form')->title('Edit Doctor');
    }
}
