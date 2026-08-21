<?php

namespace Tests\Feature;

use App\Livewire\Admin\Services\Create;
use App\Livewire\Admin\Services\Index;
use App\Livewire\Cms\BlockEditor;
use App\Livewire\Cms\PageBuilder;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class CmsPanelTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->create();
    }

    public function test_service_can_be_created_toggled_and_deleted_via_panel(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(Create::class)
            ->set('form.title', 'Dialysis Unit')
            ->set('form.description', 'Advanced renal care.')
            ->call('save')
            ->assertHasNoErrors();

        $service = Service::query()->where('title', 'Dialysis Unit')->firstOrFail();
        $this->assertTrue($service->is_visible);

        Livewire::test(Index::class)->call('toggleVisibility', $service->id);
        $this->assertFalse($service->fresh()->is_visible);

        Livewire::test(Index::class)->call('deleteRecord', $service->id);
        $this->assertDatabaseMissing('services', ['id' => $service->id]);
    }

    public function test_service_validation_blocks_empty_title(): void
    {
        $this->actingAs($this->admin);

        Livewire::test(Create::class)
            ->set('form.title', '')
            ->call('save')
            ->assertHasErrors(['form.title']);
    }

    public function test_page_builder_can_hide_and_reorder_sections(): void
    {
        $this->actingAs($this->admin);

        $first = PageSection::factory()->create(['key' => 'hero', 'sort_order' => 1]);
        $second = PageSection::factory()->create(['key' => 'stats', 'sort_order' => 2]);

        Livewire::test(PageBuilder::class)
            ->call('move', $second->id, 'up')
            ->assertOk();

        $this->assertEquals(1, $second->fresh()->sort_order);
        $this->assertEquals(2, $first->fresh()->sort_order);

        Livewire::test(PageBuilder::class)
            ->call('toggleVisibility', $first->id);

        $this->assertFalse($first->fresh()->is_visible);
    }

    public function test_block_editor_saves_stats_items(): void
    {
        $this->actingAs($this->admin);

        $section = PageSection::factory()->create([
            'key' => 'stats',
            'name' => 'Stats Bar',
            'content' => ['items' => []],
        ]);

        Livewire::test(BlockEditor::class, ['section' => $section])
            ->set('heading', 'By the numbers')
            ->set('blocks', [['value' => '40+', 'label' => 'Surgeons']])
            ->call('save');

        $section->refresh();
        $this->assertSame('By the numbers', $section->heading);
        $this->assertSame('40+', $section->content['items'][0]['value']);
    }

    public function test_block_editor_saves_hero_image_url(): void
    {
        $this->actingAs($this->admin);

        $section = PageSection::factory()->create([
            'key' => 'hero',
            'name' => 'Hero',
            'content' => [],
        ]);

        Livewire::test(BlockEditor::class, ['section' => $section])
            ->set('heading', 'Welcome')
            ->set('currentImageUrl', '/images/custom-hero.jpg')
            ->call('save');

        $section->refresh();
        $this->assertSame('/images/custom-hero.jpg', $section->content('image'));
    }

    public function test_block_editor_removes_hero_image(): void
    {
        $this->actingAs($this->admin);

        $section = PageSection::factory()->create([
            'key' => 'hero',
            'name' => 'Hero',
            'content' => ['image' => '/images/old.jpg'],
        ]);

        Livewire::test(BlockEditor::class, ['section' => $section])
            ->call('removeSectionImage')
            ->call('save');

        $section->refresh();
        $this->assertNull($section->content('image'));
    }
}
