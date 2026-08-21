<?php

namespace App\Livewire\Admin\Services;

use App\Models\Service;
use Livewire\Form;

class ServiceForm extends Form
{
    public ?Service $service = null;

    public ?int $department_id = null;

    public string $title = '';

    public string $description = '';

    public string $icon = 'stethoscope';

    public bool $is_visible = true;

    public function rules(): array
    {
        return [
            'department_id' => ['nullable', 'exists:departments,id'],
            'title' => ['required', 'string', 'min:2', 'max:140'],
            'description' => ['nullable', 'string', 'max:1000'],
            'icon' => ['required', 'string', 'max:40'],
            'is_visible' => ['boolean'],
        ];
    }

    public function setService(Service $service): void
    {
        $this->service = $service;

        $this->department_id = $service->department_id;
        $this->title = $service->title;
        $this->description = (string) $service->description;
        $this->icon = $service->icon;
        $this->is_visible = $service->is_visible;
    }

    public function store(): void
    {
        $data = $this->validate();

        $data['sort_order'] = Service::max('sort_order') + 1;

        Service::create($data);
    }

    public function update(): void
    {
        $this->service->update($this->validate());
    }
}
