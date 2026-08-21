<?php

namespace App\Livewire\Website\Blog;

use App\Enums\PostStatus;
use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.website')]
class Show extends Component
{
    public Post $post;

    public function mount(Post $post)
    {
        abort_unless($post->status === PostStatus::Published && $post->published_at?->lte(now()), 404);

        $this->post = $post;
    }

    public function render()
    {
        return view('livewire.website.blog.show', [
            'related' => Post::query()
                ->published()
                ->latest()
                ->where('id', '!=', $this->post->id)
                ->take(3)
                ->get(),
        ])->title($this->post->title);
    }
}
