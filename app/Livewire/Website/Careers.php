<?php

namespace App\Livewire\Website;

use App\Models\Career;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Careers extends Component
{
    public function render()
    {
        return view('livewire.website.careers', [
            'careers' => Career::query()->visible()->latest()->get(),
        ])->title('Careers — '.Setting::get('site.name'));
    }
}
