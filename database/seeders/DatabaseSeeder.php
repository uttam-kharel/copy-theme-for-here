<?php

namespace Database\Seeders;

use App\Enums\PostStatus;
use App\Models\Department;
use App\Models\Doctor;
use App\Models\PageSection;
use App\Models\Post;
use App\Models\Service;
use App\Models\Setting;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            AdminUserSeeder::class,
            SettingSeeder::class,
            NavigationSeeder::class,
            PageSectionSeeder::class,
            DepartmentSeeder::class,
            ServiceSeeder::class,
            DoctorSeeder::class,
            TestimonialSeeder::class,
            PostSeeder::class,
            CareerSeeder::class,
            PackageSeeder::class,
            PageContentSeeder::class,
        ]);
    }
}

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::query()->updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'password' => Hash::make(env('ADMIN_PASSWORD', 'password')),
                'email_verified_at' => now(),
            ],
        );
    }
}

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        Setting::setMany([
            'site.name' => 'Shubham International Hospital',
            'site.short_name' => 'SIH',
            'site.tagline' => 'Healing Hands, Caring Hearts',
            'site.description' => 'Multi-speciality hospital delivering compassionate, world-class healthcare.',
            'header.cta_label' => 'Book Appointment',
            'contact.phone' => '+91 98765 43210',
            'contact.emergency' => '+91 98765 43211',
            'contact.email' => 'shubhamintlhospital@gmail.com',
            'contact.address' => 'Hospital Road, Civil Lines, New Delhi 110001',
            'contact.hours' => 'OPD: Mon–Sat, 9:00 AM – 8:00 PM · Emergency: 24×7',
            'contact.page_eyebrow' => 'Get in touch',
            'contact.page_title' => 'We are Here For You',
            'contact.page_subtitle' => 'Send us a message and our team will get back to you within one working day.',
            'contact.form_button' => 'Send Message',
            'contact.form_success' => 'Thank you! Your message has been received. Our team will contact you shortly.',
            'social.facebook' => 'https://facebook.com',
            'social.instagram' => 'https://instagram.com',
            'social.twitter' => 'https://x.com',
            'social.youtube' => 'https://youtube.com',
            'images.hero' => '/images/hero.svg',
            'images.about' => '/images/about.svg',
            'footer.about' => 'Shubham International Hospital is a multi-speciality tertiary care hospital committed to affordable, patient-first medicine since 2001.',
            'footer.copyright' => '© :year Shubham International Hospital. All rights reserved.',
            'footer.quick_links_heading' => 'Quick Links',
            'footer.patients_heading' => 'For Patients',
            'footer.contact_heading' => 'Contact',
            'footer.emergency_prefix' => 'Emergency:',
            // Contact page card labels
            'contact.card_phone_label' => 'Phone',
            'contact.card_email_label' => 'Email',
            'contact.card_address_label' => 'Address',
            'contact.card_hours_label' => 'OPD Hours',
            'contact.card_emergency_prefix' => 'Emergency:',
            // Contact form labels & placeholders
            'contact.form_name_label' => 'Full Name',
            'contact.form_name_placeholder' => 'Your name',
            'contact.form_email_label' => 'Email',
            'contact.form_email_placeholder' => 'you@example.com',
            'contact.form_phone_label' => 'Phone',
            'contact.form_phone_placeholder' => '+91…',
            'contact.form_subject_label' => 'Subject',
            'contact.form_subject_placeholder' => 'Appointment enquiry',
            'contact.form_message_label' => 'Message',
            'contact.form_message_placeholder' => 'How can we help?',
            // Department badges
            'departments.badge_doctors' => 'doctors',
            'departments.badge_services' => 'services',
            // Careers page
            'careers.eyebrow' => 'Join our team',
            'careers.title' => 'Build Your Career With Us',
            'careers.subtitle' => 'We are always looking for talented professionals who share our passion for patient care.',
            'careers.back_label' => 'All Careers',
            'careers.description_heading' => 'About This Role',
            'careers.requirements_heading' => 'Requirements',
            'careers.apply_heading' => 'Apply For This Position',
            'careers.apply_button' => 'Submit Application',
            'careers.apply_success' => 'Thank you for your application! Our HR team will review it and get back to you soon.',
            'careers.empty_title' => 'No open positions',
            'careers.empty_description' => 'We do not have any open positions right now. Check back soon or send your resume to our HR department.',
            'careers.view_details' => 'View Details',
            'careers.form_name_label' => 'Full Name',
            'careers.form_email_label' => 'Email',
            'careers.form_phone_label' => 'Phone',
            'careers.form_resume_label' => 'Resume (PDF/DOC, max 5MB)',
            'careers.form_cover_label' => 'Cover Letter',
            'careers.form_cover_placeholder' => 'Tell us why you are a great fit for this role...',
            // Packages page
            'packages.eyebrow' => 'Health Packages',
            'packages.title' => 'Preventive Health Check-ups',
            'packages.subtitle' => 'Comprehensive health screening packages designed to detect potential issues early.',
            'packages.cta_label' => 'Book Now',
            'packages.cta_url' => '/contact',
            'packages.popular_badge' => 'Most Popular',
            'packages.empty_title' => 'No packages available',
            'packages.empty_description' => 'Health packages are being prepared. Please check back soon.',
            // Blog page
            'blog.eyebrow' => 'Health blog',
            'blog.title' => 'Tips For A Healthier Life',
            'blog.subtitle' => 'Practical guidance from our doctors, written for you.',
            'blog.read_label' => 'Read article',
            'blog.back_label' => 'Back to blog',
            'blog.related_title' => 'Keep Reading',
            'blog.empty_title' => 'No articles yet',
            'blog.empty_description' => 'Our doctors are writing. Check back soon.',
            // Doctors page
            'doctors.back_label' => 'All Doctors',
            'doctors.filter_all' => 'All',
            'doctors.experience_suffix' => 'years experience',
            'doctors.experience_label' => 'Years Experience',
            'doctors.opd_label' => 'OPD',
            'doctors.languages_label' => 'Languages',
            'doctors.about_label' => 'About',
            'doctors.education_label' => 'Education',
            'doctors.achievements_label' => 'Achievements & Awards',
            'doctors.related_eyebrow' => 'More in',
            'doctors.related_title' => 'Colleagues',
            'doctors.empty_title' => 'No doctors found',
            'doctors.empty_description' => 'Please check back soon or try a different department.',
            // Departments page
            'departments.back_label' => 'All Departments',
            'departments.doctors_badge' => 'Doctors',
            'departments.services_badge' => 'Services',
            'departments.services_eyebrow' => 'What we offer',
            'departments.services_heading' => 'Services in',
            'departments.doctors_eyebrow' => 'Our team',
            'departments.doctors_heading' => 'Doctors in',
            'departments.doctors_subtitle' => 'Specialists dedicated to',
            'departments.doctors_subtitle_suffix' => 'care.',
            'departments.empty_doctors_title' => 'No doctors listed',
            'departments.empty_doctors_desc' => 'Check back soon — our team is growing.',
        ]);
    }
}

