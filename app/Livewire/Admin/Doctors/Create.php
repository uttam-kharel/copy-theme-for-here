<?php

namespace App\Livewire\Admin\Doctors;

use App\Services\MediaUploader;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class Create extends Component
{
    use WithFileUploads;

    public DoctorForm $form;

    public function save(MediaUploader $uploader)
    {
        $this->form->store($uploader);

        session()->flash('status', 'Doctor added.');

        return $this->redirectRoute('admin.doctors.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.doctors.form')->title('Add Doctor');
    }
}
