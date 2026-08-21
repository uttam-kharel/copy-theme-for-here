<?php

namespace Database\Seeders;

use App\Models\Navigation;
use Illuminate\Database\Seeder;

class NavigationSeeder extends Seeder
{
    public function run(): void
    {
        $headerItems = [
            [
                'label' => 'Home',
                'route' => 'home',
                'icon' => 'home',
                'sort_order' => 1,
                'position' => 'both',
            ],
            [
                'label' => 'About Us',
                'route' => null,
                'url' => '#',
                'icon' => 'info',
                'sort_order' => 2,
                'position' => 'header',
                'children' => [
                    ['label' => 'About Our Hospital', 'route' => 'home', 'icon' => 'info', 'sort_order' => 1],
                    ['label' => 'Our Team', 'route' => 'doctors', 'icon' => 'users', 'sort_order' => 2],
                    ['label' => 'Our Departments', 'route' => 'departments', 'icon' => 'layers', 'sort_order' => 3],
                    ['label' => 'Awards & Recognition', 'route' => 'awards', 'icon' => 'award', 'sort_order' => 4],
                    ['label' => 'Virtual Tour', 'route' => 'virtual-tour', 'icon' => 'globe', 'sort_order' => 5],
                    ['label' => 'International Patients', 'route' => 'international-patients', 'icon' => 'globe', 'sort_order' => 6],
                    ['label' => 'Insurance Partners', 'route' => 'insurance', 'icon' => 'shield-check', 'sort_order' => 7],
                ],
            ],
            [
                'label' => 'Departments',
                'route' => 'departments',
                'icon' => 'layers',
                'sort_order' => 3,
                'position' => 'both',
            ],
            [
                'label' => 'Services',
                'route' => 'services',
                'icon' => 'clipboard-check',
                'sort_order' => 4,
                'position' => 'both',
            ],
            [
                'label' => 'Doctors',
                'route' => 'doctors',
                'icon' => 'stethoscope',
                'sort_order' => 5,
                'position' => 'both',
            ],
            [
                'label' => 'Blog',
                'route' => 'blog.index',
                'icon' => 'newspaper',
                'sort_order' => 6,
                'position' => 'both',
            ],
            [
                'label' => 'Packages',
                'route' => 'packages',
                'icon' => 'heart',
                'sort_order' => 7,
                'position' => 'both',
            ],
            [
                'label' => 'Careers',
                'route' => 'careers',
                'icon' => 'briefcase',
                'sort_order' => 8,
                'position' => 'both',
            ],            ['label' => 'Packages',
                'route' => 'packages',
                'icon' => 'heart',
                'sort_order' => 7,
                'position' => 'both',
            ],
            ['label' => 'Careers',
                'route' => 'careers',
                'icon' => 'briefcase',
                'sort_order' => 8,
                'position' => 'both',
            ],
            ['label' => 'Contact',
                'route' => 'contact',
                'icon' => 'mail',
                'sort_order' => 9,
                'position' => 'both',
            ],
            ['label' => 'Events',
                'route' => 'events',
                'icon' => 'calendar',
                'sort_order' => 10,
                'position' => 'header',
            ],
            ['label' => 'Patient Feedback',
                'route' => 'patient-feedback',
                'icon' => 'star',
                'sort_order' => 11,
                'position' => 'header',
            ],
        ];

        foreach ($headerItems as $item) {
            $children = $item['children'] ?? [];
            unset($item['children']);

            $parent = Navigation::updateOrCreate(
                ['label' => $item['label']],
                [...$item, 'is_visible' => true],
            );

            foreach ($children as $child) {
                Navigation::updateOrCreate(
                    ['label' => $child['label'], 'parent_id' => $parent->id],
                    [...$child, 'is_visible' => true, 'parent_id' => $parent->id, 'position' => 'header'],
                );
            }
        }

        // Footer-only items (not in header)
        $footerItems = [
            ['label' => 'Book an Appointment', 'route' => 'contact', 'icon' => 'calendar', 'sort_order' => 1],
            ['label' => 'Health Check-ups', 'route' => 'services', 'icon' => 'clipboard-check', 'sort_order' => 2],
            ['label' => 'Find a Doctor', 'route' => 'doctors', 'icon' => 'stethoscope', 'sort_order' => 3],
            ['label' => 'Health Blog', 'route' => 'blog.index', 'icon' => 'newspaper', 'sort_order' => 4],
        ];

        foreach ($footerItems as $item) {
            Navigation::updateOrCreate(
                ['label' => $item['label'], 'position' => 'footer'],
                [...$item, 'is_visible' => true, 'position' => 'footer'],
            );
        }

        // Legal and utility footer links
        $utilityItems = [
            ['label' => 'Privacy Policy', 'route' => 'privacy-policy', 'icon' => 'shield-check', 'sort_order' => 10, 'position' => 'footer'],
            ['label' => 'Terms & Conditions', 'route' => 'terms', 'icon' => 'file-text', 'sort_order' => 11, 'position' => 'footer'],
            ['label' => 'Sitemap', 'route' => 'sitemap', 'icon' => 'globe', 'sort_order' => 12, 'position' => 'footer'],
            ['label' => 'Downloads', 'route' => 'downloads', 'icon' => 'download', 'sort_order' => 13, 'position' => 'footer'],
            ['label' => 'Glossary', 'route' => 'medical-glossary', 'icon' => 'book-open', 'sort_order' => 14, 'position' => 'footer'],
        ];

        foreach ($utilityItems as $item) {
            Navigation::updateOrCreate(
                ['label' => $item['label'], 'position' => 'footer'],
                [...$item, 'is_visible' => true, 'position' => 'footer'],
            );
        }
    }
}
