<?php

namespace App\Livewire\Website;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Home extends Component
{
    public function render()
    {
        return view('livewire.website.home', [
            'siteName' => Setting::get('site.name'),
            'sections' => PageSection::query()->visible()->ordered()->get()->keyBy('key'),
            'departments' => Department::query()->visible()->ordered()->take(6)->get(),
            'services' => Service::query()->visible()->ordered()->take(8)->get(),
            'doctors' => Doctor::query()->visible()->ordered()->take(4)->with('department')->get(),
            'testimonials' => Testimonial::query()->visible()->ordered()->take(3)->get(),
        ])->title(Setting::get('site.name'));
    }
}
