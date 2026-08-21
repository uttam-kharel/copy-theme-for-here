<?php

namespace App\Livewire\Admin\Posts;

use App\Enums\PostStatus;
use App\Models\Post;
use App\Services\MediaUploader;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Livewire\Form;

class PostForm extends Form
{
    public ?Post $post = null;

    public string $title = '';

    public string $slug = '';

    public string $excerpt = '';

    public string $body = '';

    /** @var mixed */
    public $cover_image = null;

    public string $status = 'draft';

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:180'],
            'slug' => ['required', 'string', 'max:180', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($this->post)],
            'excerpt' => ['nullable', 'string', 'max:300'],
            'body' => ['required', 'string', 'min:20'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'status' => ['required', 'in:'.PostStatus::Draft->value.','.PostStatus::Published->value],
        ];
    }

    public function setPost(Post $post): void
    {
        $this->post = $post;

        $this->title = $post->title;
        $this->slug = $post->slug;
        $this->excerpt = (string) $post->excerpt;
        $this->body = $post->body;
        $this->status = $post->status->value;
    }

    public function updatedTitle(string $value): void
    {
        if (! $this->post) {
            $this->slug = Str::slug($value);
        }
    }

    private function resolveCover(MediaUploader $uploader, array &$data): void
    {
        if ($this->cover_image instanceof UploadedFile) {
            if ($this->post?->cover_image) {
                $uploader->delete($this->post->cover_image);
            }

            $data['cover_image'] = $uploader->handle($this->cover_image, 'posts')->path;
        } else {
            unset($data['cover_image']);
        }
    }

    public function store(MediaUploader $uploader): void
    {
        $data = $this->validate();

        $this->resolveCover($uploader, $data);

        $data['author_id'] = auth()->id();
        $data['published_at'] = $data['status'] === PostStatus::Published->value ? now() : null;

        Post::create($data);
    }

    public function update(MediaUploader $uploader): void
    {
        $data = $this->validate();

        $this->resolveCover($uploader, $data);

        if ($data['status'] === PostStatus::Published->value && ! $this->post->published_at) {
            $data['published_at'] = now();
        }

        $this->post->update($data);
    }
}
