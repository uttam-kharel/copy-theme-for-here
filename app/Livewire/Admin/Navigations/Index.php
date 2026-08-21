<?php

namespace App\Livewire\Admin\Navigations;

use App\Livewire\Admin\Concerns\InteractsWithRecords;
use App\Models\Navigation;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use InteractsWithRecords;

    protected function recordModel(): string
    {
        return Navigation::class;
    }

    protected function recordIndexRoute(): string
    {
        return 'admin.navigations.index';
    }

    public function render()
    {
        $topLevel = Navigation::query()
            ->topLevel()
            ->ordered()
            ->with(['children' => fn ($q) => $q->ordered()])
            ->get();

        return view('livewire.admin.navigations.index', [
            'records' => $topLevel,
        ])->title('Navigation');
    }
}
