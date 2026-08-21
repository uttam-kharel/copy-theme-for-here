<?php

namespace Tests\Feature;

use App\Models\Navigation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_top_level_items_exclude_children(): void
    {
        $parent = Navigation::create([
            'label' => 'About Us',
            'url' => '#',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        $child = Navigation::create([
            'label' => 'Our Team',
            'parent_id' => $parent->id,
            'route' => 'doctors',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        $topLevel = Navigation::topLevel()->visible()->get();

        $this->assertCount(1, $topLevel);
        $this->assertSame('About Us', $topLevel->first()->label);
    }

    public function test_children_are_loaded_via_eager_loading(): void
    {
        $parent = Navigation::create([
            'label' => 'Services',
            'route' => 'services',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        Navigation::create([
            'label' => 'Cardiology',
            'parent_id' => $parent->id,
            'route' => 'services',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        Navigation::create([
            'label' => 'Neurology',
            'parent_id' => $parent->id,
            'route' => 'services',
            'is_visible' => true,
            'sort_order' => 2,
        ]);

        $items = Navigation::topLevel()->visible()->ordered()
            ->with(['children' => fn ($q) => $q->visible()->ordered()])
            ->get();

        $this->assertCount(2, $items->first()->children);
    }

    public function test_hidden_items_are_excluded(): void
    {
        Navigation::create([
            'label' => 'Secret Page',
            'url' => '/secret',
            'is_visible' => false,
            'sort_order' => 1,
        ]);

        $visible = Navigation::visible()->get();

        $this->assertCount(0, $visible);
    }

    public function test_resolved_url_returns_route_url(): void
    {
        $item = Navigation::create([
            'label' => 'Home',
            'route' => 'home',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        $this->assertEquals(route('home'), $item->resolvedUrl());
    }

    public function test_resolved_url_returns_fallback_for_no_route(): void
    {
        $item = Navigation::create([
            'label' => 'External',
            'url' => 'https://example.com',
            'is_visible' => true,
            'sort_order' => 1,
        ]);

        $this->assertEquals('https://example.com', $item->resolvedUrl());
    }
}
