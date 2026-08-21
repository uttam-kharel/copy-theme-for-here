<?php

namespace App\Livewire\Admin\Departments;

use App\Models\Department;
use Illuminate\Validation\Rule;
use Livewire\Form;

class DepartmentForm extends Form
{
    public ?Department $department = null;

    public string $name = '';

    public string $slug = '';

    public string $tagline = '';

    public string $description = '';

    public string $icon = 'stethoscope';

    public bool $is_visible = true;

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'slug' => ['required', 'string', 'max:120', 'alpha_dash', Rule::unique('departments', 'slug')->ignore($this->department)],
            'tagline' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:2000'],
            'icon' => ['required', 'string', 'max:40'],
            'is_visible' => ['boolean'],
        ];
    }

    public function setDepartment(Department $department): void
    {
        $this->department = $department;

        $this->name = $department->name;
        $this->slug = $department->slug;
        $this->tagline = (string) $department->tagline;
        $this->description = (string) $department->description;
        $this->icon = $department->icon;
        $this->is_visible = $department->is_visible;
    }

    public function store(): void
    {
        $data = $this->validate();

        $data['sort_order'] = Department::max('sort_order') + 1;

        Department::create($data);
    }

    public function update(): void
    {
        $this->department->update($this->validate());
    }
}
