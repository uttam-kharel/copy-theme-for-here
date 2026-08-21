<?php

namespace App\Livewire\Website;

use App\Models\Career;
use App\Models\JobApplication;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.website')]
class CareerShow extends Component
{
    use WithFileUploads;

    public Career $career;

    public string $name = '';

    public string $email = '';

    public string $phone = '';

    public $resume;

    public string $cover_letter = '';

    public bool $submitted = false;

    public function mount(Career $career): void
    {
        $this->career = $career;

        if (! $career->is_visible) {
            abort(404);
        }
    }

    public function apply()
    {
        $this->validate([
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'phone' => ['nullable', 'string', 'max:20'],
            'resume' => ['nullable', 'file', 'max:5120', 'mimes:pdf,doc,docx'],
            'cover_letter' => ['nullable', 'string', 'max:2000'],
        ]);

        $data = [
            'career_id' => $this->career->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'cover_letter' => $this->cover_letter,
        ];

        if ($this->resume) {
            $data['resume_path'] = $this->resume->store('resumes', 'public');
        }

        JobApplication::create($data);

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.website.career-show')->title($this->career->title.' — Careers');
    }
}
