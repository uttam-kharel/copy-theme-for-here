<?php

namespace App\Livewire\Cms;

use App\Actions\Models\ReorderRecords;
use App\Models\PageSection;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class PageBuilder extends Component
{
    public ?int $editingId = null;

    protected $listeners = ['section-saved' => '$refresh'];

    public function toggleVisibility(int $id): void
    {
        $section = PageSection::query()->findOrFail($id);
        $section->update(['is_visible' => ! $section->is_visible]);
    }

    public function move(int $id, string $direction): void
    {
        app(ReorderRecords::class)->handle(PageSection::class, $id, $direction);
    }

    public function edit(int $id): void
    {
        $this->editingId = $this->editingId === $id ? null : $id;
    }

    public function render()
    {
        return view('livewire.cms.page-builder', [
            'sections' => PageSection::query()->ordered()->get(),
        ])->title('Page Builder');
    }
}
