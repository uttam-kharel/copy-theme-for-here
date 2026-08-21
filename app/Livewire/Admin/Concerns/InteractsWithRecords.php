<?php

namespace App\Livewire\Admin\Concerns;

use App\Actions\Models\ReorderRecords;

trait InteractsWithRecords
{
    abstract protected function recordModel(): string;

    abstract protected function recordIndexRoute(): string;

    public function toggleVisibility(int $id): void
    {
        $record = $this->recordModel()::query()->findOrFail($id);
        $record->update(['is_visible' => ! $record->is_visible]);
    }

    public function moveUp(int $id): void
    {
        app(ReorderRecords::class)->handle($this->recordModel(), $id, 'up');
    }

    public function moveDown(int $id): void
    {
        app(ReorderRecords::class)->handle($this->recordModel(), $id, 'down');
    }

    public function deleteRecord(int $id): void
    {
        $this->recordModel()::query()->findOrFail($id)->delete();

        session()->flash('status', 'Deleted successfully.');
        $this->redirectRoute($this->recordIndexRoute(), navigate: true);
    }
}
