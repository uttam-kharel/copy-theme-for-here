<?php

namespace App\Livewire\Admin\Packages;

use App\Livewire\Admin\Concerns\InteractsWithRecords;
use App\Models\HealthPackage;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use InteractsWithRecords;

    protected function recordModel(): string
    {
        return HealthPackage::class;
    }

    protected function recordIndexRoute(): string
    {
        return 'admin.packages.index';
    }

    public function render()
    {
        return view('livewire.admin.packages.index', [
            'records' => HealthPackage::query()->ordered()->get(),
        ])->title('Health Packages');
    }
}
