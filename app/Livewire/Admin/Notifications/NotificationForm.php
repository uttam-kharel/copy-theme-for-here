<?php

namespace App\Livewire\Admin\Notifications;

use App\Models\SiteNotification;
use Livewire\Form;

class NotificationForm extends Form
{
    public ?SiteNotification $notification = null;

    public string $title = '';

    public string $body = '';

    public ?string $image = null;

    public string $content_type = 'text';

    public ?string $content_url = null;

    public string $type = 'info';

    public ?string $button_label = null;

    public ?string $button_url = null;

    public bool $is_visible = true;

    public ?string $starts_at = null;

    public ?string $ends_at = null;

    public int $sort_order = 0;

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:2', 'max:120'],
            'body' => ['required', 'string', 'min:5', 'max:500'],
            'image' => ['nullable', 'string', 'max:255'],
            'content_type' => ['required', 'in:text,image,pdf'],
            'content_url' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['integer', 'min:0'],
            'type' => ['required', 'in:info,success,warning,error'],
            'button_label' => ['nullable', 'string', 'max:40'],
            'button_url' => ['nullable', 'string', 'max:255'],
            'is_visible' => ['boolean'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ];
    }

    public function setNotification(SiteNotification $notification): void
    {
        $this->notification = $notification;
        $this->title = $notification->title;
        $this->body = $notification->body;
        $this->image = $notification->image;
        $this->content_type = $notification->content_type;
        $this->content_url = $notification->content_url;
        $this->type = $notification->type;
        $this->button_label = $notification->button_label;
        $this->button_url = $notification->button_url;
        $this->is_visible = $notification->is_visible;
        $this->starts_at = $notification->starts_at?->format('Y-m-d\TH:i');
        $this->ends_at = $notification->ends_at?->format('Y-m-d\TH:i');
        $this->sort_order = $notification->sort_order;
    }

    public function store(): void
    {
        SiteNotification::create($this->validate());
    }

    public function update(): void
    {
        $this->notification->update($this->validate());
    }
}
