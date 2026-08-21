<?php

namespace App\Livewire\Admin\Posts;

use App\Models\Post;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.admin')]
class Index extends Component
{
    use WithPagination;

    public function deleteRecord(int $id): void
    {
        Post::query()->findOrFail($id)->delete();

        session()->flash('status', 'Post deleted.');
    }

    public function render()
    {
        return view('livewire.admin.posts.index', [
            'records' => Post::query()->latest('updated_at')->paginate(10),
        ])->title('Blog Posts');
    }
}
