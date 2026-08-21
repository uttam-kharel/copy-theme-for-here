<?php

namespace App\Livewire\Admin\Testimonials;

use App\Models\Testimonial;
use Livewire\Form;

class TestimonialForm extends Form
{
    public ?Testimonial $testimonial = null;

    public string $patient_name = '';

    public string $location = '';

    public int $rating = 5;

    public string $quote = '';

    public bool $is_visible = true;

    public function rules(): array
    {
        return [
            'patient_name' => ['required', 'string', 'min:2', 'max:120'],
            'location' => ['nullable', 'string', 'max:120'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'quote' => ['required', 'string', 'min:10', 'max:1000'],
            'is_visible' => ['boolean'],
        ];
    }

    public function setTestimonial(Testimonial $testimonial): void
    {
        $this->testimonial = $testimonial;

        $this->patient_name = $testimonial->patient_name;
        $this->location = (string) $testimonial->location;
        $this->rating = $testimonial->rating;
        $this->quote = $testimonial->quote;
        $this->is_visible = $testimonial->is_visible;
    }

    public function store(): void
    {
        $data = $this->validate();

        $data['sort_order'] = Testimonial::max('sort_order') + 1;

        Testimonial::create($data);
    }

    public function update(): void
    {
        $this->testimonial->update($this->validate());
    }
}
