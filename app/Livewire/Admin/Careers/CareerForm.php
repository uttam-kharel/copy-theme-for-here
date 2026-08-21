<?php

namespace App\Livewire\Admin\Careers;

use App\Models\Career;
use Livewire\Form;

class CareerForm extends Form
{
    public ?Career $career = null;

    public string $title = '';

    public ?string $department = null;

    public ?string $location = null;

    public string $type = 'Full-time';

    public string $description = '';

    public ?string $requirements = null;

    public ?string $salary_range = null;

    public bool $is_visible = true;

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'department' => ['nullable', 'string', 'max:60'],
            'location' => ['nullable', 'string', 'max:100'],
            'type' => ['required', 'in:Full-time,Part-time,Contract,Internship'],
            'description' => ['required', 'string', 'min:10', 'max:2000'],
            'requirements' => ['nullable', 'string', 'max:2000'],
            'salary_range' => ['nullable', 'string', 'max:60'],
            'is_visible' => ['boolean'],
        ];
    }

    public function setCareer(Career $career): void
    {
        $this->career = $career;
        $this->title = $career->title;
        $this->department = $career->department;
        $this->location = $career->location;
        $this->type = $career->type;
        $this->description = $career->description;
        $this->requirements = $career->requirements;
        $this->salary_range = $career->salary_range;
        $this->is_visible = $career->is_visible;
    }

    public function store(): void
    {
        Career::create($this->validate());
    }

    public function update(): void
    {
        $this->career->update($this->validate());
    }
}
