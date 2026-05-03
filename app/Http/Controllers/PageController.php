<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Experience;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function home()
    {
        // Ambil 3 projek terbaru dari PostgreSQL (Featured)
        $featuredProjects = Project::latest()->take(3)->get();
        
        // Ambil pengalaman organisasi/kerja
        $experiences = Experience::where('type', 'work')->orWhere('type', 'organization')->orderBy('id', 'desc')->get();
        
        // Ambil pengalaman pendidikan (Universitas Jember)
        $education = Experience::where('type', 'education')->first();

        // Lempar ke resources/views/home.blade.php
        return view('home', compact('featuredProjects', 'experiences', 'education'));
    }

    public function projects()
    {
        // Ambil semua projek untuk halaman "All Projects"
        $projects = Project::latest()->get();
        return view('projects', compact('projects'));
    }
}