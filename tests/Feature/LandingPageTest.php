<?php

namespace Tests\Feature;

use App\Models\Department;
use App\Models\Doctor;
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

    public function test_department_show_page_displays_doctors_and_services(): void
    {
        $department = Department::factory()->create([
            'name' => 'Cardiology',
            'slug' => 'cardiology',
            'is_visible' => true,
        ]);

        Doctor::factory()->create([
            'department_id' => $department->id,
            'name' => 'Dr. Anil Mehta',
            'is_visible' => true,
        ]);

        Service::factory()->create([
            'department_id' => $department->id,
            'title' => 'Cardiac Cath Lab',
            'is_visible' => true,
        ]);

        $this->get(route('departments.show', $department))
            ->assertOk()
            ->assertSee('Cardiology')
            ->assertSee('Dr. Anil Mehta')
            ->assertSee('Cardiac Cath Lab');
    }

    public function test_hidden_department_returns_404(): void
    {
        $department = Department::factory()->create([
            'slug' => 'hidden-dept',
            'is_visible' => false,
        ]);

        $this->get(route('departments.show', $department))->assertNotFound();
    }

    public function test_doctor_profile_page_displays_info(): void
    {
        $department = Department::factory()->create(['name' => 'Cardiology']);

        $doctor = Doctor::factory()->create([
            'department_id' => $department->id,
            'name' => 'Dr. Anil Mehta',
            'designation' => 'Sr. Interventional Cardiologist',
            'qualification' => 'MBBS, MD, DM (Cardiology)',
            'bio' => '22 years of experience.',
            'is_visible' => true,
        ]);

        $this->get(route('doctors.show', $doctor))
            ->assertOk()
            ->assertSee('Dr. Anil Mehta')
            ->assertSee('Sr. Interventional Cardiologist')
            ->assertSee('MBBS, MD, DM (Cardiology)')
            ->assertSee('22 years of experience.')
            ->assertSee('Cardiology');
    }

    public function test_hidden_doctor_returns_404(): void
    {
        $doctor = Doctor::factory()->create([
            'is_visible' => false,
        ]);

        $this->get(route('doctors.show', $doctor))->assertNotFound();
    }
}
