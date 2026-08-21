<?php

namespace App\Livewire\Admin\Notifications;

use App\Models\SiteNotification;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Edit extends Component
{
    public NotificationForm $form;

    public ?SiteNotification $record = null;

    public function mount(int $record): void
    {
        $this->record = SiteNotification::findOrFail($record);
        $this->form->setNotification($this->record);
    }

    public function save()
    {
        $this->form->update();

        session()->flash('status', 'Notification updated.');

        return $this->redirectRoute('admin.notifications.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.notifications.form')->title('Edit Notification');
    }
}
