<?php

namespace Database\Seeders;

use App\Models\Career;
use Illuminate\Database\Seeder;

class CareerSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'title' => 'Senior Interventional Cardiologist',
                'department' => 'Cardiology',
                'location' => 'New Delhi',
                'type' => 'Full-time',
                'description' => 'We are looking for an experienced interventional cardiologist to join our cardiac cath lab team. The ideal candidate will have extensive experience in complex coronary interventions, structural heart procedures, and peripheral interventions.',
                'requirements' => "DM/DNB in Cardiology\nMinimum 5 years of experience in interventional cardiology\nExperience with radial approach and complex PCI\nActive medical council registration",
                'salary_range' => '₹25–40 LPA',
                'is_visible' => true,
            ],
            [
                'title' => 'Pediatric Neurologist',
                'department' => 'Neurology',
                'location' => 'New Delhi',
                'type' => 'Full-time',
                'description' => 'Join our growing pediatric neurology department. We need a specialist who can manage epilepsy, developmental disorders, and neuromuscular conditions in children.',
                'requirements' => "DM/DNB in Pediatric Neurology\nFellowship in Epilepsy (preferred)\nMinimum 3 years clinical experience\nCompassionate bedside manner",
                'salary_range' => '₹20–30 LPA',
                'is_visible' => true,
            ],
            [
                'title' => 'Registered Nurse — ICU',
                'department' => 'Critical Care',
                'location' => 'New Delhi',
                'type' => 'Full-time',
                'description' => 'Looking for dedicated ICU nurses to provide critical care to patients in our state-of-the-art intensive care unit. Night shifts available.',
                'requirements' => "B.Sc Nursing or GNM\nMinimum 2 years ICU experience\nBLS/ACLS certified\nAbility to work in shifts",
                'salary_range' => '₹4–7 LPA',
                'is_visible' => true,
            ],
            [
                'title' => 'Medical Lab Technician',
                'department' => 'Pathology',
                'location' => 'New Delhi',
                'type' => 'Full-time',
                'description' => 'Operate and maintain laboratory equipment. Process samples and ensure accurate, timely reporting of test results.',
                'requirements' => "DMLT/BMLT\n1+ years experience in clinical laboratory\nKnowledge of hematology, biochemistry, microbiology\nNABL documentation experience a plus",
                'salary_range' => '₹3–5 LPA',
                'is_visible' => true,
            ],
        ];

        foreach ($rows as $row) {
            Career::updateOrCreate(
                ['title' => $row['title']],
                $row,
            );
        }
    }
}
