<?php

namespace App\Livewire\Admin\Testimonials;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Create extends Component
{
    public TestimonialForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash('status', 'Testimonial added.');

        return $this->redirectRoute('admin.testimonials.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.testimonials.form')->title('Add Testimonial');
    }
}
