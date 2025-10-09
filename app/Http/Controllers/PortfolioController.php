<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Skill;
use App\Models\Project;
use App\Models\Experience;
use App\Models\Education;
use App\Models\Certification;
use App\Models\Testimonial;
use App\Models\SocialLink;
use Illuminate\Http\Request;

class PortfolioController extends Controller
{
    private function getPortfolioData()
    {
        // Get the first user (portfolio owner)
        $user = User::first();
        $socialLinks = $user ? $user->socialLinks : collect();

        return compact('user', 'socialLinks');
    }

    public function home()
    {
        $data = $this->getPortfolioData();
        $skills = $data['user'] ? $data['user']->skills()->orderBy('level', 'desc')->get() : collect();
        $projects = $data['user'] ? $data['user']->projects()->with('images')->latest()->get() : collect();

        return view('home', array_merge($data, compact('skills', 'projects')));
    }

    public function skills()
    {
        $data = $this->getPortfolioData();
        $skills = $data['user'] ? $data['user']->skills()->orderBy('level', 'desc')->get() : collect();

        return view('skills', array_merge($data, compact('skills')));
    }

    public function projects()
    {
        $data = $this->getPortfolioData();
        $projects = $data['user'] ?
            $data['user']->projects()->with('images')->latest()->paginate(9) :
            collect();

        return view('projects', array_merge($data, compact('projects')));
    }

    public function experience()
    {
        $data = $this->getPortfolioData();
        $experiences = $data['user'] ?
            $data['user']->experiences()->orderBy('start_date', 'desc')->get() :
            collect();

        return view('experience', array_merge($data, compact('experiences')));
    }

    public function education()
    {
        $data = $this->getPortfolioData();
        $educations = $data['user'] ?
            $data['user']->educations()->orderBy('start_year', 'desc')->get() :
            collect();

        return view('education', array_merge($data, compact('educations')));
    }

    public function certifications()
    {
        $data = $this->getPortfolioData();
        $certifications = $data['user'] ?
            $data['user']->certifications()->orderBy('year', 'desc')->get() :
            collect();

        return view('certifications', array_merge($data, compact('certifications')));
    }

    public function testimonials()
    {
        $data = $this->getPortfolioData();
        $testimonials = $data['user'] ?
            $data['user']->testimonials()->latest()->get() :
            collect();

        return view('testimonials', array_merge($data, compact('testimonials')));
    }

    public function contact()
    {
        $data = $this->getPortfolioData();

        return view('contact', $data);
    }
}
