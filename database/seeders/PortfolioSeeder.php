<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\SocialLink;
use App\Models\Skill;
use App\Models\Project;
use App\Models\ProjectImage;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Hash;

class PortfolioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create the portfolio owner (Developer account)
        $user = User::updateOrCreate(
            ['email' => 'developer@portofolio.com'],
            [
                'name' => 'Irwan Sanjaya',
                'email' => 'developer@portofolio.com',
                'password' => Hash::make('password123'),
                'bio' => 'Experienced Full Stack Developer with expertise in Laravel, PHP, JavaScript, and modern web technologies. Passionate about creating efficient, scalable, and user-friendly applications.',
                'phone' => '+62 812-3456-7890',
            ]
        );

        // Social Links
        $socialLinks = [
            ['platform' => 'GitHub', 'url' => 'https://github.com/irwansanjaya'],
            ['platform' => 'LinkedIn', 'url' => 'https://linkedin.com/in/irwansanjaya'],
            ['platform' => 'Twitter', 'url' => 'https://twitter.com/irwansanjaya'],
            ['platform' => 'Instagram', 'url' => 'https://instagram.com/irwansanjaya'],
            ['platform' => 'Facebook', 'url' => 'https://facebook.com/irwansanjaya'],
        ];

        foreach ($socialLinks as $social) {
            SocialLink::updateOrCreate(
                ['user_id' => $user->id, 'platform' => $social['platform']],
                array_merge($social, ['user_id' => $user->id])
            );
        }

        // Skills
        $skills = [
            ['name' => 'PHP', 'level' => 95],
            ['name' => 'Laravel', 'level' => 90],
            ['name' => 'JavaScript', 'level' => 85],
            ['name' => 'MySQL', 'level' => 85],
            ['name' => 'Vue.js', 'level' => 80],
            ['name' => 'React', 'level' => 75],
            ['name' => 'Node.js', 'level' => 75],
            ['name' => 'PostgreSQL', 'level' => 80],
            ['name' => 'Docker', 'level' => 70],
            ['name' => 'AWS', 'level' => 65],
            ['name' => 'Git', 'level' => 90],
            ['name' => 'HTML/CSS', 'level' => 95],
            ['name' => 'Tailwind CSS', 'level' => 88],
            ['name' => 'Bootstrap', 'level' => 85],
            ['name' => 'API Development', 'level' => 90],
        ];

        foreach ($skills as $skill) {
            Skill::updateOrCreate(
                ['user_id' => $user->id, 'name' => $skill['name']],
                array_merge($skill, ['user_id' => $user->id])
            );
        }

        // Projects
        $projects = [
            [
                'title' => 'Portfolio Management System',
                'description' => 'A comprehensive portfolio management system built with Laravel and modern web technologies. Features include admin dashboard, content management, responsive design, and secure authentication.',
                'technologies' => 'Laravel, PHP, MySQL, Tailwind CSS, Blade, Livewire',
                'demo_url' => 'https://portfolio-demo.irwansanjaya.com',
                'repo_url' => 'https://github.com/irwansanjaya/portfolio-app',
                'playstore_url' => null,
                'appstore_url' => null,
            ],
            [
                'title' => 'E-Commerce Platform',
                'description' => 'A full-featured e-commerce platform with shopping cart, payment gateway integration, inventory management, and comprehensive admin panel for managing products and orders.',
                'technologies' => 'Laravel, Vue.js, MySQL, Stripe API, Redis, AWS S3',
                'demo_url' => 'https://ecommerce-demo.irwansanjaya.com',
                'repo_url' => 'https://github.com/irwansanjaya/ecommerce-platform',
                'playstore_url' => 'https://play.google.com/store/apps/details?id=com.irwansanjaya.ecommerce',
                'appstore_url' => 'https://apps.apple.com/app/ecommerce-app/id123456789',
            ],
            [
                'title' => 'Task Management Application',
                'description' => 'A collaborative task management app with real-time notifications, team collaboration features, project tracking, and advanced reporting capabilities.',
                'technologies' => 'Laravel, JavaScript, WebSockets, PostgreSQL, Alpine.js',
                'demo_url' => 'https://taskapp-demo.irwansanjaya.com',
                'repo_url' => 'https://github.com/irwansanjaya/task-management',
                'playstore_url' => 'https://play.google.com/store/apps/details?id=com.irwansanjaya.taskmanager',
                'appstore_url' => null,
            ],
        ];

        foreach ($projects as $project) {
            Project::updateOrCreate(
                ['user_id' => $user->id, 'title' => $project['title']],
                array_merge($project, ['user_id' => $user->id])
            );
        }

        // Experience
        $experiences = [
            [
                'position' => 'Senior Full Stack Developer',
                'company' => 'Tech Solutions Inc.',
                'start_date' => '2022-01-01',
                'end_date' => null,
                'description' => 'Leading development of enterprise web applications using Laravel, PHP, and modern JavaScript frameworks. Mentoring junior developers and implementing best practices for code quality and performance optimization.',
            ],
            [
                'position' => 'Full Stack Developer',
                'company' => 'Digital Innovation Ltd.',
                'start_date' => '2020-03-01',
                'end_date' => '2021-12-31',
                'description' => 'Developed and maintained multiple client projects using Laravel, Vue.js, and MySQL. Collaborated with design and product teams to deliver high-quality web applications.',
            ],
            [
                'position' => 'Web Developer',
                'company' => 'Creative Agency',
                'start_date' => '2019-06-01',
                'end_date' => '2020-02-28',
                'description' => 'Built responsive websites and web applications for various clients. Gained experience in full-stack development and modern web technologies.',
            ],
        ];

        foreach ($experiences as $experience) {
            Experience::updateOrCreate(
                ['user_id' => $user->id, 'position' => $experience['position'], 'company' => $experience['company']],
                array_merge($experience, ['user_id' => $user->id])
            );
        }

        // Education
        $educations = [
            [
                'institution' => 'University of Indonesia',
                'degree' => 'Bachelor of Science',
                'field_of_study' => 'Computer Science',
                'start_year' => 2015,
                'end_year' => 2019,
            ],
            [
                'institution' => 'Laravel Bootcamp',
                'degree' => 'Certificate',
                'field_of_study' => 'Advanced Laravel Development',
                'start_year' => 2020,
                'end_year' => 2020,
            ],
        ];

        foreach ($educations as $education) {
            Education::updateOrCreate(
                ['user_id' => $user->id, 'institution' => $education['institution'], 'degree' => $education['degree']],
                array_merge($education, ['user_id' => $user->id])
            );
        }

        // Certifications
        $certifications = [
            [
                'name' => 'Laravel Certified Developer',
                'issuer' => 'Laravel LLC',
                'year' => 2023,
                'certificate_url' => 'https://laravel.com/certification/irwan-sanjaya',
            ],
            [
                'name' => 'AWS Certified Developer - Associate',
                'issuer' => 'Amazon Web Services',
                'year' => 2022,
                'certificate_url' => 'https://aws.amazon.com/verification/irwan-sanjaya',
            ],
            [
                'name' => 'Certified Scrum Master',
                'issuer' => 'Scrum Alliance',
                'year' => 2021,
                'certificate_url' => 'https://scrumalliance.org/certification/irwan-sanjaya',
            ],
            [
                'name' => 'MySQL Database Administrator',
                'issuer' => 'Oracle Corporation',
                'year' => 2021,
                'certificate_url' => null,
            ],
        ];

        foreach ($certifications as $certification) {
            Certification::updateOrCreate(
                ['user_id' => $user->id, 'name' => $certification['name']],
                array_merge($certification, ['user_id' => $user->id])
            );
        }

        // Testimonials
        $testimonials = [
            [
                'name' => 'Sarah Johnson',
                'role' => 'Project Manager at Tech Solutions Inc.',
                'message' => 'Irwan is an exceptional developer who consistently delivers outstanding results. His technical expertise in Laravel and problem-solving abilities make him an invaluable team member.',
            ],
            [
                'name' => 'Michael Chen',
                'role' => 'CTO at Digital Innovation Ltd.',
                'message' => 'Working with Irwan was fantastic! He transformed our complex requirements into elegant, scalable solutions. His attention to detail and code quality is remarkable.',
            ],
            [
                'name' => 'Amanda Rodriguez',
                'role' => 'Product Owner',
                'message' => 'Irwan developed our e-commerce platform and exceeded all expectations. The application is fast, secure, and user-friendly. Highly recommend his services!',
            ],
            [
                'name' => 'David Kim',
                'role' => 'Startup Founder',
                'message' => 'Professional, reliable, and skilled. Irwan helped us build our MVP from scratch and guided us through the technical decisions. Great communication throughout the project.',
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                ['user_id' => $user->id, 'name' => $testimonial['name']],
                array_merge($testimonial, ['user_id' => $user->id])
            );
        }
    }
}
