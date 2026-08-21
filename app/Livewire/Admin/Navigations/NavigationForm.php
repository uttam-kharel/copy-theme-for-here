<?php

namespace App\Livewire\Admin\Navigations;

use App\Models\Navigation;
use Illuminate\Validation\Rule;
use Livewire\Form;

class NavigationForm extends Form
{
    public ?Navigation $navigation = null;

    public ?int $parent_id = null;

    public string $label = '';

    public string $icon = '';

    public string $url = '';

    public string $route = '';

    public string $position = 'header';

    public bool $is_visible = true;

    public function rules(): array
    {
        return [
            'parent_id' => ['nullable', 'exists:navigations,id'],
            'label' => ['required', 'string', 'min:1', 'max:120'],
            'icon' => ['nullable', 'string', 'max:40'],
            'url' => ['nullable', 'string', 'max:500'],
            'route' => ['nullable', 'string', 'max:120'],
            'position' => ['required', Rule::in(['header', 'footer', 'both'])],
            'is_visible' => ['boolean'],
        ];
    }

    public function setNavigation(Navigation $navigation): void
    {
        $this->navigation = $navigation;

        $this->parent_id = $navigation->parent_id;
        $this->label = $navigation->label;
        $this->icon = (string) $navigation->icon;
        $this->url = (string) $navigation->url;
        $this->route = (string) $navigation->route;
        $this->position = $navigation->position;
        $this->is_visible = $navigation->is_visible;
    }

    public function store(): void
    {
        $data = $this->validate();

        $data['sort_order'] = Navigation::max('sort_order') + 1;

        Navigation::create($data);
    }

    public function update(): void
    {
        $this->navigation->update($this->validate());
    }
}
