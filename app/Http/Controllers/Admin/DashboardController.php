<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\ContactInquiry;
use App\Models\Service;
use App\Models\BlogPost;
use App\Models\Project;
use App\Models\MenuItem;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'inquiries_count' => ContactInquiry::count(),
            'unread_inquiries' => ContactInquiry::where('is_read', false)->count(),
            'services_count' => Service::count(),
            'posts_count' => BlogPost::count(),
            'projects_count' => Project::count(),
            'menus_count' => MenuItem::count(),
        ];

        $recentInquiries = ContactInquiry::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentInquiries'));
    }
}

