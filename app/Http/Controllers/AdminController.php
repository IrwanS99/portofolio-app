<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Testimonial;
use App\Models\Contact;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'projects' => Project::count(),
            'skills' => Skill::count(),
            'experiences' => Experience::count(),
            'educations' => Education::count(),
            'certifications' => Certification::count(),
            'testimonials' => Testimonial::count(),
            'contacts' => Contact::count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }
}
