<?php

namespace Database\Seeders;

use App\Models\CareerJob;
use App\Models\Client;
use App\Models\ContactInquiry;
use App\Models\HeroSlide;
use App\Models\JobApplication;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Admin User
        User::updateOrCreate(
            ['email' => 'admin@arrowconsultancy.com'],
            [
                'name' => 'Arrow Admin',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );

        // 2. Hero Slides
        $slides = [
            [
                'title' => 'Astra Global',
                'subtitle' => 'STRUCTURES THAT INSPIRE',
                'tagline' => 'Designing Stronger Tomorrow',
                'location' => 'Innovation District',
                'image' => '/assets/hero/slider_4.jpg',
                'cta_text' => 'Explore Projects',
                'cta_link' => '#projects',
                'sort_order' => 1,
            ],
            [
                'title' => 'Shilp Twin Towers',
                'subtitle' => 'ENGINEERED FOR RESILIENCE',
                'tagline' => 'Designing Stronger Tomorrow',
                'location' => 'SEZ, Gift City',
                'image' => '/assets/hero/bg-image.png',
                'cta_text' => 'View Structure',
                'cta_link' => '#projects',
                'sort_order' => 2,
            ],
            [
                'title' => 'Lumina Exchange',
                'subtitle' => 'ICONIC ARCHITECTURAL HARMONY',
                'tagline' => 'Designing Stronger Tomorrow',
                'location' => 'Financial Hub',
                'image' => '/assets/hero/slider_3.jpg',
                'cta_text' => 'Discover Details',
                'cta_link' => '#projects',
                'sort_order' => 3,
            ],
            [
                'title' => 'Skyline Gateway',
                'subtitle' => 'ADVANCED STRUCTURAL FORM',
                'tagline' => 'Designing Stronger Tomorrow',
                'location' => 'Downtown Business Center',
                'image' => '/assets/hero/slider_5.jpg',
                'cta_text' => 'Read Case Study',
                'cta_link' => '#projects',
                'sort_order' => 4,
            ],
            [
                'title' => 'The Apex Tower',
                'subtitle' => 'PRECISION ENGINEERING AT SCALE',
                'tagline' => 'Designing Stronger Tomorrow',
                'location' => 'Corporate Sector',
                'image' => '/assets/hero/slider_2.jpg',
                'cta_text' => 'Consult With Us',
                'cta_link' => '/contact',
                'sort_order' => 5,
            ],
        ];
        foreach ($slides as $slide) {
            HeroSlide::create($slide);
        }

        // 3. Projects
        $projects = [
            [
                'title' => 'RESIDENTIAL CARE',
                'subtitle' => 'PROJECT IN GIFT CITY',
                'category' => 'ARCHITECTURE',
                'location' => 'Gift City, Gandhinagar',
                'image' => '/assets/hero/bg-image.png',
                'description' => 'Comprehensive structural and foundation engineering for premier residential towers.',
                'is_featured_home' => true,
                'sort_order' => 1,
            ],
            [
                'title' => 'CONCERT HALL & HUB',
                'subtitle' => 'IN AHMEDABAD',
                'category' => 'ARCHITECTURE',
                'location' => 'Innovation District, Ahmedabad',
                'image' => '/assets/hero/slider_4.jpg',
                'description' => 'Acoustically isolated long-span steel and post-tensioned slab auditorium.',
                'is_featured_home' => true,
                'sort_order' => 2,
            ],
            [
                'title' => 'MODERN HOTEL & TOWER',
                'subtitle' => 'IN SURAT',
                'category' => 'ARCHITECTURE',
                'location' => 'Downtown, Surat',
                'image' => '/assets/hero/slider_5.jpg',
                'description' => 'High-rise hospitality development featuring wind mitigation and transfer trusses.',
                'is_featured_home' => true,
                'sort_order' => 3,
            ],
            [
                'title' => 'CIVIC AUDITORIUM',
                'subtitle' => 'IN VADODARA',
                'category' => 'ARCHITECTURE',
                'location' => 'Financial Hub, Vadodara',
                'image' => '/assets/hero/slider_3.jpg',
                'description' => 'Signature municipal civic space with complex geometric roof structures.',
                'is_featured_home' => true,
                'sort_order' => 4,
            ],
            [
                'title' => 'COMMERCIAL PARK',
                'subtitle' => 'IN SANAND',
                'category' => 'ARCHITECTURE',
                'location' => 'Industrial Corridor, Sanand',
                'image' => '/assets/hero/slider_2.jpg',
                'description' => 'Multi-acre commercial and logistics park with heavy vehicle floor loading.',
                'is_featured_home' => true,
                'sort_order' => 5,
            ],
            [
                'title' => 'TWIN TOWERS SEZ',
                'subtitle' => 'IN GANDHINAGAR',
                'category' => 'ARCHITECTURE',
                'location' => 'SEZ Zone, Gandhinagar',
                'image' => '/assets/our_expertise/right_image.png',
                'description' => 'Dual commercial towers with linked bridge corridors and deep pile foundations.',
                'is_featured_home' => true,
                'sort_order' => 6,
            ],
        ];
        foreach ($projects as $project) {
            Project::create($project);
        }

        // 4. Clients
        $clientsRow1 = [
            ['name' => 'SHILP GROUP', 'category' => 'Real Estate Developers', 'icon_name' => 'Building2', 'row_position' => 1, 'sort_order' => 1],
            ['name' => 'ADANI REALTY', 'category' => 'Infrastructure & Towers', 'icon_name' => 'Landmark', 'row_position' => 1, 'sort_order' => 2],
            ['name' => 'GIFT CITY CORP', 'category' => 'Smart City Infrastructure', 'icon_name' => 'Layers', 'row_position' => 1, 'sort_order' => 3],
            ['name' => 'ISCON GROUP', 'category' => 'Commercial & Retail', 'icon_name' => 'Home', 'row_position' => 1, 'sort_order' => 4],
            ['name' => 'ZUNDAL INFRA', 'category' => 'Mega Townships', 'icon_name' => 'HardHat', 'row_position' => 1, 'sort_order' => 5],
            ['name' => 'SUN BUILDERS', 'category' => 'Residential High-Rise', 'icon_name' => 'Hammer', 'row_position' => 1, 'sort_order' => 6],
            ['name' => 'SAVVY INFRASTRUCTURE', 'category' => 'Urban Developments', 'icon_name' => 'Compass', 'row_position' => 1, 'sort_order' => 7],
        ];

        $clientsRow2 = [
            ['name' => 'TORRENT PHARMA', 'category' => 'Industrial Facilities', 'icon_name' => 'Factory', 'row_position' => 2, 'sort_order' => 8],
            ['name' => 'ZYDUS LIFESCIENCES', 'category' => 'Specialized Labs', 'icon_name' => 'Cpu', 'row_position' => 2, 'sort_order' => 9],
            ['name' => 'INTAS PHARMA', 'category' => 'Cleanroom Plants', 'icon_name' => 'ShieldCheck', 'row_position' => 2, 'sort_order' => 10],
            ['name' => 'TITAN TOWERS', 'category' => 'Commercial Skyscraper', 'icon_name' => 'Building2', 'row_position' => 2, 'sort_order' => 11],
            ['name' => 'PACIFICA COMPANIES', 'category' => 'Multinational Builders', 'icon_name' => 'Landmark', 'row_position' => 2, 'sort_order' => 12],
            ['name' => 'SHIVALIK GROUP', 'category' => 'Green Certified Buildings', 'icon_name' => 'Wrench', 'row_position' => 2, 'sort_order' => 13],
            ['name' => 'GODREJ PROPERTIES', 'category' => 'Luxury Residential', 'icon_name' => 'Home', 'row_position' => 2, 'sort_order' => 14],
        ];

        foreach (array_merge($clientsRow1, $clientsRow2) as $client) {
            Client::create($client);
        }

        // 5. Testimonials
        $testimonials = [
            [
                'name' => 'Lester Walsh',
                'role' => 'Project Director',
                'company' => 'Shilp Infrastructure',
                'avatar' => 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?q=80&w=200&auto=format&fit=crop',
                'quote' => 'Arrow Structural Consultants engineered our commercial high-rise towers with absolute perfection. Their value engineering saved us over 14% in total steel consumption without compromising high-rise wind drift standards or safety factors. Truly the most reliable structural team in the region.',
                'rating' => 5,
                'show_on_home' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Elena Rostova',
                'role' => 'Principal Architect',
                'company' => 'Studio Linear Arch',
                'avatar' => 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?q=80&w=200&auto=format&fit=crop',
                'quote' => 'Unlike conventional structural consultants who insert columns wherever they please, Arrow acts as an artistic engineering collaborator. Their innovative post-tensioning and long-span schemes respected our architectural vision completely.',
                'rating' => 5,
                'show_on_home' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Marcus Vance',
                'role' => 'VP of Engineering',
                'company' => 'Zenith Industrial Parks',
                'avatar' => 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?q=80&w=200&auto=format&fit=crop',
                'quote' => 'Their heavy industrial PEB design and dynamic seismic foundation analysis are world-class. All GFC structural drawings were delivered well before our casting timeline with zero on-site execution errors.',
                'rating' => 5,
                'show_on_home' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Sarah Jenkins',
                'role' => 'Chief Development Officer',
                'company' => 'Pacifica Developments',
                'avatar' => 'https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?q=80&w=200&auto=format&fit=crop',
                'quote' => 'We have worked with Arrow on over 6 commercial retail and residential developments. Their commitment to structural safety, code compliance, and direct site support is second to none.',
                'rating' => 5,
                'show_on_home' => true,
                'sort_order' => 4,
            ],
        ];
        foreach ($testimonials as $testimonial) {
            Testimonial::create($testimonial);
        }

        // 6. Career Jobs & Sample Application
        $job = CareerJob::create([
            'title' => 'Senior Structural Design Engineer',
            'slug' => 'senior-structural-design-engineer',
            'department' => 'Structural Engineering',
            'job_type' => 'Full-Time',
            'workplace_type' => 'On-Site',
            'location' => 'Ahmedabad, Gujarat',
            'experience' => '4 - 7 Years',
            'salary_range' => '₹8,00,000 - ₹14,00,000 PA',
            'description' => 'Leading structural analysis and GFC detailing for high-rise RCC and composite towers.',
            'responsibilities' => [
                'Perform 3D finite element structural analysis using ETABS and SAFE',
                'Coordinate with principal architects and MEP consultants',
                'Review site reinforcement quality and bar bending schedules',
            ],
            'requirements' => [
                'M.Tech/M.E in Structural Engineering',
                'Proficiency in IS 456, IS 1893, IS 13920 and IS 875 Part 3',
                'Minimum 4 years experience in high-rise RCC design',
            ],
            'is_active' => true,
            'sort_order' => 1,
        ]);

        CareerJob::create([
            'title' => 'BIM Structural Modeler (Revit)',
            'slug' => 'bim-structural-modeler-revit',
            'department' => 'BIM & Modeling',
            'job_type' => 'Full-Time',
            'workplace_type' => 'Hybrid',
            'location' => 'Ahmedabad, Gujarat',
            'experience' => '2 - 4 Years',
            'salary_range' => '₹4,50,000 - ₹7,50,000 PA',
            'description' => 'Developing detailed 3D structural Revit models and automated drawing sheets.',
            'is_active' => true,
            'sort_order' => 2,
        ]);

        JobApplication::create([
            'career_job_id' => $job->id,
            'job_title_applied' => $job->title,
            'full_name' => 'Rahul Sharma',
            'email' => 'rahul.sharma@example.com',
            'phone' => '+91 9876543210',
            'total_experience' => '5 Years',
            'current_company' => 'L&T Construction',
            'resume_path' => 'resumes/sample_resume.pdf',
            'cover_note' => 'I have 5 years experience in ETABS high-rise analysis and would love to join Arrow Consultancy.',
            'status' => 'Reviewing',
            'admin_notes' => 'Candidate looks strong for SEZ towers project.',
        ]);

        // 7. Contact Inquiry
        ContactInquiry::create([
            'type' => 'booking',
            'name' => 'Vikram Patel',
            'email' => 'vikram@shilpgroup.com',
            'phone' => '+91 9988776655',
            'project_type' => 'High-Rise Commercial Tower',
            'preferred_date' => now()->addDays(2),
            'preferred_time' => '11:00 AM',
            'message' => 'We are planning a 35-storey commercial tower in Gift City and need structural consultancy.',
            'status' => 'New',
        ]);
    }
}
