<?php

namespace App\Livewire\Admin\Messages;

use App\Models\Message;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    public ?Message $active = null;

    public function open(int $id): void
    {
        $this->active = Message::query()->findOrFail($id);

        if (! $this->active->is_read) {
            $this->active->update(['is_read' => true]);
        }
    }

    public function deleteRecord(int $id): void
    {
        Message::query()->findOrFail($id)->delete();

        if ($this->active?->id === $id) {
            $this->active = null;
        }

        session()->flash('status', 'Message deleted.');
    }

    public function render()
    {
        return view('livewire.admin.messages.index', [
            'records' => Message::query()->latest()->paginate(12),
        ])->title('Messages');
    }
}
