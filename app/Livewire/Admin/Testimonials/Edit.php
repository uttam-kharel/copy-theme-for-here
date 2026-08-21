<?php

namespace App\Livewire\Admin\Testimonials;

use App\Models\Testimonial;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Edit extends Component
{
    public Testimonial $record;

    public TestimonialForm $form;

    public function mount(): void
    {
        $this->form->setTestimonial($this->record);
    }

    public function save()
    {
        $this->form->update();

        session()->flash('status', 'Testimonial updated.');

        return $this->redirectRoute('admin.testimonials.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.testimonials.form')->title('Edit Testimonial');
    }
}
