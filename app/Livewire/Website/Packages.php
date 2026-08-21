<?php

namespace App\Livewire\Website;

use App\Models\HealthPackage;
use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Packages extends Component
{
    public function render()
    {
        return view('livewire.website.packages', [
            'packages' => HealthPackage::query()->visible()->ordered()->get(),
        ])->title('Health Packages — '.Setting::get('site.name'));
    }
}
