<?php

namespace App\Livewire\Admin\Dashboard;

use App\Models\Department;
use App\Models\Doctor;
use App\Models\Message;
use App\Models\Post;
use App\Models\Service;
use App\Models\Testimonial;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.admin')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.admin.dashboard.index', [
            'counts' => [
                'departments' => Department::count(),
                'services' => Service::count(),
                'doctors' => Doctor::count(),
                'testimonials' => Testimonial::count(),
                'posts' => Post::count(),
                'messages' => Message::unread()->count(),
            ],
            'recentMessages' => Message::query()->latest()->take(5)->get(),
        ])->title('Dashboard');
    }
}
