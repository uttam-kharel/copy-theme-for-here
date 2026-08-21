<?php

namespace App\Livewire\Website;

use App\Models\Career;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\HealthPackage;
use App\Models\Post;
use App\Models\Service;
use Livewire\Component;

class Sitemap extends Component
{
    public array $departments = [];

    public array $services = [];

    public array $doctors = [];

    public array $posts = [];

    public array $careers = [];

    public array $packages = [];

    public function mount(): void
    {
        $this->departments = Department::select('id', 'name', 'slug')->orderBy('name')->get()->toArray();
        $this->services = Service::select('id', 'title', 'slug')->orderBy('title')->get()->toArray();
        $this->doctors = Doctor::select('id', 'name', 'slug')->orderBy('name')->get()->toArray();
        $this->posts = Post::select('id', 'title', 'slug')->orderBy('created_at', 'desc')->get()->toArray();
        $this->careers = Career::where('is_active', true)->select('id', 'title', 'slug')->orderBy('created_at', 'desc')->get()->toArray();
        $this->packages = HealthPackage::where('is_active', true)->select('id', 'name', 'slug')->orderBy('name')->get()->toArray();
    }

    public function render()
    {
        return view('livewire.website.sitemap')->layout('components.layouts.app');
    }
}
