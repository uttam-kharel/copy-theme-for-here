<?php

namespace App\Livewire\Cms;

use App\Models\PageSection;
use Livewire\Component;

class BlockEditor extends Component
{
    public PageSection $section;

    public string $heading = '';

    public string $subheading = '';

    public string $body = '';

    /** Section-specific repeatable blocks (stats items, bullets, links…). */
    public array $blocks = [];

    public function mount(PageSection $section): void
    {
        $this->section = $section;

        $this->heading = (string) ($section->heading ?? '');
        $this->subheading = (string) ($section->subheading ?? '');
        $this->body = (string) ($section->body ?? '');

        $this->loadBlocks();
    }

    protected function blockKey(): ?string
    {
        return match ($this->section->key) {
            'stats' => 'items',
            'about' => 'bullets',
            default => null,
        };
    }

    protected function loadBlocks(): void
    {
        $key = $this->blockKey();

        if (! $key) {
            return;
        }

        if ($key === 'items') {
            $this->blocks = collect($this->section->content($key, []))
                ->map(fn ($item) => ['value' => $item['value'] ?? '', 'label' => $item['label'] ?? ''])
                ->values()
                ->all();
        } else {
            $this->blocks = collect($this->section->content($key, []))
                ->map(fn ($item) => ['text' => is_string($item) ? $item : ''])
                ->values()
                ->all();
        }
    }

    public function addBlock(): void
    {
        $this->blocks[] = $this->blockKey() === 'items'
            ? ['value' => '', 'label' => '']
            : ['text' => ''];
    }

    public function removeBlock(int $index): void
    {
        unset($this->blocks[$index]);
        $this->blocks = array_values($this->blocks);
    }

    public function moveBlock(int $index, string $direction): void
    {
        $target = $direction === 'up' ? $index - 1 : $index + 1;

        if (! isset($this->blocks[$target])) {
            return;
        }

        [$this->blocks[$index], $this->blocks[$target]] = [$this->blocks[$target], $this->blocks[$index]];
        $this->blocks = array_values($this->blocks);
    }

    public function save(): void
    {
        $content = $this->section->content ?? [];

        if ($key = $this->blockKey()) {
            $content[$key] = $key === 'items'
                ? collect($this->blocks)->filter(fn ($b) => filled($b['value']))->values()->all()
                : collect($this->blocks)->filter(fn ($b) => filled($b['text']))->map(fn ($b) => $b['text'])->values()->all();

            if ($this->section->key === 'about' && isset($content['badge']) && isset($content['bullets'])) {
                // keep badge intact
            }
        }

        $this->section->update([
            'heading' => $this->heading ?: null,
            'subheading' => $this->subheading ?: null,
            'body' => $this->body ?: null,
            'content' => $content,
        ]);

        $this->dispatch('section-saved');
        session()->flash('status', ucfirst($this->section->name).' section updated.');
    }

    public function render()
    {
        return view('livewire.cms.block-editor');
    }
}
