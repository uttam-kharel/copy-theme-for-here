<?php

namespace App\Livewire\Admin\Posts;

use App\Models\Post;
use App\Services\MediaUploader;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class Edit extends Component
{
    use WithFileUploads;

    public Post $record;

    public PostForm $form;

    public function mount(): void
    {
        $this->form->setPost($this->record);
    }

    public function save(MediaUploader $uploader)
    {
        $this->form->update($uploader);

        session()->flash('status', 'Post updated.');

        return $this->redirectRoute('admin.posts.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.posts.form')->title('Edit Blog Post');
    }
}
