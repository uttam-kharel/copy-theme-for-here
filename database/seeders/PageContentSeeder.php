<?php

namespace Database\Seeders;

use App\Models\PageContent;
use Illuminate\Database\Seeder;

class PageContentSeeder extends Seeder
{
    public function run(): void
    {
        PageContent::updateOrCreate(
            ['section_key' => 'privacy_policy'],
            [
                'title' => 'Privacy Policy',
                'slug' => 'privacy-policy',
                'body' => '<h2>Introduction</h2><p>At Shubham International Hospital, we are committed to protecting the privacy of our patients, visitors, and users of our website. This Privacy Policy explains how we collect, use, and safeguard your information.</p><h2>Information We Collect</h2><p>We may collect personal information such as your name, email address, phone number, and medical history when you fill out forms on our website, book appointments, or contact us.</p><h2>How We Use Your Information</h2><ul><li>To schedule appointments and provide medical services</li><li>To respond to your inquiries and requests</li><li>To send important health updates and newsletters (with your consent)</li><li>To improve our website and services</li></ul><h2>Data Security</h2><p>We implement appropriate security measures to protect your personal information. However, no method of transmission over the Internet is 100% secure.</p><h2>Contact Us</h2><p>If you have questions about this Privacy Policy, please contact us at our hospital or email us.</p>',
                'content_value' => ['last_updated' => '2026-08-21'],
            ],
        );

        PageContent::updateOrCreate(
            ['section_key' => 'terms_conditions'],
            [
                'title' => 'Terms & Conditions',
                'slug' => 'terms-conditions',
                'body' => '<h2>Acceptance of Terms</h2><p>By accessing and using the Shubham International Hospital website, you accept and agree to be bound by these Terms and Conditions.</p><h2>Medical Disclaimer</h2><p>The information provided on this website is for general informational purposes only. It is not intended as a substitute for professional medical advice, diagnosis, or treatment.</p><h2>Appointments</h2><p>Online appointment booking is subject to doctor availability. The hospital reserves the right to reschedule or cancel appointments due to unforeseen circumstances.</p><h2>Intellectual Property</h2><p>All content on this website, including text, graphics, logos, and images, is the property of Shubham International Hospital and is protected by copyright laws.</p>',
                'content_value' => ['last_updated' => '2026-08-21'],
            ],
        );

        PageContent::updateOrCreate(
            ['section_key' => 'international_patients'],
            [
                'title' => 'International Patients',
                'slug' => 'international-patients',
                'body' => '<h2>Welcome to Shubham International Hospital</h2><p>We welcome patients from around the world. Our international patient services ensure a comfortable and seamless healthcare experience.</p><h2>Services for International Patients</h2><ul><li>Visa assistance and invitation letters</li><li>Airport pickup and drop-off</li><li>Language interpretation services</li><li>International insurance coordination</li><li>Accommodation arrangements near the hospital</li><li>Dedicated international patient coordinator</li></ul><h2>Why Choose Us?</h2><p>Our hospital combines world-class medical infrastructure with compassionate care. We have treated patients from over 20 countries with consistently high satisfaction rates.</p>',
                'content_value' => ['countries' => '20+'],
            ],
        );

        PageContent::updateOrCreate(
            ['section_key' => 'awards'],
            [
                'title' => 'Awards & Recognitions',
                'slug' => 'awards',
                'body' => '<h2>Our Accolades</h2><p>Shubham International Hospital has been recognized for excellence in healthcare delivery and patient safety.</p><h2>Awards</h2><ul><li><strong>NABH Accreditation</strong> — National Accreditation Board for Hospitals & Healthcare Providers</li><li><strong>Best Multi-Specialty Hospital Award 2025</strong> — Healthcare Excellence Awards</li><li><strong>Patient Safety Excellence Award</strong> — Recognized for zero infection rates in critical care</li><li><strong>Top 10 Cardiology Centers in North India</strong> — Medical Tourism Association</li><li><strong>Green Hospital Certification</strong> — Eco-friendly hospital practices</li></ul>',
                'content_value' => [],
            ],
        );

        PageContent::updateOrCreate(
            ['section_key' => 'insurance'],
            [
                'title' => 'Insurance Partners',
                'slug' => 'insurance',
                'body' => '<h2>Cashless Treatment Available</h2><p>We have tie-ups with leading insurance providers to offer cashless treatment facilities to our patients.</p><h2>Our Insurance Partners</h2><ul><li>New India Assurance</li><li>Star Health Insurance</li><li>Bajaj Allianz General Insurance</li><li>HDFC ERGO</li><li>ICICI Lombard</li><li>Reliance General Insurance</li><li>United India Insurance</li><li>Max Bupa Health Insurance</li></ul><p>Please contact our insurance desk at the hospital for detailed information about your coverage and eligibility.</p>',
                'content_value' => [],
            ],
        );

        PageContent::updateOrCreate(
            ['section_key' => 'virtual_tour'],
            [
                'title' => 'Virtual Tour of Our Hospital',
                'slug' => 'virtual-tour',
                'body' => '<h2>Explore Our Facility</h2><p>Take a virtual tour of Shubham International Hospital and explore our world-class facilities from the comfort of your home.</p><h2>What You Will See</h2><ul><li>State-of-the-art Operation Theatres</li><li>Advanced ICU and Critical Care Units</li><li>Modern Diagnostic Labs</li><li>Comfortable Patient Rooms</li><li>Emergency Department</li><li>Outpatient Departments</li></ul>',
                'content_value' => ['video_url' => 'https://www.youtube.com/embed/dQw4w9WgXcQ'],
            ],
        );

        $glossaryTerms = [
            ['title' => 'Angioplasty', 'slug' => 'angioplasty', 'body' => 'A procedure to open blocked coronary arteries using a balloon catheter, often with stent placement.'],
            ['title' => 'CT Scan', 'slug' => 'ct-scan', 'body' => 'Computed Tomography — a detailed X-ray imaging technique that creates cross-sectional images of the body.'],
            ['title' => 'Dialysis', 'slug' => 'dialysis', 'body' => 'A treatment that performs the function of the kidneys when they fail, filtering waste products from the blood.'],
            ['title' => 'ECG', 'slug' => 'ecg', 'body' => 'Electrocardiogram — a test that records the electrical activity of the heart to detect abnormalities.'],
            ['title' => 'MRI', 'slug' => 'mri', 'body' => 'Magnetic Resonance Imaging — uses magnetic fields and radio waves to create detailed images of organs and tissues.'],
            ['title' => 'Endoscopy', 'slug' => 'endoscopy', 'body' => 'A procedure using a thin, flexible tube with a camera to examine the digestive tract.'],
            ['title' => 'Physiotherapy', 'slug' => 'physiotherapy', 'body' => 'Treatment of disease, injury, or deformity by physical methods such as massage, heat treatment, and exercise.'],
            ['title' => 'Chemotherapy', 'slug' => 'chemotherapy', 'body' => 'The use of chemical substances (drugs) to treat cancer by killing or slowing the growth of cancer cells.'],
            ['title' => 'Biopsy', 'slug' => 'biopsy', 'body' => 'A medical test involving the removal of cells or tissues for examination to determine the presence of disease.'],
            ['title' => 'Laparoscopy', 'slug' => 'laparoscopy', 'body' => 'Minimally invasive surgery using small incisions and a camera to perform procedures inside the abdomen.'],
            ['title' => 'OPD', 'slug' => 'opd', 'body' => 'Outpatient Department — where patients visit for consultation without being admitted to the hospital.'],
            ['title' => 'ICU', 'slug' => 'icu', 'body' => 'Intensive Care Unit — a specialized department providing intensive medicine and life support for critically ill patients.'],
        ];

        foreach ($glossaryTerms as $i => $term) {
            PageContent::updateOrCreate(
                ['section_key' => 'glossary', 'title' => $term['title']],
                [...$term, 'slug' => $term['slug'], 'sort_order' => $i, 'content_value' => []],
            );
        }

        $events = [
            [
                'title' => 'Free Cardiac Screening Camp',
                'slug' => 'cardiac-screening-camp-2026',
                'body' => 'Get free ECG, blood pressure check, and consultation with our cardiologists. Open to all adults above 40 years.',
                'content_value' => ['date' => '2026-09-15', 'time' => '9:00 AM - 4:00 PM', 'location' => 'Hospital Ground Floor'],
            ],
            [
                'title' => 'Diabetes Awareness Workshop',
                'slug' => 'diabetes-workshop-2026',
                'body' => 'Learn about managing diabetes from our endocrinologists. Free blood sugar testing included.',
                'content_value' => ['date' => '2026-10-20', 'time' => '10:00 AM - 1:00 PM', 'location' => 'Conference Hall A'],
            ],
        ];

        foreach ($events as $i => $event) {
            PageContent::updateOrCreate(
                ['section_key' => 'event', 'slug' => $event['slug']],
                [...$event, 'sort_order' => $i],
            );
        }
    }
}
