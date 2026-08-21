<?php

namespace App\Livewire\Admin\Packages;

use App\Models\HealthPackage;
use Illuminate\Support\Str;
use Livewire\Form;

class PackageForm extends Form
{
    public ?HealthPackage $package = null;

    public string $name = '';

    public string $slug = '';

    public ?string $description = null;

    public float $price = 0;

    public ?float $original_price = null;

    public string $features_text = '';

    public ?string $icon = null;

    public bool $is_popular = false;

    public bool $is_visible = true;

    public int $sort_order = 0;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'slug' => ['nullable', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'price' => ['required', 'numeric', 'min:0'],
            'original_price' => ['nullable', 'numeric', 'min:0'],
            'features_text' => ['nullable', 'string', 'max:2000'],
            'icon' => ['nullable', 'string', 'max:40'],
            'is_popular' => ['boolean'],
            'is_visible' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }

    public function setPackage(HealthPackage $package): void
    {
        $this->package = $package;
        $this->name = $package->name;
        $this->slug = $package->slug;
        $this->description = $package->description;
        $this->price = (float) $package->price;
        $this->original_price = $package->original_price ? (float) $package->original_price : null;
        $this->features_text = $package->features ? implode("\n", $package->features) : '';
        $this->icon = $package->icon;
        $this->is_popular = $package->is_popular;
        $this->is_visible = $package->is_visible;
        $this->sort_order = $package->sort_order;
    }

    private function prepareData(): array
    {
        $data = $this->validate();

        $data['features'] = array_filter(
            array_map('trim', explode("\n", $data['features_text'] ?? '')),
        );
        unset($data['features_text']);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['name']);
        }

        return $data;
    }

    public function store(): void
    {
        HealthPackage::create($this->prepareData());
    }

    public function update(): void
    {
        $this->package->update($this->prepareData());
    }
}
