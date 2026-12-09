<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Company;
use App\Models\Category;
use App\Models\Job;
use App\Models\Application;

class DashboardController extends Controller
{
    public function index()
    {
        // Ringkasan data
        $totalUsers = User::where('role', 'user')->count();
        $totalCompanies = Company::count();
        $totalCategories = Category::count();
        $totalJobs = Job::count();
        $totalApplications = Application::count();

        // Statistik status lamaran
        $pendingApplications = Application::where('status', 'pending')->count();
        $reviewedApplications = Application::where('status', 'reviewed')->count();
        $acceptedApplications = Application::where('status', 'accepted')->count();
        $rejectedApplications = Application::where('status', 'rejected')->count();

        // Statistik lowongan
        $publishedJobs = Job::where('status', 'published')->count();
        $draftJobs = Job::where('status', 'draft')->count();

        // Lima lamaran terbaru
        $latestApplications = Application::with([
            'user',
            'job.company',
        ])
            ->latest()
            ->take(5)
            ->get();

        // Lima lowongan terbaru
        $latestJobs = Job::with([
            'company',
            'category',
        ])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalCompanies',
            'totalCategories',
            'totalJobs',
            'totalApplications',
            'pendingApplications',
            'reviewedApplications',
            'acceptedApplications',
            'rejectedApplications',
            'publishedJobs',
            'draftJobs',
            'latestApplications',
            'latestJobs'
        ));
    }
}
