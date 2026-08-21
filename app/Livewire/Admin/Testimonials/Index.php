<?php

namespace App\Livewire\Admin\Testimonials;

use App\Livewire\Admin\Concerns\InteractsWithRecords;
use App\Models\Testimonial;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use InteractsWithRecords;

    protected function recordModel(): string
    {
        return Testimonial::class;
    }

    protected function recordIndexRoute(): string
    {
        return 'admin.testimonials.index';
    }

    public function render()
    {
        return view('livewire.admin.testimonials.index', [
            'records' => Testimonial::query()->ordered()->get(),
        ])->title('Testimonials');
    }
}
