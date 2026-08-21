<?php

namespace App\Livewire\Website\Blog;

use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Index extends Component
{
    public function render()
    {
        return view('livewire.website.blog.index', [
            'posts' => Post::query()->published()->latest()->paginate(9),
        ])->title('Health Blog');
    }
}