class PageSectionSeeder extends Seeder
{
    public function run(): void
    {
        $sections = [
            [
                'key' => 'hero',
                'name' => 'Hero',
                'heading' => 'Advanced Healthcare With A Human Touch',
                'subheading' => 'From routine check-ups to complex surgeries, our specialists deliver trusted care with state-of-the-art technology.',
                'content' => [
                    'badge' => 'NABH Accredited Multi-Speciality Hospital',
                    'primary_cta' => ['label' => 'Book an Appointment', 'url' => '/contact'],
                    'secondary_cta' => ['label' => 'Explore Services', 'url' => '/services'],
                    'highlights' => ['24×7 Emergency', 'Insurance Support', 'In-house Pharmacy'],
                    'emergency_card' => ['label' => '24×7 Emergency', 'sub' => '+91 98765 43211'],
                    'rating_card' => ['title' => '4.9 / 5 Rating', 'sub' => '50,000+ happy patients'],
                ],
                'sort_order' => 1,
            ],
            [
                'key' => 'stats',
                'name' => 'Stats Bar',
                'heading' => null,
                'subheading' => null,
                'content' => [
                    'items' => [
                        ['value' => '25+', 'label' => 'Years of Care'],
                        ['value' => '120+', 'label' => 'Expert Doctors'],
                        ['value' => '50k+', 'label' => 'Patients Treated'],
                        ['value' => '30+', 'label' => 'Specialities'],
                    ],
                ],
                'sort_order' => 2,
            ],
            [
                'key' => 'about',
                'name' => 'About Us',
                'heading' => 'A Legacy Of Trusted Care Since 2001',
                'subheading' => 'Who we are',
                'body' => 'Shubham International Hospital blends clinical excellence with warmth. Our 300-bed facility houses modern operation theatres, an advanced ICU, and a dedicated emergency block — so world-class care is always minutes away.',
                'content' => [
                    'bullets' => [
                        '300-bed facility with modular operation theatres',
                        'Round-the-clock ICU, NICU & PICU coverage',
                        'Cashless insurance & TPAs supported',
                        'In-house pathology, radiology & pharmacy',
                    ],
                    'badge' => ['value' => '25+', 'label' => 'Years of Excellence'],
                    'cta' => ['label' => 'Book an Appointment', 'url' => '/contact'],
                ],
                'sort_order' => 3,
            ],
            [
                'key' => 'departments',
                'name' => 'Departments',
                'heading' => 'Centres Of Excellence',
                'subheading' => 'Our specialities',
                'body' => 'Super-specialist-led departments working together for complete, coordinated care.',
                'content' => [
                    'view_all' => ['label' => 'View All Departments', 'url' => '/departments'],
                ],
                'sort_order' => 4,
            ],
            [
                'key' => 'services',
                'name' => 'Services',
                'heading' => 'Care Tailored To Every Need',
                'subheading' => 'What we offer',
                'body' => 'Preventive, diagnostic and therapeutic services under one roof.',
                'content' => [
                    'view_all' => ['label' => 'View All Services', 'url' => '/services'],
                ],
                'sort_order' => 5,
            ],
            [
                'key' => 'doctors',
                'name' => 'Doctors',
                'heading' => 'Meet Our Specialists',
                'subheading' => 'Our team',
                'body' => 'Internationally trained doctors who treat patients, not just conditions.',
                'content' => [
                    'view_all' => ['label' => 'Meet All Doctors', 'url' => '/doctors'],
                ],
                'sort_order' => 6,
            ],
            [
                'key' => 'testimonials',
                'name' => 'Testimonials',
                'heading' => 'Stories From Our Patients',
                'subheading' => 'Testimonials',
                'body' => 'Real experiences from the people we are honoured to serve.',
                'sort_order' => 7,
            ],
            [
                'key' => 'cta',
                'name' => 'CTA Strip',
                'heading' => 'Your Health Can’t Wait',
                'subheading' => null,
                'body' => 'Book a consultation with our specialists today — online or over the phone.',
                'content' => [
                    'button' => ['label' => 'Book an Appointment', 'url' => '/contact'],
                ],
                'sort_order' => 8,
            ],
            [
                'key' => 'contact',
                'name' => 'Contact Strip',
                'heading' => 'Visit Or Reach Out To Us',
                'subheading' => 'Get in touch',
                'body' => 'We are here round the clock for you and your family.',
                'content' => [
                    'cards' => [
                        ['icon' => 'phone', 'label' => 'Call Us', 'value' => '+91 98765 43210', 'link' => 'tel:+919876543210'],
                        ['icon' => 'mail', 'label' => 'Email', 'value' => 'shubhamintlhospital@gmail.com', 'link' => 'mailto:shubhamintlhospital@gmail.com'],
                        ['icon' => 'map-pin', 'label' => 'Visit Us', 'value' => 'Hospital Road, Civil Lines, New Delhi 110001'],
                        ['icon' => 'clock', 'label' => 'OPD Hours', 'value' => 'OPD: Mon-Sat, 9:00 AM - 8:00 PM \u00b7 Emergency: 24x7'],
                    ],
                ],
                'sort_order' => 9,
            ],
        ];

        foreach ($sections as $section) {
            PageSection::query()->updateOrCreate(
                ['key' => $section['key']],
                [...$section, 'is_visible' => true],
            );
        }
    }
}

class DepartmentSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['name' => 'Cardiology', 'slug' => 'cardiology', 'tagline' => 'Heart care that never misses a beat', 'icon' => 'heart-pulse', 'description' => 'Comprehensive cardiac care from prevention to complex interventions, with a dedicated cath lab and cardiac ICU.'],
            ['name' => 'Neurology', 'slug' => 'neurology', 'tagline' => 'Expertise for brain & spine', 'icon' => 'brain', 'description' => 'Advanced diagnosis and treatment of stroke, epilepsy, Parkinson’s and other neurological disorders.'],
            ['name' => 'Orthopedics', 'slug' => 'orthopedics', 'tagline' => 'Get moving, pain-free', 'icon' => 'bone', 'description' => 'Joint replacements, sports injury care and spine surgery with rapid rehabilitation support.'],
            ['name' => 'Pediatrics', 'slug' => 'pediatrics', 'tagline' => 'Gentle care for little ones', 'icon' => 'baby', 'description' => 'Newborn screening, vaccinations and child-friendly treatment backed by a level-III NICU.'],
            ['name' => 'Ophthalmology', 'slug' => 'ophthalmology', 'tagline' => 'Clear vision for life', 'icon' => 'eye', 'description' => 'Cataract, LASIK and retinal services using blade-free, day-care procedures.'],
            ['name' => 'General Medicine', 'slug' => 'general-medicine', 'tagline' => 'Your first line of care', 'icon' => 'stethoscope', 'description' => 'Everyday healthcare, chronic disease management and preventive health checks.'],
        ];

        foreach ($rows as $index => $row) {
            Department::query()->updateOrCreate(['slug' => $row['slug']], $row + ['sort_order' => $index + 1]);
        }
    }
}

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $bySlug = Department::query()->pluck('id', 'slug');

        $rows = [
            ['title' => '24×7 Emergency & Trauma', 'icon' => 'ambulance', 'department' => null, 'description' => 'Rapid-response emergency team with dedicated trauma bays and ambulance fleet.'],
            ['title' => 'Cardiac Cath Lab', 'icon' => 'heart-pulse', 'department' => 'cardiology', 'description' => 'Angiography, angioplasty and pacemaker implantation around the clock.'],
            ['title' => 'Stroke Unit', 'icon' => 'brain', 'department' => 'neurology', 'description' => 'Golden-hour thrombolysis and neuro-rehabilitation for stroke patients.'],
            ['title' => 'Joint Replacement', 'icon' => 'bone', 'department' => 'orthopedics', 'description' => 'Knee, hip and shoulder replacements with enhanced-recovery protocols.'],
            ['title' => 'NICU Level III', 'icon' => 'baby', 'department' => 'pediatrics', 'description' => 'Intensive care for newborns with neonatal transport and lactation support.'],
            ['title' => 'LASIK & Cataract', 'icon' => 'eye', 'department' => 'ophthalmology', 'description' => 'Blade-free vision correction and premium intraocular lens options.'],
            ['title' => 'Pathology Laboratory', 'icon' => 'microscope', 'department' => null, 'description' => 'NABL-grade labs delivering reports in as little as four hours.'],
            ['title' => 'Radiology & Imaging', 'icon' => 'activity', 'department' => null, 'description' => 'Digital X-ray, ultrasound, CT and MRI with same-day reporting.'],
            ['title' => 'In-house Pharmacy', 'icon' => 'pill', 'department' => null, 'description' => 'Genuine medicines at controlled prices, open 24 hours.'],
            ['title' => 'Health Check-ups', 'icon' => 'clipboard-check', 'department' => 'general-medicine', 'description' => 'Curated preventive packages for every age and lifestyle.'],
        ];

        foreach ($rows as $index => $row) {
            Service::query()->updateOrCreate(
                ['title' => $row['title']],
                [
                    'department_id' => $row['department'] ? $bySlug->get($row['department']) : null,
                    'description' => $row['description'],
                    'icon' => $row['icon'],
                    'is_visible' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}

class DoctorSeeder extends Seeder
{
    public function run(): void
    {
        $bySlug = Department::query()->pluck('id', 'slug');

        $rows = [
            [
                'name' => 'Dr. Anil Mehta',
                'designation' => 'Sr. Interventional Cardiologist',
                'qualification' => 'MBBS, MD, DM (Cardiology)',
                'education' => 'Maulana Azad Medical College, New Delhi; Fellow in Interventional Cardiology, Narayana Hrudayalaya, Bangalore',
                'experience_years' => 22,
                'opd_times' => 'Mon, Wed, Fri: 9:00 AM – 1:00 PM',
                'achievements' => 'Performed 5,000+ angioplasties; Guest speaker at ESC Congress 2024; Published 15 peer-reviewed papers',
                'languages' => 'English, Hindi, Punjabi',
                'department' => 'cardiology',
                'bio' => '22 years of experience with over 5,000 angioplasties performed. Pioneer of primary PCI programme at SIH.',
            ],
            [
                'name' => 'Dr. Sunita Sharma',
                'designation' => 'Sr. Consultant Neurologist',
                'qualification' => 'MBBS, MD, DM (Neurology)',
                'education' => 'Lady Hardinge Medical College, New Delhi; DM Neurology, AIIMS, New Delhi',
                'experience_years' => 18,
                'opd_times' => 'Tue, Thu, Sat: 10:00 AM – 2:00 PM',
                'achievements' => 'Led the hospital\'s stroke programme since inception; National invited speaker on epilepsy management',
                'languages' => 'English, Hindi, Urdu',
                'department' => 'neurology',
                'bio' => 'Specialises in stroke management, epilepsy and movement disorders. Established the dedicated Stroke Unit at SIH.',
            ],
            [
                'name' => 'Dr. Rajesh Kumar',
                'designation' => 'Director — Orthopedics',
                'qualification' => 'MS (Ortho), Fellowship Arthroplasty (UK)',
                'education' => 'King George Medical University, Lucknow; Fellowship in Arthroplasty, Royal Orthopaedic Hospital, Birmingham, UK',
                'experience_years' => 25,
                'opd_times' => 'Mon–Fri: 9:00 AM – 12:00 PM',
                'achievements' => 'Pioneer of minimally invasive knee replacement in the region; 3,000+ joint replacements performed; SIH Orthopaedic Award 2023',
                'languages' => 'English, Hindi',
                'department' => 'orthopedics',
                'bio' => 'Pioneer of minimally invasive knee replacement in the region with expertise in complex revision arthroplasty.',
            ],
            [
                'name' => 'Dr. Priya Nair',
                'designation' => 'Consultant Pediatrician',
                'qualification' => 'MBBS, MD (Pediatrics)',
                'education' => 'Grant Medical College, Mumbai; MD Pediatrics, KEM Hospital, Mumbai',
                'experience_years' => 12,
                'opd_times' => 'Mon–Sat: 10:00 AM – 1:00 PM, 5:00 PM – 7:00 PM',
                'achievements' => 'Certified neonatal resuscitation trainer; Led community vaccination drives across 50+ villages',
                'languages' => 'English, Hindi, Malayalam',
                'department' => 'pediatrics',
                'bio' => 'Neonatal intensive care specialist and child nutrition advocate with a passion for community health.',
            ],
            [
                'name' => 'Dr. Vikram Singh',
                'designation' => 'Sr. Consultant Ophthalmologist',
                'qualification' => 'MS (Ophthal), FICO',
                'education' => 'Aligarh Muslim University; Fellowship in Cornea & Refractive Surgery, LV Prasad Eye Institute, Hyderabad',
                'experience_years' => 16,
                'opd_times' => 'Tue, Thu, Sat: 9:00 AM – 12:00 PM',
                'achievements' => 'Over 10,000 successful cataract and refractive surgeries; Certified LASIK surgeon',
                'languages' => 'English, Hindi, Urdu',
                'department' => 'ophthalmology',
                'bio' => 'Over 10,000 successful cataract and refractive surgeries with expertise in premium IOL implantation.',
            ],
            [
                'name' => 'Dr. Neha Gupta',
                'designation' => 'Consultant Internal Medicine',
                'qualification' => 'MBBS, MD (Gen. Medicine)',
                'education' => 'University College of Medical Sciences, New Delhi; MD Internal Medicine, Safdarjung Hospital, New Delhi',
                'experience_years' => 10,
                'opd_times' => 'Mon–Sat: 8:00 AM – 11:00 AM',
                'achievements' => 'Certified diabetes educator; Lead physician for the hospital\'s preventive health check programme',
                'languages' => 'English, Hindi',
                'department' => 'general-medicine',
                'bio' => 'Focuses on diabetes, hypertension and preventive health with a patient-first approach.',
            ],
        ];

        foreach ($rows as $index => $row) {
            Doctor::query()->updateOrCreate(
                ['name' => $row['name']],
                [
                    'department_id' => $bySlug->get($row['department']),
                    'designation' => $row['designation'],
                    'qualification' => $row['qualification'],
                    'education' => $row['education'],
                    'experience_years' => $row['experience_years'],
                    'opd_times' => $row['opd_times'],
                    'achievements' => $row['achievements'],
                    'languages' => $row['languages'],
                    'bio' => $row['bio'],
                    'is_visible' => true,
                    'sort_order' => $index + 1,
                ],
            );
        }
    }
}

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $rows = [
            ['patient_name' => 'Ramesh Chandra', 'location' => 'New Delhi', 'rating' => 5, 'quote' => 'My father’s bypass surgery went smoothly. The cardiology team explained everything and treated us like family.'],
            ['patient_name' => 'Fatima Sheikh', 'location' => 'Ghaziabad', 'rating' => 5, 'quote' => 'From delivery to NICU care for my twins, the pediatric team was outstanding. Forever grateful to this hospital.'],
            ['patient_name' => 'Arjun Malhotra', 'location' => 'Noida', 'rating' => 4, 'quote' => 'Knee replacement done in the morning, walking by evening. Physiotherapy support was excellent.'],
            ['patient_name' => 'Sarita Devi', 'location' => 'Meerut', 'rating' => 5, 'quote' => 'The cashless insurance process was handled entirely by their desk. Zero stress during a difficult time.'],
        ];

        foreach ($rows as $index => $row) {
            Testimonial::query()->updateOrCreate(
                ['patient_name' => $row['patient_name']],
                $row + ['is_visible' => true, 'sort_order' => $index + 1],
            );
        }
    }
}

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@example.com')->first();

        $posts = [
            [
                'title' => '10 Heart-Healthy Habits You Can Start Today',
                'slug' => 'heart-healthy-habits',
                'excerpt' => 'Small daily changes can dramatically reduce your risk of heart disease. Here is what our cardiologists recommend.',
                'body' => "Cardiovascular disease remains the leading cause of death worldwide, but the good news is that most risk factors are within your control.\n\n1. Walk 30 minutes a day\n2. Replace salt with herbs and spices\n3. Sleep 7–8 hours\n4. Get blood pressure checked monthly after 30\n5. Quit smoking — risk drops within a year\n6. Choose healthy fats\n7. Manage stress with breathing exercises\n8. Limit alcohol\n9. Keep sugar in check\n10. Know your family history\n\nOur cardiology department offers comprehensive heart check-up packages. Early detection saves lives.",
            ],
            [
                'title' => 'Monsoon Health Guide: Staying Safe This Season',
                'slug' => 'monsoon-health-guide',
                'excerpt' => 'Waterborne illnesses spike during the rains. Follow these simple precautions recommended by our general medicine team.',
                'body' => "The monsoon brings relief from heat — and a rise in infections.\n\nDrink only boiled or filtered water, avoid street food, keep mosquito repellent handy and don't self-medicate for fever lasting beyond two days.\n\nOur pathology laboratory offers same-day dengue and typhoid panels. Walk in between 8 AM and 8 PM.",
            ],
            [
                'title' => 'Understanding Joint Replacement: Myths vs Facts',
                'slug' => 'joint-replacement-myths-facts',
                'excerpt' => 'Think joint replacement means months in bed? Our orthopedics director debunks five common myths.',
                'body' => "Myth: You'll be bedridden for months.\nFact: Most patients walk within 24 hours with modern protocols.\n\nMyth: Implants don't last long.\nFact: Over 90% of implants last 15–20 years.\n\nMyth: It's only for the elderly.\nFact: Younger patients with arthritis benefit too.\n\nBook a consultation with our orthopedics department to evaluate your options.",
            ],
        ];

        foreach ($posts as $post) {
            Post::query()->updateOrCreate(
                ['slug' => $post['slug']],
                $post + [
                    'author_id' => $admin?->id,
                    'status' => PostStatus::Published,
                    'published_at' => now()->subDays(rand(3, 20)),
                ],
            );
        }
    }
}
