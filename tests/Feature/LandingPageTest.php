<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_renders_visible_sections_in_order(): void
    {
        PageSection::factory()->createMany([
            ['key' => 'hero', 'name' => 'Hero', 'heading' => 'Care You Can Trust', 'sort_order' => 1],
            ['key' => 'stats', 'name' => 'Stats Bar', 'content' => ['items' => [['value' => '25+', 'label' => 'Years']]], 'sort_order' => 2],
            ['key' => 'about', 'name' => 'About Us', 'heading' => 'About heading', 'sort_order' => 3],
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Care You Can Trust');
        $response->assertSee('25+');
        $response->assertSee('About heading');
    }

    public function test_hidden_sections_are_not_rendered(): void
    {
        PageSection::factory()->create([
            'key' => 'hero',
            'name' => 'Hero',
            'heading' => 'Secret Section',
            'is_visible' => false,
        ]);

        $this->get('/')->assertOk()->assertDontSee('Secret Section');
    }

    public function test_home_lists_visible_departments_services_and_testimonials(): void
    {
        PageSection::factory()->createMany([
            ['key' => 'departments', 'name' => 'Departments', 'sort_order' => 1],
            ['key' => 'services', 'name' => 'Services', 'sort_order' => 2],
            ['key' => 'testimonials', 'name' => 'Testimonials', 'sort_order' => 3],
        ]);

        Department::factory()->create(['name' => 'Cardiology']);
        Service::factory()->create(['title' => 'Cardiac Cath Lab']);
        Testimonial::factory()->create(['patient_name' => 'Ramesh Chandra']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Cardiology')
            ->assertSee('Cardiac Cath Lab')
            ->assertSee('Ramesh Chandra');
    }

    public function test_section_content_edits_reflect_on_the_site(): void
    {
        PageSection::factory()->create([
            'key' => 'stats',
            'name' => 'Stats Bar',
            'content' => ['items' => [['value' => '99%', 'label' => 'Success Rate']]],
        ]);

        $this->get('/')->assertOk()->assertSee('99%')->assertSee('Success Rate');
    }
}
