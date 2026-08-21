<?php

namespace App\Livewire\Admin\Settings;

use App\Models\Setting;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    public array $settings = [];

    protected array $keys = [
        'site.name',
        'site.tagline',
        'site.description',
        'header.cta_label',
        'contact.phone',
        'contact.emergency',
        'contact.email',
        'contact.address',
        'contact.hours',
        'contact.page_eyebrow',
        'contact.page_title',
        'contact.page_subtitle',
        'contact.form_button',
        'contact.form_success',
        'social.facebook',
        'social.instagram',
        'social.twitter',
        'social.youtube',
        'footer.about',
        'footer.copyright',
    ];

    public function mount(): void
    {
        foreach ($this->keys as $key) {
            data_set($this->settings, $key, (string) Setting::get($key, ''));
        }
    }

    public function rules(): array
    {
        return [
            'settings.site.name' => ['required', 'string', 'min:2', 'max:120'],
            'settings.site.tagline' => ['nullable', 'string', 'max:160'],
            'settings.site.description' => ['nullable', 'string', 'max:300'],
            'settings.header.cta_label' => ['nullable', 'string', 'max:60'],
            'settings.contact.phone' => ['required', 'string', 'max:30'],
            'settings.contact.emergency' => ['nullable', 'string', 'max:30'],
            'settings.contact.email' => ['required', 'email', 'max:160'],
            'settings.contact.address' => ['required', 'string', 'min:4', 'max:300'],
            'settings.contact.hours' => ['nullable', 'string', 'max:200'],
            'settings.contact.page_eyebrow' => ['nullable', 'string', 'max:60'],
            'settings.contact.page_title' => ['nullable', 'string', 'max:120'],
            'settings.contact.page_subtitle' => ['nullable', 'string', 'max:300'],
            'settings.contact.form_button' => ['nullable', 'string', 'max:60'],
            'settings.contact.form_success' => ['nullable', 'string', 'max:300'],
            'settings.social.facebook' => ['nullable', 'url', 'max:255'],
            'settings.social.instagram' => ['nullable', 'url', 'max:255'],
            'settings.social.twitter' => ['nullable', 'url', 'max:255'],
            'settings.social.youtube' => ['nullable', 'url', 'max:255'],
            'settings.footer.about' => ['nullable', 'string', 'max:500'],
            'settings.footer.copyright' => ['nullable', 'string', 'max:200'],
            // Blog
            'settings.blog.eyebrow' => ['nullable', 'string', 'max:60'],
            'settings.blog.title' => ['nullable', 'string', 'max:120'],
            'settings.blog.subtitle' => ['nullable', 'string', 'max:300'],
            'settings.blog.read_label' => ['nullable', 'string', 'max:40'],
            'settings.blog.back_label' => ['nullable', 'string', 'max:40'],
            'settings.blog.related_title' => ['nullable', 'string', 'max:60'],
            'settings.blog.empty_title' => ['nullable', 'string', 'max:60'],
            'settings.blog.empty_description' => ['nullable', 'string', 'max:200'],
            // Doctors
            'settings.doctors.back_label' => ['nullable', 'string', 'max:40'],
            'settings.doctors.filter_all' => ['nullable', 'string', 'max:20'],
            'settings.doctors.experience_suffix' => ['nullable', 'string', 'max:40'],
            'settings.doctors.experience_label' => ['nullable', 'string', 'max:40'],
            'settings.doctors.opd_label' => ['nullable', 'string', 'max:20'],
            'settings.doctors.languages_label' => ['nullable', 'string', 'max:30'],
            'settings.doctors.about_label' => ['nullable', 'string', 'max:30'],
            'settings.doctors.education_label' => ['nullable', 'string', 'max:30'],
            'settings.doctors.achievements_label' => ['nullable', 'string', 'max:60'],
            'settings.doctors.related_eyebrow' => ['nullable', 'string', 'max:30'],
            'settings.doctors.related_title' => ['nullable', 'string', 'max:30'],
            'settings.doctors.empty_title' => ['nullable', 'string', 'max:40'],
            'settings.doctors.empty_description' => ['nullable', 'string', 'max:200'],
            // Departments
            'settings.departments.back_label' => ['nullable', 'string', 'max:40'],
            'settings.departments.doctors_badge' => ['nullable', 'string', 'max:20'],
            'settings.departments.services_badge' => ['nullable', 'string', 'max:20'],
            'settings.departments.services_eyebrow' => ['nullable', 'string', 'max:40'],
            'settings.departments.services_heading' => ['nullable', 'string', 'max:40'],
            'settings.departments.doctors_eyebrow' => ['nullable', 'string', 'max:40'],
            'settings.departments.doctors_heading' => ['nullable', 'string', 'max:40'],
            'settings.departments.doctors_subtitle' => ['nullable', 'string', 'max:60'],
            'settings.departments.doctors_subtitle_suffix' => ['nullable', 'string', 'max:20'],
            'settings.departments.empty_doctors_title' => ['nullable', 'string', 'max:40'],
            'settings.departments.empty_doctors_desc' => ['nullable', 'string', 'max:200'],
        ];
    }

    public function save(): void
    {
        $this->validate();

        Setting::setMany($this->settings);

        session()->flash('status', 'Settings saved.');
    }

    public function render()
    {
        return view('livewire.admin.settings.index')->title('Settings');
    }
}
