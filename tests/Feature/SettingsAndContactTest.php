<?php

namespace Tests\Feature;

use App\Livewire\Admin\Settings\Index;
use App\Livewire\Website\Contact;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class SettingsAndContactTest extends TestCase
{
    use RefreshDatabase;

    public function test_settings_save_persists_and_renders_on_site(): void
    {
        $this->actingAs(User::factory()->create());

        Livewire::test(Index::class)
            ->set('settings.site.name', 'Shubham International Hospital')
            ->set('settings.contact.phone', '+91 90000 11111')
            ->set('settings.contact.email', 'care@shubhamhospital.test')
            ->set('settings.contact.address', 'Civil Lines, Gorakhpur')
            ->call('save')
            ->assertHasNoErrors();

        $this->get('/')->assertOk()->assertSee('+91 90000 11111');
    }

    public function test_contact_form_stores_message(): void
    {
        Livewire::test(Contact::class)
            ->set('name', 'Jane Doe')
            ->set('email', 'jane@example.com')
            ->set('message', 'I would like to book a cardiology appointment.')
            ->call('submit')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('messages', [
            'email' => 'jane@example.com',
            'is_read' => false,
        ]);
    }

    public function test_contact_form_validates_input(): void
    {
        Livewire::test(Contact::class)
            ->set('email', 'not-an-email')
            ->set('message', 'short')
            ->call('submit')
            ->assertHasErrors(['email', 'message', 'name']);
    }

    public function test_admin_can_view_messages(): void
    {
        $this->actingAs(User::factory()->create());

        Message::create([
            'name' => 'Walk-in',
            'email' => 'walkin@example.com',
            'message' => 'Do you offer MRI scans on weekends?',
        ]);

        $this->get(route('admin.messages.index'))->assertOk()->assertSee('walkin@example.com');
    }
}
