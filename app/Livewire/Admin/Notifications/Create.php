<?php

namespace App\Livewire\Admin\Notifications;

use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Create extends Component
{
    public NotificationForm $form;

    public function save()
    {
        $this->form->store();

        session()->flash('status', 'Notification created.');

        return $this->redirectRoute('admin.notifications.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.notifications.form')->title('New Notification');
    }
}
