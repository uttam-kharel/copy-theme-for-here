<?php

namespace App\Livewire\Admin\Notifications;

use App\Livewire\Admin\Concerns\InteractsWithRecords;
use App\Models\SiteNotification;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    use InteractsWithRecords;

    protected function recordModel(): string
    {
        return SiteNotification::class;
    }

    protected function recordIndexRoute(): string
    {
        return 'admin.notifications.index';
    }

    public function render()
    {
        return view('livewire.admin.notifications.index', [
            'records' => SiteNotification::query()->latest()->get(),
        ])->title('Notifications');
    }
}
