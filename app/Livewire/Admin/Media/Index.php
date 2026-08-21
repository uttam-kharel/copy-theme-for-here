<?php

namespace App\Livewire\Admin\Media;

use App\Models\MediaItem;
use App\Services\MediaUploader;
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithFileUploads;
    use WithPagination;

    /** @var mixed */
    public $uploads = [];

    public function updatedUploads(): void
    {
        $this->validate([
            'uploads.*' => ['image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
        ]);

        $uploader = app(MediaUploader::class);

        foreach ((array) $this->uploads as $file) {
            $uploader->handle($file, 'media');
        }

        $this->reset('uploads');
        session()->flash('status', 'Upload complete.');
    }

    public function deleteRecord(int $id): void
    {
        $item = MediaItem::query()->findOrFail($id);

        Storage::disk($item->disk)->delete($item->path);
        $item->delete();

        session()->flash('status', 'File deleted.');
    }

    public function render()
    {
        return view('livewire.admin.media.index', [
            'items' => MediaItem::query()->latest()->paginate(24),
        ])->title('Media Library');
    }
}
