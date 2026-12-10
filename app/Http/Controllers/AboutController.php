<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PageSection;

class AboutController extends Controller
{
    public function index()
    {
        $aboutSection = PageSection::getSection('about', 'profile');
        return view('pages.about', compact('aboutSection'));
    }
}

