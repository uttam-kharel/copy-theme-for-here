<?php

namespace App\Livewire\Admin\Posts;

use App\Services\MediaUploader;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.admin')]
class Create extends Component
{
    use WithFileUploads;

    public PostForm $form;

    public function save(MediaUploader $uploader)
    {
        $this->form->store($uploader);

        session()->flash('status', 'Post created.');

        return $this->redirectRoute('admin.posts.index', navigate: true);
    }

    public function render()
    {
        return view('livewire.admin.posts.form')->title('New Blog Post');
    }
}
