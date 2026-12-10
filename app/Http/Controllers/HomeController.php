<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PageSection;
use App\Models\Service;
use App\Models\Project;
use App\Models\Testimonial;
use App\Models\BlogPost;

class HomeController extends Controller
{
    public function index()
    {
        $heroSection = PageSection::getSection('home', 'hero');
        $overviewSection = PageSection::getSection('home', 'overview');
        $statsSection = PageSection::getSection('home', 'stats');

        $services = Service::orderBy('order', 'asc')->get();
        $projects = Project::orderBy('order', 'asc')->get();
        $testimonials = Testimonial::orderBy('order', 'asc')->get();
        $recentPosts = BlogPost::where('is_published', true)->latest()->take(3)->get();

        return view('pages.home', compact(
            'heroSection',
            'overviewSection',
            'statsSection',
            'services',
            'projects',
            'testimonials',
            'recentPosts'
        ));
    }
}

