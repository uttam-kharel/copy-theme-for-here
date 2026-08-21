<?php

namespace Database\Seeders;

use App\Models\HealthPackage;
use Illuminate\Database\Seeder;

class PackageSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            [
                'name' => 'Basic Health Check-up',
                'slug' => 'basic-health-checkup',
                'description' => 'Essential screening for everyday health. Ideal for individuals under 30 with no pre-existing conditions.',
                'price' => 999,
                'original_price' => 1499,
                'features' => [
                    'Complete Blood Count (CBC)',
                    'Blood Sugar Fasting',
                    'Lipid Profile',
                    'Liver Function Test (LFT)',
                    'Kidney Function Test (KFT)',
                    'Urine Routine',
                    'Physical Examination',
                    'Doctor Consultation',
                ],
                'icon' => 'heart',
                'is_popular' => false,
                'is_visible' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Comprehensive Health Check-up',
                'slug' => 'comprehensive-health-checkup',
                'description' => 'In-depth screening covering all major organ systems. Recommended for adults 30+.',
                'price' => 2499,
                'original_price' => 3999,
                'features' => [
                    'Complete Blood Count (CBC)',
                    'Blood Sugar Fasting & PP',
                    'HbA1c (Diabetes)',
                    'Lipid Profile',
                    'Liver Function Test (LFT)',
                    'Kidney Function Test (KFT)',
                    'Thyroid Profile (T3, T4, TSH)',
                    'Iron Studies',
                    'Vitamin D & B12',
                    'Urine Routine',
                    'ECG',
                    'Chest X-ray',
                    'Physician Consultation',
                    'Dietician Consultation',
                ],
                'icon' => 'stethoscope',
                'is_popular' => true,
                'is_visible' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Executive Health Check-up',
                'slug' => 'executive-health-checkup',
                'description' => 'Premium screening with advanced diagnostics for busy professionals. Includes cardiac and cancer markers.',
                'price' => 4999,
                'original_price' => 7499,
                'features' => [
                    'Everything in Comprehensive Package',
                    'Cardiac Markers (hs-CRP, Homocysteine)',
                    'PSA (Prostate Screening)',
                    'CA-125 (Ovarian Screening)',
                    'Treadmill Test (TMT)',
                    'Echo Cardiography',
                    'Abdominal Ultrasound',
                    'DEXA Scan (Bone Density)',
                    'Pulmonary Function Test',
                    'Comprehensive Eye Exam',
                    'ENT Screening',
                    'Specialist Consultation (2)',
                    'Executive Lounge Access',
                ],
                'icon' => 'shield-check',
                'is_popular' => false,
                'is_visible' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Cardiac Screening Package',
                'slug' => 'cardiac-screening',
                'description' => 'Focused heart health assessment for those with family history or risk factors.',
                'price' => 1999,
                'original_price' => 2999,
                'features' => [
                    'ECG',
                    'Echo Cardiography',
                    'Treadmill Test (TMT)',
                    'Lipid Profile',
                    'Blood Sugar Fasting',
                    'hs-CRP (Cardiac Risk)',
                    'Homocysteine',
                    'Chest X-ray',
                    'Cardiologist Consultation',
                ],
                'icon' => 'heart-pulse',
                'is_popular' => false,
                'is_visible' => true,
                'sort_order' => 4,
            ],
            [
                'name' => 'Women\'s Wellness Package',
                'slug' => 'womens-wellness',
                'description' => 'Tailored health screening covering hormonal, bone, and cancer screening for women.',
                'price' => 2999,
                'original_price' => 4499,
                'features' => [
                    'Complete Blood Count',
                    'Thyroid Profile',
                    'Iron Studies & Vitamin D',
                    'Blood Sugar & HbA1c',
                    'Lipid Profile',
                    'Liver & Kidney Function',
                    'Pap Smear',
                    'Mammography',
                    'Pelvic Ultrasound',
                    'DEXA Scan (Bone Density)',
                    'Gynecologist Consultation',
                    'Nutrition Counselling',
                ],
                'icon' => 'flower-2',
                'is_popular' => false,
                'is_visible' => true,
                'sort_order' => 5,
            ],
        ];

        foreach ($rows as $row) {
            HealthPackage::updateOrCreate(
                ['slug' => $row['slug']],
                $row,
            );
        }
    }
}
