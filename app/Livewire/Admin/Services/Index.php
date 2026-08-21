<?php

namespace App\Livewire\Admin\Services;

use App\Livewire\Admin\Concerns\InteractsWithRecords;
use App\Models\Service;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use InteractsWithRecords;

    protected function recordModel(): string
    {
        return Service::class;
    }

    protected function recordIndexRoute(): string
    {
        return 'admin.services.index';
    }

    public function render()
    {
        return view('livewire.admin.services.index', [
            'records' => Service::query()->ordered()->with('department')->get(),
        ])->title('Services');
    }
}
