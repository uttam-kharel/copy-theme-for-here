<?php

namespace App\Livewire\Admin\Doctors;

use App\Models\Doctor;
use App\Services\MediaUploader;
use Illuminate\Http\UploadedFile;
use Livewire\Form;

class DoctorForm extends Form
{
    public ?Doctor $doctor = null;

    public ?int $department_id = null;

    public string $name = '';

    public string $designation = '';

    public string $qualification = '';

    public string $education = '';

    public ?int $experience_years = null;

    public string $opd_times = '';

    public string $achievements = '';

    public string $languages = '';

    public string $bio = '';

    /** @var mixed */
    public $photo = null;

    public bool $is_visible = true;

    public function rules(): array
    {
        return [
            'department_id' => ['nullable', 'exists:departments,id'],
            'name' => ['required', 'string', 'min:2', 'max:120'],
            'designation' => ['required', 'string', 'min:2', 'max:140'],
            'qualification' => ['nullable', 'string', 'max:200'],
            'education' => ['nullable', 'string', 'max:1000'],
            'experience_years' => ['nullable', 'integer', 'min:0', 'max:60'],
            'opd_times' => ['nullable', 'string', 'max:500'],
            'achievements' => ['nullable', 'string', 'max:1000'],
            'languages' => ['nullable', 'string', 'max:200'],
            'bio' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'is_visible' => ['boolean'],
        ];
    }

    public function setDoctor(Doctor $doctor): void
    {
        $this->doctor = $doctor;

        $this->department_id = $doctor->department_id;
        $this->name = $doctor->name;
        $this->designation = $doctor->designation;
        $this->qualification = (string) $doctor->qualification;
        $this->education = (string) $doctor->education;
        $this->experience_years = $doctor->experience_years;
        $this->opd_times = (string) $doctor->opd_times;
        $this->achievements = (string) $doctor->achievements;
        $this->languages = (string) $doctor->languages;
        $this->bio = (string) $doctor->bio;
        $this->is_visible = $doctor->is_visible;
    }

    public function store(MediaUploader $uploader): void
    {
        $data = $this->validate();

        $data['photo'] = $this->photo instanceof UploadedFile ? $uploader->handle($this->photo, 'doctors')->path : null;
        $data['sort_order'] = Doctor::max('sort_order') + 1;

        Doctor::create($data);
    }

    public function update(MediaUploader $uploader): void
    {
        $data = $this->validate();

        if ($this->photo instanceof UploadedFile) {
            $uploader->delete($this->doctor->photo);
            $data['photo'] = $uploader->handle($this->photo, 'doctors')->path;
        } else {
            unset($data['photo']);
        }

        $this->doctor->update($data);
    }
}
