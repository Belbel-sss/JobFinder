<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Application;
use App\Models\Job;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $totalJobs = Job::where('status', 'published')->count();

        $totalApplications = Application::where('user_id', $user->id)
            ->count();

        $pendingApplications = Application::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        $acceptedApplications = Application::where('user_id', $user->id)
            ->where('status', 'accepted')
            ->count();

        $latestJobs = Job::with(['company', 'category'])
            ->where('status', 'published')
            ->latest()
            ->take(5)
            ->get();

        return view('user.dashboard', compact(
            'user',
            'totalJobs',
            'totalApplications',
            'pendingApplications',
            'acceptedApplications',
            'latestJobs'
        ));
    }
}
