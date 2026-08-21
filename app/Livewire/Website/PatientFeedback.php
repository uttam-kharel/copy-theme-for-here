<?php

namespace App\Livewire\Website;

use App\Models\Testimonial;
use Livewire\Component;

class PatientFeedback extends Component
{
    public array $testimonials = [];

    public int $filterRating = 0;

    public function mount(): void
    {
        $this->testimonials = Testimonial::where('is_active', true)
            ->orderBy('sort_order')
            ->get()
            ->map(fn ($t) => [
                'id' => $t->id,
                'name' => $t->name,
                'content' => $t->content,
                'rating' => $t->rating ?? 5,
                'created_at' => $t->created_at->format('M Y'),
            ])
            ->toArray();
    }

    public function getAvgRatingProperty(): float
    {
        if (empty($this->testimonials)) {
            return 0;
        }

        return round(array_sum(array_column($this->testimonials, 'rating')) / count($this->testimonials), 1);
    }

    public function render()
    {
        return view('livewire.website.patient-feedback')->layout('components.layouts.app');
    }
}
