<?php

namespace App\Livewire\Admin\Careers;

use App\Livewire\Admin\Concerns\InteractsWithRecords;
use App\Models\Career;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use InteractsWithRecords;

    protected function recordModel(): string
    {
        return Career::class;
    }

    protected function recordIndexRoute(): string
    {
        return 'admin.careers.index';
    }

    public function render()
    {
        return view('livewire.admin.careers.index', [
            'records' => Career::query()->latest()->get(),
        ])->title('Careers');
    }
}
