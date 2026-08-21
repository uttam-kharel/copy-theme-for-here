<?php

namespace App\Livewire\Cms;

use App\Models\MediaItem;
use App\Models\Setting;
use App\Services\MediaUploader;
use Livewire\Attributes\On;
use Livewire\Component;

class MediaPicker extends Component
{
    public string $settingKey;

    public string $label;

    public ?string $value = null;

    /** @var mixed */
    public $upload = null;

    public bool $open = false;

    public function mount(string $settingKey, string $label): void
    {
        $this->settingKey = $settingKey;
        $this->label = $label;
        $this->value = Setting::get($settingKey);
    }

    #[On('media-picker-open-{settingKey}')]
    public function openPicker(): void
    {
        $this->open = true;
    }

    public function updatedUpload(): void
    {
        $this->validate([
            'upload' => ['image', 'mimes:jpg,jpeg,png,webp,svg', 'max:4096'],
        ]);

        $item = app(MediaUploader::class)->handle($this->upload, 'media');

        $this->select($item->url());
    }

    #[On('media-picked')]
    public function select(string $url): void
    {
        Setting::set($this->settingKey, $url);

        $this->value = $url;
        $this->open = false;
        $this->reset('upload');

        session()->flash('status', ucfirst($this->label).' updated.');
    }

    public function clearValue(): void
    {
        Setting::set($this->settingKey, null);

        $this->value = null;
    }

    public function render()
    {
        return view('livewire.cms.media-picker', [
            'items' => MediaItem::query()->latest()->take(24)->get(),
        ]);
    }
}
